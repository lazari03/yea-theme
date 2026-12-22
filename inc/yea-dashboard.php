<?php
/** Home screen for YEA administrators. */
defined('ABSPATH') || exit;

function yea_dash_bands() {
    return ['under8'=>'Under 8','8-13'=>'8–13','14-17'=>'14–17','18-21'=>'18–21','22-25'=>'22–25','26plus'=>'26+'];
}
function yea_dash_age_field($current='') {
    echo '<label>Student age group (optional) <select name="yea_age_band"><option value="">Prefer not to say</option>';
    foreach (yea_dash_bands() as $key=>$title) {
        printf('<option value="%s" %s>%s</option>', esc_attr($key), selected($current,$key,false), esc_html($title));
    }
    echo '</select></label>';
}
add_action('wp_footer', static function () {
    if (is_user_logged_in() || !is_page('academy')) return;
    ob_start();
    yea_dash_age_field();
    $field = ob_get_clean();
    ?>
    <script>
    document.querySelectorAll('form input[name="yac_action"][value="register"]').forEach(function(action){
        const form=action.form;
        const label=form?.querySelector('input[name="eligible"]')?.closest('label');
        if(label && !form.elements.yea_age_band) label.insertAdjacentHTML('beforebegin',<?php echo wp_json_encode($field); ?>);
    });
    </script>
    <?php
}, 99);
add_action('added_user_meta', static function ($mid,$user,$key) {
    if ($key !== '_yac_registered_at' || ($_POST['yac_action'] ?? '') !== 'register') return;
    $band = sanitize_key($_POST['yea_age_band'] ?? '');
    if (isset(yea_dash_bands()[$band])) update_user_meta($user,'_yea_age_band',$band);
},10,3);
add_action('edit_user_profile', static function ($user) {
    if (!current_user_can('manage_options') || !in_array('subscriber',$user->roles,true)) return;
    echo '<h2>YEA! Academy</h2>';
    wp_nonce_field('yea_age_'.$user->ID,'yea_age_nonce');
    yea_dash_age_field(get_user_meta($user->ID,'_yea_age_band',true));
});
add_action('edit_user_profile_update', static function ($id) {
    if (!current_user_can('manage_options') || !current_user_can('edit_user',$id) || !wp_verify_nonce($_POST['yea_age_nonce'] ?? '', 'yea_age_'.$id)) return;
    $band = sanitize_key($_POST['yea_age_band'] ?? '');
    if (isset(yea_dash_bands()[$band])) update_user_meta($id,'_yea_age_band',$band);
    elseif ($band==='') delete_user_meta($id,'_yea_age_band');
});

