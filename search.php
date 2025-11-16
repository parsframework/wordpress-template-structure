<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;









if(!class_exists('Search')){
class Search extends \PFT\Templates\Template{






static function construct(array $args=[]){
parent::construct($args);
}








static function run(array$args=[]){

\get_header();

T\Search\Search::run();

\get_footer();

}









}}

Search::run();
