<?php
namespace ParsFramework;
use ParsFramework\Libraries as L;
use ParsFramework\Templates as T;










if(!class_exists('ParsFramework')){
class ParsFramework{

protected static $post=[];
protected static $get=[];
static $info=[];








static function construct(array $args=[]){

if(session_status()===PHP_SESSION_NONE){session_start();}

spl_autoload_register(static function($nameSpace){
/* 3---echo strlen('PFT'); */
if(strncmp($nameSpace,'PFT\\',3)!==0) return;
$classPath=__DIR__.strtr(substr($nameSpace,3),'\\','/').'.php';
if(is_file($classPath)) require_once $classPath;
});

foreach($_POST as $key=>$value){
self::$post[L\Validation\Validation::str($key)]=L\Validation\Validation::smart($value);
}

foreach($_GET as $key=>$value){
self::$get[L\Validation\Validation::str($key)]=L\Validation\Validation::smart($value);
}

if(function_exists('\get_the_ID') && !empty(\get_the_ID())){
self::$info=L\Wp\Main::getPostInfo(\get_the_ID());
}

}








}}

ParsFramework::construct();
