<?php
var_dump($_GET);
$prenom = $_POST["prenom"];
var_dump($_POST);
?>

<h1> Front </h1>

<form method="POST">
<input type="text" name="prenom" placeholder="Votre nom">
<button type="submit">Envoyé</button>
</form>
