# 08\_Arrays Indexados

## Esquema

```
Arrays en PHP
│
├─ Arrays Indexados
│ ├─ Acceso por índice numérico
│ ├─ Similares a JavaScript
│ └─ [0], [1], [2]...
│
└─ Arrays Asociativos
 ├─ Acceso por clave
 └─ Equivalentes a objetos en JavaScript
```

***

## Conceptos clave

* &#x20;Los arrays son una de las estructuras más importantes de PHP. 
* &#x20;Los resultados de bases de datos suelen devolverse en arrays. 
* &#x20;PHP tiene dos tipos principales: 
  * &#x20;Arrays indexados. 
  * &#x20;Arrays asociativos. 
* &#x20;Los arrays indexados funcionan prácticamente igual que en JavaScript. 

***

## Crear un array

### Forma moderna (recomendada)

```
$carrito = [];
```

### Ver contenido

```
var_dump($carrito);
```

Resultado:

```
array(0) {
}
```

***

## Crear un array con elementos

```
$carrito = [
 "Tablet",
 "Televisión",
 "Computadora"
];
```

***

## Visualizar arrays correctamente

### Truco muy utilizado

```
echo "<pre>";
var_dump($carrito);
echo "</pre>";
```

Resultado más legible:

```
array(3) {
 [0]=> "Tablet"
 [1]=> "Televisión"
 [2]=> "Computadora"
}
```

### Uso habitual

* &#x20;Depuración. 
* &#x20;Resultados de SQL. 
* &#x20;Sesiones. 
* &#x20;APIs. 

***

## Índices

Cada elemento recibe automáticamente una posición.

```
[0] Tablet
[1] Televisión
[2] Computadora
```

***

## Acceder a un elemento

### Sintaxis

```
echo $carrito[1];
```

Resultado:

```
Televisión
```

***

## Añadir elementos manualmente

### Asignando el índice

```
$carrito[3] = "Nuevo Producto";
```

Resultado:

```
[0] Tablet
[1] Televisión
[2] Computadora
[3] Nuevo Producto
```

### Desventaja

Debes conocer el último índice disponible.

***

## Añadir elementos al final

### array\_push()

```
array_push(
 $carrito,
 "Auriculares"
);
```

Resultado:

```
[0] Tablet
[1] Televisión
[2] Computadora
[3] Auriculares
```

### Uso

Ideal para:

* &#x20;Carritos de compra. 
* &#x20;Listas dinámicas. 
* &#x20;Acumular resultados. 

***

## Añadir elementos al inicio

### array\_unshift()

```
array_unshift(
 $carrito,
 "Smartwatch"
);
```

Resultado:

```
[0] Smartwatch
[1] Tablet
[2] Televisión
[3] Computadora
```

### Importante

Todos los índices se reorganizan automáticamente.

***

## Segunda forma de crear arrays

PHP también permite usar `array()`.

### Sintaxis

```
$clientes = array(
 "Cliente 1",
 "Cliente 2",
 "Cliente 3"
);
```

***

## Comparación de sintaxis

### Forma moderna

```
$clientes = [
 "Cliente 1",
 "Cliente 2"
];
```

### Forma clásica

```
$clientes = array(
 "Cliente 1",
 "Cliente 2"
);
```

Resultado:

```
Exactamente el mismo array
```

***

## Acceso idéntico

Da igual cómo se creó:

```
echo $clientes[0];
```

Resultado:

```
Cliente 1
```

***

## Ejemplo completo

```
<?php

$carrito= [
"Tablet",
"Televisión",
"Computadora"
];

array_push(
$carrito,
"Auriculares"
);

array_unshift(
$carrito,
"Smartwatch"
);

echo"<pre>";
var_dump($carrito);
echo"</pre>";

echo$carrito[2];
```

***

## Casos de uso reales

### Carrito de compra

```
$carrito = [];

array_push(
 $carrito,
 "iPhone"
);

array_push(
 $carrito,
 "AirPods"
);
```

***

### Resultados de una consulta

```
$productos = [
 "Tablet",
 "Laptop",
 "Monitor"
];
```

***

### Lista de usuarios

```
$usuarios = [
 "Juan",
 "Pedro",
 "Ana"
];
```

***

## Ideas importantes

* &#x20;Los arrays indexados funcionan igual que los arrays de JavaScript. 
* &#x20;Los índices comienzan en `0`. 
* &#x20;Usa `array_push()` para añadir al final. 
* &#x20;Usa `array_unshift()` para añadir al inicio. 
* &#x20;El bloque: 

```
echo "<pre>";
var_dump($array);
echo "</pre>";
```

es una herramienta fundamental para depurar arrays.

* &#x20;La sintaxis `[]` es la más utilizada actualmente. 
* &#x20;Los arrays son una de las estructuras más usadas en PHP y en consultas a bases de datos.
