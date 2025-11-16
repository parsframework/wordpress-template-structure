<?php
namespace PFT\WooCommerce;
use PFT\Libraries as L;
use PFT\Templates\WooCommerce as WT;








if(!class_exists('ArchiveProduct')){
class ArchiveProduct extends \PFT\Templates\Template{







static function construct(array $args=[]){
parent::construct($args);
}










static function run(array$args=[]){

\get_header('shop');

WT\ArchiveProduct\ArchiveProduct::run();

\get_footer('shop');

}









}}

ArchiveProduct::run();
