<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;









if(!class_exists('Singular')){
class Singular extends \PFT\Templates\Template{







static function construct(array $args=[]){
parent::construct($args);
}









static function run(array$args=[]){

\get_header();

T\Single\Singular::run();

\get_footer();

}








}}

Singular::run();
