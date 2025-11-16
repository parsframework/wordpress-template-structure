<?php
namespace PFT\WooCommerce;
use PFT\Libraries as L;
use PFT\Templates\WooCommerce as WT;









if(!class_exists('SingleProduct')){
class SingleProduct extends \PFT\Templates\Template{







static function construct(array $args=[]){
parent::construct($args);
}










static function run(array$args=[]){

\get_header('shop');

WT\SingleProduct\SingleProduct::run();

\get_footer('shop');

}








}}

SingleProduct::run();
