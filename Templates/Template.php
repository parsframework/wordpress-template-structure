<?php
namespace PFT\Templates;
use PFT\Libraries as L;
use PFT\Templates as T;
require_once dirname(__FILE__,2).'/pft.php';









if(!class_exists('Template')){
class Template extends \PFT\PFT{






static function construct(array$args=[]){
parent::construct($args);
}









}}

Template::construct();
