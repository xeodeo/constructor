<?php

require_once 'carro.php';
$carroEspecial = new Carro("Amarillo", "Audi", "A5", "1000 Km/h", "600 Hp", "2" );
$carroEspecial1 = new Carro("Rojo", "Marcerati", "Super Sport", "2000 Km/h", "7000 Hp", "4" );
$carroEspecial2 = new Carro("Morado", "KIA", "Renault", "3000 Km/h", "1200 Hp", "2" );
$carroEspecial3 = new Carro("Verde", "Pickup", "Gigante", "4000 Km/h", "800 Hp", "6" );

var_dump($carroEspecial);
echo "<br/>";
var_dump($carroEspecial1);
echo "<br/>";

var_dump($carroEspecial2);
echo "<br/>";

var_dump($carroEspecial3);

?>