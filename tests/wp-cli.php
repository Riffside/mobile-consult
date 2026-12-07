<?php
// Run with WP-CLI eval-file in an installation with the plugin active.
if(!defined('WP_CLI')||!WP_CLI)exit;
$GLOBALS['rfmc_test_count']=0;
function rfmc_assert($ok,$message){$GLOBALS['rfmc_test_count']++;if(!$ok)WP_CLI::error($message);}
rfmc_assert(rfmc_whatsapp_url('+۹۷۱ ۵۰ ۱۲۳ ۴۵۶۷')==='https://wa.me/971501234567','Persian digits must normalize.');
rfmc_assert(rfmc_whatsapp_url('https://example.com/wrong')==='','Non-WhatsApp host must not become WhatsApp link.');
rfmc_assert(rfmc_whatsapp_url('123')==='','Incomplete number must stay unavailable.');
rfmc_assert(rfmc_url('javascript:alert(1)')==='','Script URL must be rejected.');
rfmc_assert(rfmc_url('https://user:secret@example.com')==='','Credential URLs must be rejected.');
rfmc_assert(rfmc_url('https://example.com/contact#form')==='https://example.com/contact#form','Configured contact URL must keep its fragment.');
$sanitized=rfmc_sanitize(array('enabled'=>1,'wechat_id'=>'<b>test_id</b>','telegram_url'=>array('bad')));
rfmc_assert($sanitized['wechat_id']==='test_id'&&$sanitized['telegram_url']==='','Stored values must be scalar and sanitized.');
$settings=array();
$filter=function()use(&$settings){return $settings;};add_filter('pre_option_rfmc_settings',$filter);
ob_start();rfmc_render();$html=ob_get_clean();
rfmc_assert(substr_count($html,'class="rfmc-channel rfmc-pending" disabled')===4,'Empty channels must all be disabled.');
rfmc_assert(strpos($html,esc_url(home_url('/contact/').'#message-form'))!==false,'Default form link missing.');
rfmc_assert(strpos($html,'aria-label="بستن پنل مشاوره"')!==false,'Explicit close button missing.');
$settings=array('enabled'=>1,'whatsapp'=>'+971501234567','telegram_url'=>'https://t.me/example','wechat_id'=>'test_wechat','instagram_url'=>'https://www.instagram.com/example/','contact_url'=>'https://example.com/contact#form');
ob_start();rfmc_render();$html=ob_get_clean();
rfmc_assert(strpos($html,'rfmc-pending')===false,'Configured channels should not remain pending.');
rfmc_assert(strpos($html,'data-wechat-id="test_wechat"')!==false,'WeChat copy fallback missing.');
rfmc_assert(strpos($html,'href="https://example.com/contact#form"')!==false,'Configured form URL not rendered.');
$settings=array('enabled'=>0);ob_start();rfmc_render();$html=ob_get_clean();
rfmc_assert($html==='','Disabled plugin must output no widget.');
remove_filter('pre_option_rfmc_settings',$filter);
if(!function_exists('get_plugin_data'))require_once ABSPATH.'wp-admin/includes/plugin.php';
$meta=get_plugin_data(WP_PLUGIN_DIR.'/riffside-mobile-consult/riffside-mobile-consult.php',false,false);
rfmc_assert($meta['Version']==='0.1.1'&&$meta['Author']==='riffside.ir','Requested version and author must match.');
WP_CLI::success($GLOBALS['rfmc_test_count'].' checks passed; no options persisted.');
