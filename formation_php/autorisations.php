<?php
$age = 32;
$role = "guest";
$password = "Sup3rS3cr3tP@ss0rd";

function verifMDP($arg){
  echo "Hello $arg <br>";
}

if ($password == "123456789"){
  echo "Good <br>";
} else {
  echo "Bad <br>";
};

if ($password == "123456789" && $age >= 33){
  echo "Good $password and $age <br>";
} elseif ($password == "123456789" && $age < 33){
  echo "Bad $password but good $age <br>";
}else {
  echo "Bad $password and bad $age <br>";
};

if ($role == "admin" || $role == "employee"){
  echo "you have super powers limited to the enterprise<br>";
} else {
  echo "No superpowers, just austin powers :(<br>";
};

verifMDP($role);

?>
