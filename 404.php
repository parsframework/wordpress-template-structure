<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;









if(!class_exists('P404')){
class P404 extends \PFT\Templates\Template{






static function construct(array $args=[]){
parent::construct($args);
}









static function run(array$args=[]){

\get_header();

echo '<p class="">به نظر میرسه همچین صفحه ای وجود نداره</p>';

\get_footer();

}








}}

P404::run();
