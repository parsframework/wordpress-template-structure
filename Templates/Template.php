<?php
namespace ParsFramework\Templates;
use ParsFramework\Libraries as L;
use ParsFramework\Templates as T;
require_once dirname(__FILE__,2).'/parsframework.php';









if(!class_exists('Template')){
class Template extends \ParsFramework\ParsFramework{






static function construct(array$args=[]){
parent::construct($args);
}









}}

Template::construct();
