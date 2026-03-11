<?php
if(isset($_POST["pseudo"])){
  $newMember = $_POST["pseudo"];
  echo "New profil registered $newMember <br>";
}
?>


<form method="post" action="inscription.php">
  <input type="text" name="pseudo" placeholder="your pseudoname">
  <button type="submit">Join the team</button>
</form>
