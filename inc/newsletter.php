<?php
defined('ABSPATH') || exit;

// One signup per page, including saved Site Editor footer overrides.
add_filter('render_block_core/template-part', function ($html, $block) {
    if (is_admin() || wp_is_json_request() || ($block['attrs']['slug'] ?? '') !== 'footer') {
        return $html;
    }
    $home = is_front_page();
    ob_start();
    ?>
    <section id="yea-newsletter" class="container yea-news <?php echo $home ? 'yea-news-home' : ''; ?>" aria-labelledby="yea-news-heading">
        <div>
            <h2 id="yea-news-heading"><?php echo $home ? 'Stay in the loop with YEA!' : 'YEA! Newsletter'; ?></h2>
            <p><?php echo $home ? 'Find out when registration opens for free courses, workshops and hackathons, and get scholarship news by email.' : 'Get new courses and events in your inbox.'; ?></p>
        </div>
        <form id="sib-form" method="post" action="https://07be560d.sibforms.com/serve/MUIFAAQr-t5W4vSCpcRRbaWUbp620m0t0arPNG4PydC7Y8UlAYVZdGdTCcFpNED8m5BSVxXwiM6egfsUjgSaVXipkBiIyTbJidzSTyxSPeorfEVRDKvbdhOhUap5JhS1MBC66VVGt1VMCZcEJ_5o0aLL4YZqJvbETV6DQa17xeocBOGSAvPgAhXHXhWGgggKpAPX5dQHCGH6Tj0ErQ==">
            <input type="text" name="email_address_check" value="" hidden autocomplete="off" tabindex="-1">
            <input type="hidden" name="locale" value="en">
            <input type="hidden" name="html_type" value="simple">
            <input type="email" id="EMAIL" name="EMAIL" autocomplete="email" maxlength="254" placeholder="Your email address" aria-label="Your email address" required>
            <button type="submit">Subscribe &rarr;</button>
            <small>Confirm by email. Unsubscribe anytime.<?php if (get_privacy_policy_url()) : ?> <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy</a><?php endif; ?></small>
            <?php
            $messages = [
                'sent' => 'Check your inbox for a confirmation link. Already subscribed? You’re all set.',
                'invalid' => 'Enter a valid email address.',
                'error' => 'We couldn’t send a confirmation. Please try again later.',
                'limit' => 'Please wait a few minutes before trying again.',
                'confirmed' => 'You’re subscribed to the YEA! newsletter.',
                'expired' => 'This link has expired or was already used. Subscribe again if needed.',
            ];
            $status = sanitize_key($_GET['yea_news'] ?? '');
            if (isset($messages[$status])) {
                echo '<strong role="status">' . esc_html($messages[$status]) . '</strong>';
            }
            ?>
        </form>
    </section>
    <?php
    return ob_get_clean() . $html;
}, 10, 2);

