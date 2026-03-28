require_once __DIR__ . "/Calculatrice.php";
echo "Prog Principale";
$calculatrice = new Calculatrice();
$res = $calculatrice->additionner(1, 2);
echo $res;
