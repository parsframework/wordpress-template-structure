<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;









if(!class_exists('Header')){
class Header extends \PFT\Templates\Template{







static function construct(array $args=[]){
parent::construct($args);
}











static function metaTag(){

$html='';

$title='<title>'.\get_bloginfo('name').'</title>';

if(\is_single()){
$title='<title>'.\get_the_title().'</title>';
}

$html.=$title;

echo $html;

}










static function run(array$args=[]){

echo '<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

'.self::metaTag();

wp_head();

echo '</head>
<body class="">';

echo '<header class="mb-5">
</header>
<main class="container">';

}








}}

Header::run();
