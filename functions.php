<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;
if(!defined('ABSPATH')) exit;
require_once 'parsframework.php';









if(!class_exists('Functions')){
class Functions extends \PFT\PFT{







static function construct(array $args=[]){
parent::construct($args);
}









static function configs(){
}







static function wcConfigs(){
}








static function postType(){
}










static function shortcodes(){

\add_shortcode('import',function($args){

if(empty($args['path'])) return false;

$explode=explode('-',$args['path']);

$method=array_pop($explode);

$prefix='PFT\\Templates\\';

$class=$prefix.implode('\\',$explode);

if(class_exists($class) && method_exists($class,$method)){
return $class::$method();
}
});

\add_shortcode('redirect',function($args){

if(empty($args['url'])) return false;

\wp_redirect(esc_url($args['url']),301);
exit;
});

}










static function templateRedirect(){

\add_action('template_redirect',function(){

});

}










static function addThemeSupport(){

\add_action('after_setup_theme',function(){

foreach([
'post-thumbnails',
'custom-logo',
'woocommerce',
'wc-product-gallery-slider',
'wc-product-gallery-lightbox',
'wc-product-gallery-zoom',
//'title-tag',
] as $key){
add_theme_support($key);
}
});

}








static function nav(){

require_once get_template_directory().'/assets/lib/bootstrap-walker-lib/bootstrap-walker.php';

\add_action('after_setup_theme',function(){

\register_nav_menus([
'mainMenu'=>'منوی اصلی',
'shopMenu'=>'منوی فروشگاه',
]);
});

}








static function disableGutenberg(){

add_filter('use_block_editor_for_post','__return_false',10);
add_filter('use_block_editor_for_post_type','__return_false',10);
add_action('wp_enqueue_scripts',function(){
wp_dequeue_style('wp-block-library');
wp_dequeue_style('wp-block-library-theme');
wp_dequeue_style('global-styles');
wp_dequeue_style('classic-theme-styles');
wp_dequeue_style('wc-block-style');
},100);
add_action('admin_enqueue_scripts',function(){
//ui
wp_dequeue_style('wp-block-library');
wp_dequeue_style('wp-block-library-theme');
wp_dequeue_style('global-styles');
wp_dequeue_style('classic-theme-styles');
//admin
wp_dequeue_style('wp-edit-blocks');
wp_dequeue_style('wp-block-editor');
wp_dequeue_script('wp-blocks');
},100);
add_action('admin_bar_menu',function($wp_admin_bar){
$wp_admin_bar->remove_node('new-content');},999);

}









static function run(){

self::construct();
self::configs();
self::wcConfigs();
self::postType();
self::templateRedirect();
self::addThemeSupport();
//self::nav();
self::shortcodes();
//self::disableGutenberg();

}







}}

Functions::run();
