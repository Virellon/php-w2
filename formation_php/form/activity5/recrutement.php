<?php

if(isset($_POST["name"]) && isset($_POST["age"])){
$name = $_POST["name"];
$age = $_POST["age"];
$role = $_POST["role"];
  if ($age < 18){
    echo "Sorry :( $name, tu dois être majeur pour pour rejoindre Tyrolium.";
  } else {
    echo "Félicitations $name !, votre profile de $role a été enregistré.";
  };
}

?>

<form action="recrutement.php" method="POST">
<input type="text" name="name" placeholder="Candidate's name">
<input type="text" name="age" placeholder="Candidate's age">
<select name="role">
<option>Developer</option>
<option>Designer</option>
<option>Manager</option>
</select>
<button  type="submit">send</button>
</form>
