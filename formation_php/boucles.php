<?php
$articles = [
  "switch",
  "ps4",
  "xbox"
];

for ($i = 0; $i < 3; $i++){
  echo $articles[$i] . "<br>";
};
echo "<br>";
foreach($articles as $article){
  echo "$article<br>";
};


$projets = ["Site Vitrine"];


$projets[] = "intranet";
$projets[] = "Application mobile";

echo "<br>";


for ($i = 0; $i < 3; $i++){
  echo "for: " .$projets[$i] . "<br>";
};

echo "<br>";
$i = 0;
while ($i < 3){
  echo "while: " . $projets[$i] . "<br>";
  $i++;
}
echo "<br>";
foreach($projets as $projet){
  echo "foreach: $projet<br>";
};

?>
