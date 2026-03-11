<?php

class Voiture{

    public $marque;
    public $couleur;
    public $estDemaree;

}

$maVroum = new Voiture();
$maVroum->marque = "Ferrari";
$maVroum->couleur = "Rouge";

echo $maVroum->marque . "<br>";
echo $maVroum->couleur . "<br>";

$maVroum->estDemaree = true;

$maClio = new Voiture();
$maClio->marque = "Renault";
$maClio->couleur = "Gris";

echo $maClio->couleur . "<br>";
$maClio->estDemaree = false;


var_dump($maClio->estDemaree);
echo "<br>";


$maVroum->couleur = "Jaune";

echo $maVroum->couleur;


?>
