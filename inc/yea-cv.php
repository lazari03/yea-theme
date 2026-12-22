<?php
/** YEA's local CV plugin and aggregate activity counters. */
defined('ABSPATH') || exit;

function yea_local_cv_plugin() {
    static $local;
    if (isset($local)) return $local;
    $file = WP_PLUGIN_DIR . '/cv-builder/cv-builder.php';
    if (!is_readable($file)) return $local = false;
    $headers = get_file_data($file, ['author'=>'Author','name'=>'Plugin Name']);
    return $local = (strtolower(trim($headers['author'])) === 'yea' && $headers['name'] === 'CV Builder');
}
add_filter('all_plugins', static function ($plugins) {
    $id = 'cv-builder/cv-builder.php';
    if (isset($plugins[$id]) && yea_local_cv_plugin()) {
        $plugins[$id]['Name'] = 'YEA! CV Builder';
        $plugins[$id]['Title'] = 'YEA! CV Builder';
        $plugins[$id]['PluginURI'] = home_url('/cv-builder/');
    }
    return $plugins;
});
function yea_cv_skip_unrelated_release($value) {
    $id = 'cv-builder/cv-builder.php';
    if (isset($value->response[$id]) && yea_local_cv_plugin()) {
        $update = $value->response[$id];
        if (($update->slug ?? '') === 'cv-builder' || str_contains((string)($update->package ?? ''), 'downloads.wordpress.org/plugin/cv-builder.')) {
            unset($value->response[$id]);
        }
    }
    return $value;
}
add_filter('site_transient_update_plugins', 'yea_cv_skip_unrelated_release', 999);
add_filter('pre_set_site_transient_update_plugins', 'yea_cv_skip_unrelated_release', 999);

// Only count a successful PDF creation or a browser download initiation on the builder page.
// No document data, user identifiers or form values are sent.
add_action('wp_footer', static function () {
    if (!is_page(4721) || !yea_local_cv_plugin()) return;
    $month = wp_date('Ym');
    $cfg = ['url'=>admin_url('admin-ajax.php'), 'month'=>$month, 'nonce'=>wp_create_nonce('yea_cv_event')];
    ?>
    <script>
    (function(cfg){
        const root = document.querySelector('.cvb');
        if (!root || window.yeaCvCounting || navigator.doNotTrack === '1') return;
        window.yeaCvCounting = true;
        const pending = new Set();
        function track(event) {
            const key = 'yea.cv.' + event;
            if (pending.has(event)) return;
            try { if (localStorage.getItem(key) === cfg.month) return; } catch (_) {}
            pending.add(event);
            const body = new URLSearchParams({action:'yea_cv_event',event,nonce:cfg.nonce});
            fetch(cfg.url,{method:'POST',body,keepalive:true,credentials:'same-origin'})
                .then(r=>r.json()).then(r=>{
                    if (!r.success) throw Error();
                    try { localStorage.setItem(key, cfg.month); } catch (_) {}
                }).catch(()=>pending.delete(event));
        }
        let activeUntil = 0;
        const urls = new Set();
        root.addEventListener('click',()=>{activeUntil = Date.now()+60000;},true);
        const make = URL.createObjectURL;
        if (make) URL.createObjectURL = function(blob) {
            const url = make.apply(this, arguments);
            if (Date.now() < activeUntil && blob instanceof Blob && !(blob instanceof File) && blob.type.startsWith('application/pdf')) {
                urls.add(url);
                track('created');
            }
            return url;
        };
        function checkLink(link) {
            if (!link || Date.now() > activeUntil || !link.hasAttribute('download')) return;
            if (urls.has(link.href) || link.href.startsWith('data:application/pdf') ||
                (link.href.startsWith('blob:') && /\.pdf$/i.test(link.download))) {
                track('created');
                track('download');
            }
        }
        // PDF libraries also click detached links, which never bubble to document.
        const click = HTMLAnchorElement.prototype.click;
        HTMLAnchorElement.prototype.click = function(){
            const result = click.apply(this, arguments);
            checkLink(this);
            return result;
        };
        document.addEventListener('click', e=>{
            const link = e.target.closest?.('a[download]');
            if (link) queueMicrotask(()=>{if (!e.defaultPrevented) checkLink(link);});
        },true);
        const dispatch = HTMLAnchorElement.prototype.dispatchEvent;
        HTMLAnchorElement.prototype.dispatchEvent = function(event) {
            const result = dispatch.apply(this, arguments);
            if (result && event.type === 'click') checkLink(this);
            return result;
        };
    })(<?php echo wp_json_encode($cfg); ?>);
    </script>
    <?php
}, 1);

function yea_cv_record_event() {
    global $wpdb;
    check_ajax_referer('yea_cv_event', 'nonce');
    $event = $_POST['event'] ?? '';
    if (!in_array($event, ['created','download'], true)) wp_send_json_error(null,400);
    $bucket = 'yea_cv_limit_' . wp_hash(($_SERVER['REMOTE_ADDR'] ?? '') . wp_date('YmdH'));
    $requests = (int)get_transient($bucket);
    if ($requests >= 120) wp_send_json_error(null,429);
    set_transient($bucket, $requests+1, HOUR_IN_SECONDS);
    $key = 'yea_cv_' . wp_date('Ym') . '_' . $event;
    add_option($key, '0', '', false);
    $ok = $wpdb->query($wpdb->prepare("UPDATE {$wpdb->options} SET option_value = CAST(option_value AS UNSIGNED)+1 WHERE option_name=%s", $key));
    if (!$ok) wp_send_json_error(null,500);
    wp_cache_delete($key, 'options');
    wp_send_json_success();
}
add_action('wp_ajax_nopriv_yea_cv_event', 'yea_cv_record_event');
add_action('wp_ajax_yea_cv_event', 'yea_cv_record_event');
