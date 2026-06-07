# 04\_Números y Operadores

## Esquema

```
Operadores Aritméticos
│
├─ + Suma
├─ - Resta
├─ * Multiplicación
├─ / División
└─ ** Potencia
```

***

## Conceptos clave

* &#x20;PHP permite realizar operaciones matemáticas básicas. 
* &#x20;Los operadores son prácticamente iguales a JavaScript. 
* &#x20;Se utilizan para cálculos comunes: 
  * &#x20;Carritos de compra. 
  * &#x20;Impuestos. 
  * &#x20;Facturación. 
  * &#x20;Presupuestos. 
  * &#x20;Estadísticas. 
* `echo` se utiliza para mostrar el resultado. 

***

## Variables para operar

```
$numero1 = 20;
$numero2 = 10;
```

***

## Suma

### Sintaxis

```
echo $numero1 + $numero2;
```

Resultado:

```
30
```

***

## Resta

### Sintaxis

```
echo $numero1 - $numero2;
```

Resultado:

```
10
```

***

## Multiplicación

### Sintaxis

```
echo $numero1 * $numero2;
```

Resultado:

```
200
```

***

## División

### Sintaxis

```
echo $numero1 / $numero2;
```

Resultado:

```
2
```

***

## Potencia

Eleva un número a una potencia.

### Sintaxis

```
echo 2 ** 3;
```

Resultado:

```
8
```

Equivale a:

```
2 × 2 × 2 = 8
```

***

## Ejemplo completo

```
<?php

$numero1=20;
$numero2=10;

echo$numero1+$numero2;
echo"<br>";

echo$numero1-$numero2;
echo"<br>";

echo$numero1*$numero2;
echo"<br>";

echo$numero1/$numero2;
echo"<br>";

echo2**3;
```

Resultado:

```
30
10
200
2
8
```

***

## Diferencia entre `echo` y `var_dump()`

### echo

Muestra únicamente el resultado.

```
echo 20 + 10;
```

Salida:

```
30
```

### var\_dump()

Muestra información del tipo de dato además del valor.

```
var_dump(20 + 10);
```

Salida:

```
int(30)
```

***

## Casos de uso habituales

### Calcular impuestos

```
$precio = 100;
$iva = 21;

echo $precio + ($precio * $iva / 100);
```

***

### Calcular total de un carrito

```
$total = 50 + 120 + 35;

echo $total;
```

***

### Calcular descuento

```
$precio = 100;
$descuento = 20;

echo $precio - $descuento;
```

***

## Ideas importantes

* &#x20;Los operadores matemáticos son iguales a los de JavaScript. 
* `+`, `-`, `*` y `/` son los operadores más utilizados. 
* `**` sirve para calcular potencias. 
* &#x20;Usa `echo` para mostrar resultados al usuario. 
* &#x20;Usa `var_dump()` cuando necesites inspeccionar tipos de datos durante el desarrollo. 



