<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;









if(!class_exists('Archive')){
class Archive extends \PFT\Templates\Template{







static function construct(array$args=[]){
parent::construct($args);
}








static function run(array$args=[]){

\get_header();

T\Archive\Archive::run();

\get_footer();

}







}}

Archive::run();
