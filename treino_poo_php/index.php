<?php

require 'Programador.php';

$novaPessoa = new Programador("Carlos", "carlos@gmail.com", "PHP", "Junior");



print_r($novaPessoa);
$novaPessoa->setNivel("Pleno");
print_r($novaPessoa->getNivel());


