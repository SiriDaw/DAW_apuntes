<?php include 'includes/header.php';

$nombreCliente = "Juan Pablo";

// Conocer extension de un string
echo strlen($nombreCliente); 

echo "<br/>";

var_dump($nombreCliente);

echo "<br/>";

// Eliminar espacios en blanco
$texto = trim($nombreCliente);
echo strlen($texto);

echo "<br/>";

//Convertirlo a mayusculas
echo strtoupper($nombreCliente);

echo "<br/>";

// Convertirlo en minusculas
echo strtolower($nombreCliente);

echo "<br/>";

$mail1 = "correo@correo.com";
$mail2 = "Correo@correo.com";

var_dump(strtolower($mail1) === strtolower($mail2));

echo "<br/>";

echo str_replace('Juan', 'J', $nombreCliente);

echo "<br/>";

// Revisar si un string existe o no Similar a indexOf() JS
echo strpos($nombreCliente, 'Pedro'); 

$tipoCliente = "Premium";

echo "<br>";

// Concatenar con .
echo "El Cliente " . $nombreCliente . " es " . $tipoCliente;

echo "<br/>";

// Concatenar inyectando variables {nombre_variable}
echo "El Cliente {$nombreCliente} es ${tipoCliente} ";

include 'includes/footer.php';