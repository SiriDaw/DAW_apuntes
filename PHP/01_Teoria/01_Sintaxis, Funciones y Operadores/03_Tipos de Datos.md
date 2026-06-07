# 03\_Tipos de Datos

## Esquema

```
Tipos de datos más comunes
│
├─ Boolean (bool)
│ ├─ true
│ └─ false
│
├─ Integer (int)
│ └─ Números enteros
│
├─ Float
│ └─ Números decimales
│
├─ String
│ └─ Cadenas de texto
│
└─ Array
 └─ Colección de valores
```

***

## Conceptos clave

* &#x20;PHP dispone de varios tipos de datos. 
* &#x20;Los más utilizados son: 
  * &#x20;Boolean (`bool`) 
  * &#x20;Integer (`int`) 
  * &#x20;Float (`float`) 
  * &#x20;String (`string`) 
  * &#x20;Array (`array`) 
* `var_dump()` permite inspeccionar el tipo y valor de una variable. 
* &#x20;Los comentarios funcionan igual que en JavaScript. 

***

## Comentarios

### Una línea

```
// Esto es un comentario
```

### Varias líneas

```
/*
Comentario
de varias líneas
*/
```

***

## Booleanos (bool)

Representan valores lógicos.

### Valores posibles

```
true
false
```

### Ejemplo

```
$logueado = true;

var_dump($logueado);
```

Resultado:

```
bool(true)
```

### Importante

❌ String:

```
$logueado = "false";
```

✅ Booleano:

```
$logueado = false;
```

Las comillas convierten el valor en texto.

***

## Enteros (int)

Números sin decimales.

### Ejemplo

```
$numero = 200;

var_dump($numero);
```

Resultado:

```
int(200)
```

***

## Flotantes (float)

Números con decimales.

### Ejemplo

```
$precio = 200.5;

var_dump($precio);
```

Resultado:

```
float(200.5)
```

### Diferencia con JavaScript

JavaScript:

```
letnumero=200;
letprecio=200.5;
```

Ambos son tipo `number`.

PHP:

```
$numero = 200; // int
$precio = 200.5; // float
```

Distingue entre enteros y decimales.

***

## Strings (string)

Cadenas de texto.

### Ejemplo

```
$nombre = "Juan";

var_dump($nombre);
```

Resultado:

```
string(4) "Juan"
```

### Comillas válidas

```
$nombre = "Juan";
$apellido = 'Pérez';
```

Ambas son correctas.

### No mezclar

❌ Incorrecto:

```
$nombre = "Juan';
```

***

## Arrays

Permiten almacenar múltiples valores.

### Ejemplo básico

```
$array = [];

var_dump($array);
```

Resultado:

```
array(0) { }
```

Se estudiarán con más detalle posteriormente.

***

## var\_dump()

Herramienta fundamental para depurar.

### Muestra

* &#x20;Tipo de dato. 
* &#x20;Tamaño (cuando aplica). 
* &#x20;Valor. 

### Ejemplo

```
$nombre = "Juan";

var_dump($nombre);
```

Salida:

```
string(4) "Juan"
```

***

## Ejemplo completo

```
<?php

$logueado=true;
$numero=200;
$precio=200.5;
$nombre="Juan";
$array= [];

var_dump($logueado);
var_dump($numero);
var_dump($precio);
var_dump($nombre);
var_dump($array);
```

***

## Ideas importantes

* `var_dump()` es la forma más útil de inspeccionar variables durante el desarrollo. 
* &#x20;Los booleanos usan `true` y `false` sin comillas. 
* &#x20;PHP diferencia entre `int` y `float`. 
* &#x20;Los strings pueden usar comillas simples o dobles. 
* &#x20;Los arrays almacenan colecciones de datos. 
* &#x20;Estos son los tipos de datos que utilizarás constantemente en PHP.

