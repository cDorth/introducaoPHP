<?php

declare(strict_types=1);

$array = ['pão','queijo','salada','frango'];

$array2 = array(

"teste2" => "bar",
"teste" => "teste",

);
//mesma coisa 
$array2 = [

"teste2" => "bares",
"teste" => "teste",

];


array_push($array, ...['sei','la']); // ... "espalhador de array"

var_dump($array2);

$sucos["maca"]["verde"] = "bom"; // maca => array{   ["verde"]=> string(3) "bom"  }
var_dump($sucos);




$array = null;
echo get_debug_type($array);

?>