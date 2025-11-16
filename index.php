<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;









if(!class_exists('Index')){
class Index extends \PFT\Templates\Template{






static function construct(array$args=[]){
parent::construct($args);
}









static function run(array$args=[]){

\get_header();

T\Index\Index::run();

\get_footer();

}








}}

Index::run();
