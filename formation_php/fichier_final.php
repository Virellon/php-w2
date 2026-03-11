<?php
$membres = ["Maxime"];

$membres[] = "Alice";
$membres[] = "Bob";
$membres[] = "Myriame";
$codeSecret = "Tyrolium26";

  function verifierAccess($prenom, $mdp){
    if($prenom == "Maxime" && $mdp == "Tyrolium26"){
      echo "Acces admin pour Maxime <br>";
    } elseif ($prenom == "Alice" || $prenom == "Bob"){
      echo "Acces utilisateurs standard pour $prenom<br>";
    } else {
      echo "Acces refuse pour $prenom<br>";
    }
  }

for ($i = 0; $i < 3; $i++){
  verifierAccess($membres[$i], $codeSecret);
  echo "-------------------------------------<br>";
};

foreach($membres as $membre){
  echo "-_-_-_-_-_-_-_-_-_-_-_-_-_-_-_-_-_-_-<br>";
  verifierAccess($membre, $codeSecret);
}




?>
