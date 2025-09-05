<?php 
// includes / basepath.php -> คำนวนBase เช่น "/cafeev2/"
$doc = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), "/") . "/";
$root = rtrim(str_replace('\\', '/', realpath(__DIR__)), "/") . "/";
$base = str_replace($doc, '', $root);