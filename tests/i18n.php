<?php
/** Integration-like checks for JSON persistence, DOM translation and protected form values. */
define('ABSPATH', '/test/');
$options=[];$query=['yea_lang'=>'de'];$hooks=[];$root=sys_get_temp_dir().'/yea-i18n-test-'.bin2hex(random_bytes(5));
function add_action($name,$cb,...$rest){$GLOBALS['hooks'][$name][]=$cb;}function add_filter(...$args){add_action(...$args);}function register_activation_hook(...$args){}function register_deactivation_hook(...$args){}
function wp_clear_scheduled_hook(...$args){}
function wp_next_scheduled(...$args){return time()+100;}function wp_schedule_event(...$args){}function wp_schedule_single_event(...$args){}
function get_option($key,$default=false){return $GLOBALS['options'][$key]??$default;}function update_option($key,$value,...$rest){$GLOBALS['options'][$key]=$value;}function delete_option($key){unset($GLOBALS['options'][$key]);}
function wp_upload_dir(){return ['basedir'=>$GLOBALS['root']];}function wp_mkdir_p($path){return is_dir($path)||mkdir($path,0777,true);}function wp_json_encode($v,$flags=0){return json_encode($v,$flags);}
function get_query_var($key,$default=''){return $GLOBALS['query'][$key]??$default;}function home_url($path='/'){return 'https://yea.test'.$path;}function wp_parse_url($url){return parse_url($url);}function wp_unslash($v){return stripslashes($v);}
function check($condition,$message){if(!$condition)throw new RuntimeException($message);}
require __DIR__.'/../bundled-plugins/yea-i18n/yea-i18n.php';
wp_mkdir_p($root.'/yea-i18n');
$catalog=[YEA_JSON_Languages::key('Hello')=>'Hallo $1',YEA_JSON_Languages::key('School')=>'Schule',YEA_JSON_Languages::key('Find a project')=>'Projekt finden'];
file_put_contents($root.'/yea-i18n/de.json',json_encode($catalog));
check(yea_i18n_t('Hello')==='Hallo $1','Saved JSON translation');
check(yea_i18n_t('Unknown')==='Unknown','Unknown strings retain source');
check(yea_i18n_t('Welcome {{project}}',['project'=>'<private>'])==='Welcome <private>','Interpolation preserves user data as text');
check(YEA_JSON_Languages::url('https://yea.test/en/awards/?a=1#join','de')==='https://yea.test/de/awards/?a=1#join','Language switch retains page, query and anchor');
foreach(['https://other.test/about/','mailto:hello@yea.test','#section','https://yea.test/wp-json/yea/v1/award-delivery/status','https://yea.test/wp-content/a.pdf'] as $url){check(YEA_JSON_Languages::url($url,'de')===$url,'Protected URL '.$url);}
$rules=YEA_JSON_Languages::rules(['^news/([^/]+)/?$'=>'index.php?name=$matches[1]']);
check($rules['^(sq|en|de)/news/([^/]+)/?$']==='index.php?name=$matches[2]&yea_lang=$matches[1]','Rewrite capture groups shift correctly');
$html='<!doctype html><html><head><title>Hello</title><script>const label="Hello";</script></head><body><p>Hello</p><pre>Hello</pre><div translate="no">Hello</div><select name="school"><option>School</option><option value="original">School</option></select><input name="code" value="Hello" placeholder="Find a project"><textarea>Hello</textarea><a href="https://yea.test/awards/">Hello</a><span class="award-selected-files">Hello</span></body></html>';
$output=YEA_JSON_Languages::render($html);
$dom=new DOMDocument();@$dom->loadHTML($output);$xpath=new DOMXPath($dom);
check($xpath->query('//p')->item(0)->textContent==='Hallo $1','Literal dollar sign is not a regex replacement');
check($xpath->query('//option')->item(0)->getAttribute('value')==='School','Implicit option value remains unchanged');
check($xpath->query('//option')->item(1)->getAttribute('value')==='original','Explicit option value remains unchanged');
check($xpath->query('//option')->item(0)->textContent==='Schule','Visible option label translated');
check($xpath->query('//input')->item(0)->getAttribute('value')==='Hello','Registration code untouched');
check($xpath->query('//textarea')->item(0)->textContent==='Hello','Textarea untouched');
check($xpath->query('//pre')->item(0)->textContent==='Hello','Code block untouched');
check($xpath->query('//span')->item(0)->textContent==='Hello','Selected filename untouched');
check($xpath->query('//div')->item(0)->textContent==='Hello','Explicit translation exclusion');
check(str_contains($output,'const label="Hello";'),'Inline JavaScript untouched');
check(!str_contains($output,'<?xml'),'Temporary encoding declaration removed');
check(!str_contains(file_get_contents(__DIR__.'/../bundled-plugins/yea-i18n/yea-i18n.php'),'wp_ai_client_prompt'),'Offline mode contains no AI provider calls');
// Routing and switcher tests
function remove_query_arg($name,$url){return $url;}
$options=['yea_i18n_enabled'=>true,'show_on_front'=>'page','page_on_front'=>2270];
check(YEA_JSON_Languages::front_page(['yea_lang'=>'en'])['page_id']===2270,'Localized front page');
check(!isset(YEA_JSON_Languages::front_page(['yea_lang'=>'de','s'=>'Test'])['page_id']),'Localized search');
check(!YEA_JSON_Languages::canonical('https://yea.test/about/','https://yea.test/de/about/'),'No canonical loop');
$_SERVER['REQUEST_URI']='/de/about/?q=1&x=2';
foreach(['sq','en','de'] as $code){
    $query['yea_lang']=$code;
    $page=YEA_JSON_Languages::render('<html><body><header id="header"><nav class="yea-sector-nav"></nav></header><a href="/about/">About</a></body></html>');
    $test=new DOMDocument();
    @$test->loadHTML($page);
    $xp=new DOMXPath($test);
    check($xp->query('//details//a[@hreflang]')->length===3,'Three language links');
    check($xp->query('//details//a[@aria-current="page"]')->item(0)->getAttribute('href')==="https://yea.test/$code/about/?q=1&x=2",'Keep current page and query');
    check($xp->query('//body/a')->item(0)->getAttribute('href')==="https://yea.test/$code/about/",'Keep language on navigation');
}
$query=[];
check(YEA_JSON_Languages::lang()==='sq','Albanian default');
function get_the_title($post){return 'Ideas &#038; teamwork';}
function get_the_date($format,$post){return 'May 20, 2023';}
function get_the_excerpt($post){return 'Generated preview&#8230;';}
function apply_filters($filter,$value){return '<p>'.$value.'</p>';}
function get_the_terms($post,$taxonomy){return [(object)['name'=>$taxonomy==='category'?'Latest News':'Youth exchange']];}
$blog=YEA_JSON_Languages::blog_sources((object)['post_excerpt'=>'']);
foreach(['Ideas & teamwork','May 20, 2023','Generated preview…','Latest News','Youth exchange'] as $label){
    check(isset($blog[YEA_JSON_Languages::key($label)]),'Missing blog translation source '.$label);
}
function shortcode_exists($name){return $name==='yea_academy_portal';}
function do_shortcode($shortcode){
    check($_GET===['yac'=>'details','course'=>'4661'],'Only request the course detail view');
    return '<div class="yac-detail-hero"><a>Join course</a></div><div class="yac-detail-text"><p>Course outline</p><form>Private registration</form></div><nav>Personal menu</nav>';
}
$_GET=['s'=>'original'];
$course=(object)['post_status'=>'publish','post_title'=>'Course title','post_excerpt'=>'Course summary','post_content'=>'<p>Course body</p>','ID'=>4661];
$copy=YEA_JSON_Languages::course_sources($course);
foreach(['Course title','Course summary','Course body','Course outline','Join course'] as $source){
    check(isset($copy[YEA_JSON_Languages::key($source)]),'Course source '.$source);
}
check(count($copy)===5 && $_GET===['s'=>'original'],'Keep private text out and restore request');
$course->post_status='draft';
check(!YEA_JSON_Languages::course_sources($course),'Exclude unpublished courses');
foreach(glob($root.'/yea-i18n/*') as $file){unlink($file);}rmdir($root.'/yea-i18n');rmdir($root);
echo "Offline JSON language checks passed.\n";

