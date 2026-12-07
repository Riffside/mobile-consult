<?php
/**
 * Plugin Name: Riffside Mobile Consult
 * Description: دکمه شناور مشاوره در موبایل با واتساپ، تلگرام، ویچت، اینستاگرام و فرم تماس.
 * Version: 0.1.1
 * Author: riffside.ir
 * Author URI: https://riffside.ir
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: riffside-mobile-consult
 */
defined('ABSPATH') || exit;
define('RFMC_VERSION','0.1.1');

function rfmc_options(){
    return wp_parse_args(get_option('rfmc_settings',array()),array('enabled'=>1,'whatsapp'=>'','telegram_url'=>'','wechat_url'=>'','wechat_id'=>'','instagram_url'=>'','contact_url'=>''));
}
function rfmc_digits($value){return strtr($value,array('۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٠'=>'0','١'=>'1','٢'=>'2','٣'=>'3','٤'=>'4','٥'=>'5','٦'=>'6','٧'=>'7','٨'=>'8','٩'=>'9'));}
function rfmc_url($value){
    $url=esc_url_raw(trim((string)$value),array('http','https'));
    $parts=wp_parse_url($url);
    if(!$parts||empty($parts['host'])||empty($parts['scheme'])||!in_array(strtolower($parts['scheme']),array('http','https'),true)||isset($parts['user'])||isset($parts['pass']))return '';
    return $url;
}
function rfmc_whatsapp_url($value){
    $value=trim(rfmc_digits((string)$value));
    if(preg_match('~^https?://~i',$value)){
        $url=rfmc_url($value);$host=strtolower((string)wp_parse_url($url,PHP_URL_HOST));
        return in_array($host,array('wa.me','api.whatsapp.com','web.whatsapp.com','www.whatsapp.com','chat.whatsapp.com'),true)?$url:'';
    }
    if(!preg_match('/^\+?[0-9() .-]+$/',$value))return '';
    $number=preg_replace('/\D/','',$value);
    return strlen($number)>=7&&strlen($number)<=15?'https://wa.me/'.$number:'';
}
function rfmc_sanitize($input){
    $input=is_array($input)?$input:array();$out=array('enabled'=>empty($input['enabled'])?0:1);
    foreach(array('whatsapp','telegram_url','wechat_url','wechat_id','instagram_url','contact_url') as $key){
        $value=isset($input[$key])&&is_scalar($input[$key])?trim((string)$input[$key]):'';
        if($key==='wechat_id')$out[$key]=substr(sanitize_text_field($value),0,120);
        elseif($key==='whatsapp')$out[$key]=rfmc_whatsapp_url($value)?sanitize_text_field(rfmc_digits($value)):'';
        else $out[$key]=rfmc_url($value);
        if($value!==''&&$out[$key]==='')add_settings_error('rfmc_settings','rfmc_'.$key,'یکی از لینک‌ها یا شماره واتساپ معتبر نبود؛ آن را بررسی کنید.');
    }
    return $out;
}
add_action('admin_init',function(){register_setting('rfmc_settings_group','rfmc_settings',array('type'=>'array','sanitize_callback'=>'rfmc_sanitize','default'=>array()));});
add_action('admin_menu',function(){add_options_page('مشاوره شناور ریف‌ساید','مشاوره شناور','manage_options','riffside-mobile-consult','rfmc_settings_page');});
add_filter('plugin_action_links_'.plugin_basename(__FILE__),function($links){array_unshift($links,'<a href="'.esc_url(admin_url('options-general.php?page=riffside-mobile-consult')).'">تنظیمات</a>');return $links;});
function rfmc_settings_page(){
    if(!current_user_can('manage_options'))return;
    $o=rfmc_options();
    $fields=array(
        'whatsapp'=>array('واتساپ','شماره با کد کشور، یا لینک کامل wa.me؛ بدون شماره واقعی، گزینه به‌زودی می‌ماند.'),
        'telegram_url'=>array('تلگرام','لینک کامل حساب یا کانال تلگرام، مانند https://t.me/username'),
        'wechat_url'=>array('لینک ویچت','اگر لینک اشتراک‌گذاری ویچت دارید، وارد کنید؛ در غیر این صورت شناسه را در فیلد بعد بنویسید.'),
        'wechat_id'=>array('شناسه ویچت','وقتی لینک ویچت خالی باشد، شناسه نمایش داده می‌شود و دکمه کپی خواهد داشت.'),
        'instagram_url'=>array('اینستاگرام','لینک کامل صفحه اینستاگرام.'),
        'contact_url'=>array('آدرس صفحه تماس با ما','در صورت خالی بودن، دکمه به فرم صفحه /contact/#message-form می‌رود.')
    ); ?>
    <div class="wrap" dir="rtl"><h1>مشاوره شناور ریف‌ساید</h1><p>نسخه <?php echo esc_html(RFMC_VERSION); ?> — سازنده: <a href="https://riffside.ir" target="_blank" rel="noopener noreferrer">riffside.ir</a></p>
    <p>این دکمه در عرض‌های ۸۰۰ پیکسل و کمتر نمایش داده می‌شود. گزینه‌های بدون اطلاعات، با وضعیت «به‌زودی» نمایش داده می‌شوند.</p>
    <?php settings_errors('rfmc_settings'); ?>
    <form method="post" action="options.php"><?php settings_fields('rfmc_settings_group'); ?><table class="form-table" role="presentation">
    <tr><th>نمایش دکمه</th><td><label><input type="checkbox" name="rfmc_settings[enabled]" value="1" <?php checked($o['enabled'],1); ?>> دکمه شناور در موبایل فعال باشد</label></td></tr>
    <?php foreach($fields as $key=>$field): ?>
    <tr><th><label for="rfmc-<?php echo esc_attr($key); ?>"><?php echo esc_html($field[0]); ?></label></th><td>
    <input class="regular-text" type="<?php echo in_array($key,array('whatsapp','wechat_id'),true)?'text':'url'; ?>" dir="ltr" id="rfmc-<?php echo esc_attr($key); ?>" name="rfmc_settings[<?php echo esc_attr($key); ?>]" value="<?php echo esc_attr($o[$key]); ?>" <?php if($key==='contact_url')echo 'placeholder="'.esc_attr(home_url('/contact/').'#message-form').'"'; ?>>
    <p class="description"><?php echo esc_html($field[1]); ?></p></td></tr>
    <?php endforeach; ?></table><?php submit_button('ذخیره تنظیمات'); ?></form></div>
<?php }
add_action('wp_enqueue_scripts',function(){
    if(empty(rfmc_options()['enabled']))return;
    wp_enqueue_style('riffside-mobile-consult',plugins_url('assets/mobile-consult.css',__FILE__),array(),RFMC_VERSION);
    wp_enqueue_script('riffside-mobile-consult',plugins_url('assets/mobile-consult.js',__FILE__),array(),RFMC_VERSION,true);
});
function rfmc_icon($name){return '<img src="'.esc_url(plugins_url('assets/'.$name.'.svg',__FILE__)).'" alt="" width="24" height="24">';}
function rfmc_render(){
    $o=rfmc_options();if(empty($o['enabled']))return;
    $channels=array(
      'whatsapp'=>array('واتساپ',rfmc_whatsapp_url($o['whatsapp'])),
      'telegram'=>array('تلگرام',rfmc_url($o['telegram_url'])),
      'wechat'=>array('ویچت',rfmc_url($o['wechat_url'])),
      'instagram'=>array('اینستاگرام',rfmc_url($o['instagram_url']))
    );
    $form=rfmc_url($o['contact_url']);if(!$form)$form=home_url('/contact/').'#message-form'; ?>
    <details class="rfmc-widget" id="rfmc-widget" dir="rtl">
      <summary class="rfmc-trigger" aria-controls="rfmc-panel"><?php echo rfmc_icon('chat'); ?><span>مشاوره</span><span class="rfmc-toggle-mark" aria-hidden="true">+</span></summary>
      <section class="rfmc-panel" id="rfmc-panel" aria-labelledby="rfmc-title">
        <div class="rfmc-panel-head"><div><p class="rfmc-eyebrow">در ارتباط باشیم</p><h2 id="rfmc-title">از کدام راه راحت‌ترید؟</h2></div><button type="button" class="rfmc-close" aria-label="بستن پنل مشاوره"><span aria-hidden="true">×</span></button></div>
        <nav class="rfmc-links" aria-label="راه‌های مشاوره">
          <?php foreach($channels as $key=>$entry):
            $content='<span class="rfmc-channel-icon">'.rfmc_icon($key).'</span><span class="rfmc-channel-name">'.esc_html($entry[0]).'</span>';
            if($entry[1])echo '<a class="rfmc-channel" href="'.esc_url($entry[1]).'" target="_blank" rel="noopener noreferrer">'.$content.'<span class="rfmc-row-arrow" aria-hidden="true">↖</span></a>';
            elseif($key==='wechat'&&$o['wechat_id']!=='')echo '<button type="button" class="rfmc-channel rfmc-copy" data-wechat-id="'.esc_attr($o['wechat_id']).'">'.$content.'<span class="rfmc-channel-meta">کپی شناسه</span></button><p class="rfmc-wechat-id" dir="ltr">'.esc_html($o['wechat_id']).'</p>';
            else echo '<button type="button" class="rfmc-channel rfmc-pending" disabled>'.$content.'<span class="rfmc-channel-meta">به‌زودی</span></button>';
          endforeach; ?>
          <a class="rfmc-form-link" href="<?php echo esc_url($form); ?>"><?php echo rfmc_icon('form'); ?><span>تکمیل فرم تماس</span><span aria-hidden="true">↖</span></a>
        </nav>
        <p class="rfmc-status" role="status" aria-live="polite"></p>
      </section>
    </details>
<?php }
add_action('wp_footer','rfmc_render',5);