function yea_dash_academy_data() {
    global $wpdb;
    $teachers = $roster = [];
    $courses = function_exists('yac_courses') ? yac_courses() : [];
    foreach ($courses as $course) {
        foreach ((array)get_post_meta($course->ID,'_yac_teachers',true) as $id) {
            if (absint($id)) $teachers[absint($id)] = true;
        }
        if (function_exists('yac_roster')) {
            foreach (yac_roster($course->ID) as $key=>$entry) $roster[$key] = true;
        }
    }
    $students = get_users(['role'=>'subscriber','fields'=>'ID','exclude'=>array_keys($teachers)]);
    $bands = array_fill_keys(array_keys(yea_dash_bands()),0);
    $unknown = count($students);
    foreach (array_chunk($students,500) as $ids) {
        $in = implode(',',array_map('absint',$ids));
        $values = $wpdb->get_col("SELECT meta_value FROM {$wpdb->usermeta} WHERE meta_key='_yea_age_band' AND user_id IN ($in)");
        foreach ($values as $value) {
            if (isset($bands[$value])) { $bands[$value]++; $unknown--; }
        }
    }
    $new = get_users(['role'=>'subscriber','number'=>5,'orderby'=>'user_registered','order'=>'DESC','fields'=>['ID','display_name','user_registered']]);
    $recent = get_users(['role'=>'subscriber','fields'=>'ID','date_query'=>[['after'=>gmdate('Y-m-d H:i:s',time()-30*DAY_IN_SECONDS),'inclusive'=>true]]]);
    return [
        'Student accounts'=>count($students), 'On course rosters'=>count($roster),
        'Courses'=>count($courses), 'Assigned teachers'=>count($teachers),
        'Certificates issued'=>(int)(wp_count_posts('yea_certificate')->private ?? 0),
        'New accounts · 30 days'=>count($recent), 'ages'=>$bands, 'unknown'=>max(0,$unknown),'latest'=>$new,
    ];
}
function yea_dash_visits() {
    $key = 'yea_dash_visits_' . wp_date('Ymd');
    $saved = get_transient($key);
    if (is_array($saved)) return $saved;
    $id = is_callable(['Jetpack_Options','get_option']) ? absint(Jetpack_Options::get_option('id')) : 0;
    if (!$id && wp_parse_url(home_url(), PHP_URL_HOST)==='yea.al') $id = 224265289;
    if (!$id) return [];
    $request = new WP_REST_Request('GET', '/jetpack/v4/stats-app/sites/'.$id.'/stats/visits');
    $request->set_query_params(['unit'=>'day','quantity'=>7,'stat_fields'=>'visitors,views']);
    $res = rest_do_request($request);
    if ($res->is_error()) return [];
    $raw = $res->get_data();
    if (!is_array($raw) || empty($raw['fields'])) return [];
    $days = [];
    foreach ($raw['data'] ?? [] as $row) {
        if (count($row)!==count($raw['fields'])) continue;
        $d = array_combine($raw['fields'],$row);
        if (isset($d['period'],$d['visitors'],$d['views'])) $days[] = [(string)$d['period'],absint($d['visitors']),absint($d['views'])];
    }
    if ($days) set_transient($key,$days,600);
    return $days;
}
function yea_dash_tiles($items) {
    echo '<div class="yd-tiles">';
    foreach ($items as $label=>$value) {
        echo '<div><b>'.esc_html(number_format_i18n($value)).'</b><span>'.esc_html($label).'</span></div>';
    }
    echo '</div>';
}
function yea_dash_overview() {
    if (!function_exists('yac_courses')) { echo '<p>Academy data unavailable.</p>'; return; }
    $data = yea_dash_academy_data();
    yea_dash_tiles(array_slice($data,0,6,true));
    echo '<p class="description">Student accounts exclude assigned teachers. Rosters count distinct account and participant name pairs across published courses.</p>';
    echo '<h3>Student age groups</h3>';
    foreach (yea_dash_bands()+['unknown'=>'Unknown'] as $key=>$label) {
        $count = $data['ages'][$key] ?? $data['unknown'];
        printf('<div class="yd-age"><span>%s</span><meter min="0" max="%d" value="%d"></meter><b>%d</b></div>',esc_html($label),max(1,$data['Student accounts']),$count,$count);
    }
    echo '<p class="description">Self-reported age band at registration or last profile edit.</p><h3>Latest account registrations</h3>';
    if (!$data['latest']) echo '<p>No registrations yet.</p>';
    foreach ($data['latest'] as $user) {
        printf('<div class="yd-row"><a href="%s">%s</a><time>%s</time></div>', esc_url(get_edit_user_link($user->ID)),esc_html($user->display_name),esc_html(get_date_from_gmt($user->user_registered,'M j, Y')));
    }
    echo '<p><a href="'.esc_url(admin_url('users.php?role=subscriber')).'">All accounts</a> · <a href="'.esc_url(admin_url('edit.php?post_type=yea_course')).'">Courses</a>';
    if (function_exists('yac_cert_admin_url')) echo ' · <a href="'.esc_url(yac_cert_admin_url()).'">Certificates</a>';
    echo '</p>';
}
function yea_dash_activity() {
    $days = yea_dash_visits();
    if ($days) {
        $today = end($days);
        $peak = max(1,max(array_column($days,1)));
        yea_dash_tiles(['Visitors · '.$today[0]=>$today[1], 'Views · '.$today[0]=>$today[2], 'Views · '.count($days).' days'=>array_sum(array_column($days,2))]);
        echo '<h3>Daily visitors</h3><div class="yd-bars">';
        foreach ($days as [$day,$people,$views]) {
            printf('<div title="%s"><b>%d</b><i style="height:%dpx"></i><span>%s</span></div>', esc_attr($day.' · '.$views.' views'),$people,max(1,round(70*$people/$peak)),esc_html(substr($day,5)));
        }
        echo '</div><p class="description">Jetpack · daily unique visitors · refreshed every 10 minutes</p>';
    } else {
        echo '<p>Jetpack visitor data is temporarily unavailable.</p>';
    }
    echo '<a href="'.esc_url(admin_url('admin.php?page=stats')).'">Open Jetpack Stats</a>';
    echo '<h3>CV Builder · '.esc_html(wp_date('F Y')).'</h3>';
    $prefix = 'yea_cv_v2_'.wp_date('Ym').'_';
    yea_dash_tiles(['CV preview created'=>(int)get_option($prefix.'created',0),'PDF requested'=>(int)get_option($prefix.'download',0)]);
    echo '<p class="description">Estimated unique browsers this month, counted once per action since tracking began. A download request does not confirm the file was saved.</p>';
}
function yea_dash_latest() {
    $posts = get_posts(['post_type'=>'post','post_status'=>'publish','numberposts'=>5,'orderby'=>'date','order'=>'DESC']);
    if (!$posts) echo '<p>No published posts yet.</p>';
    foreach ($posts as $i=>$post) {
        echo '<div class="yd-row">'.get_the_post_thumbnail($post,'thumbnail',['style'=>'width:56px;height:48px;object-fit:cover;border-radius:6px']);
        echo '<div style="flex:1">'.($i===0?'<strong>Latest · </strong>':'').esc_html(get_the_date('M j, Y',$post)).'<br><a href="'.esc_url(get_permalink($post)).'">'.esc_html(get_the_title($post)).'</a></div>';
        if (current_user_can('edit_post',$post->ID)) echo '<a href="'.esc_url(get_edit_post_link($post->ID)).'">Edit</a>';
        echo '</div>';
    }
}