add_action('wp_enqueue_scripts', function () {
    wp_add_inline_style('yea-app', '
    .yea-news{display:flex;flex-wrap:wrap;align-items:center;gap:24px;padding-block:28px;border-top:1px solid #d7dfe6;scroll-margin-top:120px}
    .yea-news-home{margin-block:clamp(28px,5vw,72px);padding:clamp(24px,4vw,56px);border-radius:24px;background:var(--color-canvas-soft,#eff5fa);border:0}
    .yea-news>div,.yea-news form{flex:1 1 340px;min-width:0}
    .yea-news h2{font-size:28px;line-height:1.05;margin:0}
    .yea-news-home h2{font-size:clamp(36px,4vw,58px)}
    .yea-news p{font-size:16px;line-height:1.5;margin:8px 0 0;max-width:48ch}
    .yea-news form{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
    .yea-news input[type=email],.yea-news button{box-sizing:border-box;border-radius:12px;min-height:50px;padding:12px 18px;font:inherit;font-size:16px}
    .yea-news input[type=email]{flex:1 1 190px;min-width:0;background:white;color:#152237;border:1px solid #aab6c5}
    .yea-news button{flex:1 0 auto;cursor:pointer;background:var(--color-ink,#152237);color:white;font-weight:700;border:0}
    .yea-news button:hover{filter:brightness(1.3)}
    .yea-news small,.yea-news strong{flex-basis:100%;font-size:14px}
    .yea-news small a{text-decoration:underline}
    ' );
}, 40);

function yea_news_finish($status) {
    $url = wp_get_referer() ?: home_url('/');
    if (strpos($url, 'admin-post.php') !== false) {
        $url = home_url('/');
    }
    wp_safe_redirect(add_query_arg('yea_news', $status, $url) . '#yea-newsletter', 303);
    exit;
}

function yea_news_signup() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !empty($_POST['company_site'])) {
        yea_news_finish('invalid');
    }
    $email = strtolower(trim((string) wp_unslash($_POST['email'] ?? '')));
    if (!is_email($email) || strlen($email) > 254) {
        yea_news_finish('invalid');
    }
    $ip = 'yea_news_ip_' . wp_hash($_SERVER['REMOTE_ADDR'] ?? '');
    $count = (int) get_transient($ip);
    if ($count >= 10) {
        yea_news_finish('limit');
    }
    set_transient($ip, $count + 1, 600);
    $id = hash('sha256', $email);
    $cooldown = 'yea_news_recent_' . $id;
    if (get_transient($cooldown) || get_option('yea_news_member_' . $id)) {
        yea_news_finish('sent');
    }
    $token = bin2hex(random_bytes(32));
    $key = 'yea_news_pending_' . hash('sha256', $token);
    if (!set_transient($key, $email, DAY_IN_SECONDS)) {
        yea_news_finish('error');
    }
    set_transient($cooldown, 1, 600);
    $url = add_query_arg(['action'=>'yea_news_confirm', 'token'=>$token], admin_url('admin-post.php'));
    $body = "Confirm your YEA! newsletter subscription within 24 hours:\n\n$url\n\nIf you didn’t request this, ignore this email.";
    if (!wp_mail($email, 'Confirm your YEA! newsletter subscription', $body)) {
        delete_transient($key);
        delete_transient($cooldown);
        yea_news_finish('error');
    }
    yea_news_finish('sent');
}

function yea_news_confirm() {
    nocache_headers();
    header('Referrer-Policy: no-referrer');
    $token = (string) ($_POST['token'] ?? $_GET['token'] ?? '');
    $key = 'yea_news_pending_' . hash('sha256', $token);
    $email = get_transient($key);
    if (!$email || !is_email($email)) {
        yea_news_finish('expired');
    }
    // Mail scanners may open links automatically. Require an explicit click.
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_die('<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">
            <input type="hidden" name="action" value="yea_news_confirm">
            <input type="hidden" name="token" value="' . esc_attr($token) . '">
            <h1>YEA! Newsletter</h1><p>Get course, event and scholarship updates.</p>
            <button class="button" type="submit">Confirm subscription</button></form>', 'YEA! Newsletter', ['response'=>200]);
    }
    $name = 'yea_news_member_' . hash('sha256', $email);
    $record = ['email'=>$email, 'confirmed'=>gmdate('c'), 'synced'=>false];
    if (!add_option($name, $record, '', false) && !get_option($name)) {
        yea_news_finish('error');
    }
    delete_transient($key);
    yea_news_sync($name);
    yea_news_finish('confirmed');
}

foreach (['yea_news_signup', 'yea_news_confirm'] as $handler) {
    add_action('admin_post_' . $handler, $handler);
    add_action('admin_post_nopriv_' . $handler, $handler);
}

// Server-side configuration only. Never change a Brevo contact's blacklist state.
function yea_news_sync($name) {
    $record = get_option($name);
    if (!$record || $record['synced'] || !defined('YEA_BREVO_API_KEY') || empty(YEA_BREVO_API_KEY)
        || !defined('YEA_BREVO_LIST_ID') || (int) YEA_BREVO_LIST_ID < 1) {
        return;
    }
    $response = wp_remote_post('https://api.brevo.com/v3/contacts', [
        'headers'=>['api-key'=>YEA_BREVO_API_KEY, 'Content-Type'=>'application/json'],
        'timeout'=>6, 'redirection'=>0,
        'body'=>wp_json_encode(['email'=>$record['email'], 'listIds'=>[(int) YEA_BREVO_LIST_ID], 'updateEnabled'=>true]),
    ]);
    if (in_array(wp_remote_retrieve_response_code($response), [200,201,204], true)) {
        $record['synced'] = true;
        update_option($name, $record, false);
    }
}

add_action('admin_menu', function () {
    add_management_page('YEA! Newsletter', 'YEA! Newsletter', 'manage_options', 'yea-news', 'yea_news_admin');
});

function yea_news_admin() {
    global $wpdb;
    if (!current_user_can('manage_options')) {
        return;
    }
    $page = max(1, absint($_GET['paged'] ?? 1));
    $names = $wpdb->get_col($wpdb->prepare(
        "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s ORDER BY option_id DESC LIMIT 26 OFFSET %d",
        $wpdb->esc_like('yea_news_member_') . '%', ($page - 1) * 25
    ));
    echo '<div class="wrap"><h1>YEA! Newsletter</h1>';
    if (!defined('YEA_BREVO_API_KEY') || !defined('YEA_BREVO_LIST_ID')) {
        echo '<p>New signups go directly to Brevo → YEA! Community after email confirmation. Only legacy WordPress signups appear here.</p>';
    }
    echo '<table class="widefat striped"><thead><tr><th>Email</th><th>Confirmed (UTC)</th><th>Brevo</th></tr></thead><tbody>';
    foreach (array_slice($names, 0, 25) as $name) {
        $row = get_option($name);
        if (!$row) continue;
        echo '<tr><td>' . esc_html($row['email']) . '</td><td>' . esc_html($row['confirmed']) . '</td><td>';
        if ($row['synced']) {
            echo 'Synced';
        } else {
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
            wp_nonce_field('yea_retry_' . $name);
            echo '<input type="hidden" name="action" value="yea_news_retry"><input type="hidden" name="member" value="' . esc_attr($name) . '">Pending <button class="button">Sync</button></form>';
        }
        echo '</td></tr>';
    }
    echo '</tbody></table>';
    if ($page > 1) echo '<a href="' . esc_url(add_query_arg('paged', $page-1)) . '">Previous</a> ';
    if (count($names) > 25) echo '<a href="' . esc_url(add_query_arg('paged', $page+1)) . '">Next</a>';
    echo '</div>';
}

add_action('admin_post_yea_news_retry', function () {
    $name = sanitize_key($_POST['member'] ?? '');
    if (!current_user_can('manage_options') || !preg_match('/^yea_news_member_[a-f0-9]{64}$/', $name)) {
        wp_die('Forbidden', '', ['response'=>403]);
    }
    check_admin_referer('yea_retry_' . $name);
    yea_news_sync($name);
    wp_safe_redirect(wp_get_referer() ?: admin_url('tools.php?page=yea-news'));
    exit;
});
