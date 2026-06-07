<?php include 'includes/header.php';

// Declarar variables

$nombre = "Juan";


$nombre = "Juan 2";

echo $nombre;
var_dump($nombre);

echo "<br>";

// Declarar constantes
define('constante', "Este es el valor de la constante");
echo constante;

echo "<br>";

const constante2 = "Hola 2";
echo constante2;


// Formas de nombrar variables
$nombreCliente = "Pedro";
$nombre_cliente = "Pedro";

include 'includes/footer.php';