add_action('rest_api_init',static function(){
    register_rest_route('yea/v1','/dashboard-summary',[
        'methods'=>'GET',
        'permission_callback'=>static function(){return current_user_can('manage_options');},
        'callback'=>static function(){
            if (!function_exists('yac_courses')) return new WP_Error('no_academy','Academy unavailable',['status'=>503]);
            $counts=yea_dash_academy_data();
            unset($counts['latest']);
            $counts['visitor_days']=count(yea_dash_visits());
            $counts['local_cv']=yea_local_cv_plugin();
            $counts['cv_update_listed']=isset(get_site_transient('update_plugins')->response['cv-builder/cv-builder.php']);
            $response=rest_ensure_response($counts);
            $response->header('Cache-Control','private, no-store');
            return $response;
        },
    ]);
});

function yea_dash_writer() {
    ?>
    <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" id="yd-writer">
        <input type="hidden" name="action" value="yea_dash_write">
        <?php wp_nonce_field('yea_dash_write','yd_token'); ?>
        <label for="yd-title">Post title</label>
        <input type="text" id="yd-title" class="widefat" name="yd_title" required maxlength="250" placeholder="Enter a headline">
        <label for="yd_content">Post content</label>
        <?php wp_editor('', 'yd_content', ['textarea_rows'=>12,'media_buttons'=>current_user_can('upload_files'),'teeny'=>true,'tinymce'=>['wp_autoresize_on'=>false]]); ?>
        <div class="yd-fields">
        <div><label for="yd-category">Category</label>
        <?php wp_dropdown_categories(['name'=>'yd_category','id'=>'yd-category','hide_empty'=>false,'hierarchical'=>true,'selected'=>get_option('default_category')]); ?></div>
        <?php if (current_user_can('upload_files')) : ?>
        <div><label for="yd-image">Featured image</label>
        <input type="hidden" id="yd-thumb" name="yd_thumb">
        <img id="yd-preview" hidden alt="" style="width:100%;max-height:170px;object-fit:contain">
        <button type="button" id="yd-image" class="button">Choose image</button>
        <button type="button" id="yd-remove" class="button-link" hidden>Remove</button></div>
        <?php endif; ?>
        </div>
        <div class="yd-row">
        <button class="button" name="yd_status" value="draft">Save draft</button>
        <a href="<?php echo esc_url(admin_url('post-new.php')); ?>">Full editor</a>
        <?php if (current_user_can('publish_posts')) : ?>
        <button class="button button-primary" name="yd_status" value="publish">Publish</button>
        <?php endif; ?>
        </div>
    </form>
    <script>
    (function(){
        const form=document.getElementById('yd-writer');
        form.addEventListener('submit',e=>{
            if(window.tinyMCE) window.tinyMCE.triggerSave();
            if(!form.yd_title.value.trim() || !form.yd_content.value.trim()){
                e.preventDefault(); alert('Enter a title and post content.'); return;
            }
            if(e.submitter?.value==='publish' && !confirm('Publish this post on yea.al now?'))e.preventDefault();
        });
        const pick=document.getElementById('yd-image');
        if(!pick)return;
        const thumb=document.getElementById('yd-thumb'),preview=document.getElementById('yd-preview'),remove=document.getElementById('yd-remove');
        let frame;
        pick.onclick=()=>{
            if(!frame){
                frame=wp.media({title:'Featured image',button:{text:'Use this image'},library:{type:'image'},multiple:false});
                frame.on('select',()=>{
                    const img=frame.state().get('selection').first().toJSON();
                    thumb.value=img.id; preview.src=img.sizes?.medium?.url||img.url;
                    preview.hidden=remove.hidden=false;
                });
            }
            frame.open();
        };
        remove.onclick=()=>{thumb.value='';preview.removeAttribute('src');preview.hidden=remove.hidden=true;};
    })();
    </script>
    <?php
}
add_action('admin_post_yea_dash_write', static function () {
    if (!current_user_can('manage_options') || !current_user_can('edit_posts')) wp_die('Access denied.', '', ['response'=>403]);
    check_admin_referer('yea_dash_write','yd_token');
    $title = sanitize_text_field(wp_unslash($_POST['yd_title'] ?? ''));
    $body = trim(wp_kses_post(wp_unslash($_POST['yd_content'] ?? '')));
    $cat = absint($_POST['yd_category'] ?? 0);
    $image = absint($_POST['yd_thumb'] ?? 0);
    $publish = ($_POST['yd_status'] ?? '')==='publish';
    if ($publish && !current_user_can('publish_posts')) wp_die('Publishing is not allowed.');
    if ($title==='' || $body==='' || !term_exists($cat,'category') || !current_user_can(get_taxonomy('category')->cap->assign_terms)) wp_die('Check your title, content and category.', '', ['back_link'=>true]);
    if ($image && (!current_user_can('upload_files') || !current_user_can('edit_post',$image) || !wp_attachment_is_image($image))) wp_die('Choose a valid featured image.', '', ['back_link'=>true]);
    $id = wp_insert_post(wp_slash(['post_type'=>'post','post_title'=>$title,'post_content'=>$body,'post_category'=>[$cat],'post_status'=>'draft','post_author'=>get_current_user_id()]),true);
    if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()), '', ['back_link'=>true]);
    if ($image && !set_post_thumbnail($id,$image)) wp_die('Draft saved. Featured image failed. <a href="'.esc_url(get_edit_post_link($id,'raw')).'">Edit draft</a>');
    if ($publish && is_wp_error(wp_update_post(['ID'=>$id,'post_status'=>'publish'],true))) wp_die('Publishing failed. Your post is saved as a draft.');
    wp_safe_redirect(admin_url('index.php?yea_post_saved='.$id),303);
    exit;
});
add_action('wp_dashboard_setup',static function () {
    if (!current_user_can('manage_options')) return;
    global $wp_meta_boxes;
    $wp_meta_boxes['dashboard'] = [];
    remove_action('welcome_panel','wp_welcome_panel');
    add_filter('get_user_option_show_welcome_panel','__return_zero');
    add_filter('get_user_option_screen_layout_dashboard',static function(){return 2;});
    add_filter('get_user_option_meta-box-order_dashboard', static function(){
        return ['normal'=>'yea_writer,yea_latest','side'=>'yea_activity,yea_academy_stats','column3'=>'','column4'=>''];
    });
    if (current_user_can('edit_posts')) wp_add_dashboard_widget('yea_writer','Write a post','yea_dash_writer',null,null,'normal','high');
    wp_add_dashboard_widget('yea_latest','Latest posts','yea_dash_latest',null,null,'normal','default');
    wp_add_dashboard_widget('yea_activity','Visitors & CV Builder','yea_dash_activity',null,null,'side','high');
    wp_add_dashboard_widget('yea_academy_stats','YEA! Academy','yea_dash_overview',null,null,'side','default');
},PHP_INT_MAX);
add_action('admin_enqueue_scripts', static function ($hook) {
    if ($hook!=='index.php' || !current_user_can('manage_options')) return;
    if (current_user_can('upload_files')) wp_enqueue_media();
    wp_enqueue_editor();
    wp_add_inline_style('dashboard','
    #dashboard-widgets .postbox[id^="yea_"]{border-radius:12px;border-color:#dce3eb;box-shadow:0 2px 6px #13294108;overflow:hidden}
    #dashboard-widgets .postbox[id^="yea_"] .inside{padding:16px;margin:0}
    #dashboard-widgets .postbox[id^="yea_"] .hndle{padding:14px 16px;font-size:16px;color:#182e45}
    .yd-tiles,.yd-fields{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(132px,100%),1fr));gap:10px;margin:0 0 14px}
    #yea_academy_stats .yd-tiles{grid-template-columns:repeat(3,minmax(0,1fr))}
    .yd-tiles>div{background:#edf5fb;border-radius:9px;padding:12px;color:#203e58;overflow-wrap:anywhere}
    .yd-tiles b{display:block;font-size:25px;line-height:1.25;color:#124873}
    .yd-row,.yd-age{display:flex;align-items:center;justify-content:space-between;gap:12px;border-top:1px solid #edf0f4;padding:10px 0}
    .yd-age{padding:5px 0}.yd-age span{width:72px}.yd-age meter{flex:1;min-width:0}.yd-age b{min-width:24px;text-align:right}
    .yd-row time{white-space:nowrap;color:#526579}
    .yd-bars{display:flex;align-items:flex-end;gap:6px}.yd-bars div{flex:1;text-align:center;font-size:11px}
    .yd-bars i{display:block;max-width:36px;background:#2271b1;border-radius:4px 4px 0 0;margin:4px auto}
    #yd-writer label[for^="yd"]{display:block;font-weight:600;margin:12px 0 6px}
    #yd-title{font-size:18px;padding:5px 10px}.yd-fields select{width:100%;max-width:100%}
    #yd-writer .yd-row{flex-wrap:wrap;padding-bottom:0}#yd-remove{margin-left:6px}
    @media(max-width:480px){#yea_academy_stats .yd-tiles{grid-template-columns:repeat(2,minmax(0,1fr))}.yd-bars{gap:2px}}
    ');
});
add_action('admin_notices',static function(){
    $id=absint($_GET['yea_post_saved'] ?? 0);
    if (!$id || !current_user_can('manage_options') || !current_user_can('edit_post',$id) || get_post_type($id)!=='post') return;
    printf('<div class="notice notice-success is-dismissible"><p>%s <a href="%s">Edit post</a></p></div>',get_post_status($id)==='publish'?'Post published.':'Draft saved.',esc_url(get_edit_post_link($id)));
});