function is_embed(){return false;}
function is_404(){return false;}
function is_trackback(){return false;}
function is_customize_preview(){return false;}
function wp_is_json_request(){return false;}
function wp_doing_ajax(){return false;}
$query=[];
$_SERVER['REQUEST_METHOD']='GET';
$_SERVER['REQUEST_URI']='/academy/?yac=details&course=4642';
foreach (['17.118.208.0'=>'sq','17.118.211.255'=>'sq','2.16.16.0'=>'de','1.178.10.255'=>'de',
    '2001:470:181::'=>'sq','2001:470:26b::'=>'de','2001:418:144d::'=>'de',
    '::ffff:2.16.16.0'=>'de','8.8.8.8'=>'en',''=>'en','invalid'=>'en'] as $ip=>$expected) {
    $_SERVER['REMOTE_ADDR']=$ip;
    check(YEA_JSON_Languages::entry_url()==="https://yea.test/$expected/academy/?yac=details&course=4642","Geo $ip");
}
$_COOKIE['yea_language']='sq';
check(YEA_JSON_Languages::entry_url()==='https://yea.test/sq/academy/?yac=details&course=4642','manual preference');
$_SERVER['REQUEST_URI']='/de/academy/';
check(!YEA_JSON_Languages::entry_url(),'explicit URL wins');
$_SERVER['REQUEST_URI']='/';
$_SERVER['REQUEST_METHOD']='POST';
check(!YEA_JSON_Languages::entry_url(),'never redirect submissions');
echo "Country routing passed.\n";
