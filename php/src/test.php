<?php
require_once __DIR__ . "/Calculatrice.php";
echo "La réponse est ";
$calculatrice = new Calculatrice();
$res = $calculatrice->additionner(123, 2);
echo $res;
