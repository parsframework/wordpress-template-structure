<?php
namespace PFT;
use PFT\Libraries as L;
use PFT\Templates as T;








if(!class_exists('Footer')){
class Footer extends \PFT\Templates\Template{






static function construct(array$args=[]){
parent::construct($args);
}








static function run(array$args=[]){

echo '</main>

<footer class="mt-5">
</footer>';

\wp_footer();

echo '</body>
</html>';

}








}}

Footer::run();
