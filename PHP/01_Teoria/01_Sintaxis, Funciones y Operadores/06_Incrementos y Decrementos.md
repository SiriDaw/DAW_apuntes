# 06\_Incrementos y Decrementos

## Esquema

```
Modificación de Variables
│
├─ Incremento
│ ├─ ++$variable
│ └─ $variable++
│
├─ Decremento
│ ├─ --$variable
│ └─ $variable--
│
└─ Asignación Compuesta
 ├─ +=
 └─ -=
```

***

## Conceptos clave

* `++` aumenta una variable en 1. 
* `--` disminuye una variable en 1. 
* &#x20;La posición del operador importa. 
* `+=` y `-=` permiten modificar una variable en cantidades específicas. 
* &#x20;Son muy utilizados en bucles, contadores y videojuegos. 

***

## Incremento (++)

### Incremento posterior

```
$numero = 30;

echo $numero++;
```

Resultado:

```
30
```

### ¿Qué ocurre?

1. &#x20;Se imprime el valor actual. 
2. &#x20;Después se incrementa. 

Estado final:

```
$numero = 31;
```

***

### Comprobación

```
$numero = 30;

echo $numero++;
echo "<br>";
echo $numero;
```

Resultado:

```
30
31
```

***

## Incremento previo

### Sintaxis

```
$numero = 30;

echo ++$numero;
```

Resultado:

```
31
```

### ¿Qué ocurre?

1. &#x20;Se incrementa primero. 
2. &#x20;Después se imprime. 

***

## Diferencia importante

### Posterior

```
$numero++;
```

```
Usa el valor → Incrementa después
```

***

### Previo

```
++$numero;
```

```
Incrementa → Usa el nuevo valor
```

***

## Decremento (--)

Reduce una variable en 1.

### Decremento posterior

```
$numero = 30;

echo $numero--;
```

Resultado:

```
30
```

Estado final:

```
$numero = 29;
```

***

### Decremento previo

```
$numero = 30;

echo --$numero;
```

Resultado:

```
29
```

***

## Incrementar en una cantidad específica

### Operador +=

Permite aumentar más de una unidad.

```
$numero = 31;

$numero += 5;

echo $numero;
```

Resultado:

```
36
```

Equivale a:

```
$numero = $numero + 5;
```

***

## Disminuir en una cantidad específica

### Operador -=

```
$numero = 31;

$numero -= 5;

echo $numero;
```

Resultado:

```
26
```

Equivale a:

```
$numero = $numero - 5;
```

***

## Tabla resumen

| Operador  | Acción             |
| --------- | ------------------ |
| `++$x`    | Incrementa antes   |
| `$x++`    | Incrementa después |
| `--$x`    | Decrementa antes   |
| `$x--`    | Decrementa después |
| `$x += 5` | Suma 5             |
| `$x -= 5` | Resta 5            |

***

## Ejemplo completo

```
<?php

$numero1=30;

echo++$numero1;
echo"<br>";

$numero2=30;

echo--$numero2;
echo"<br>";

$numero3=30;

$numero3+=5;

echo$numero3;
echo"<br>";

$numero4=30;

$numero4-=5;

echo$numero4;
```

Resultado:

```
31
29
35
25
```

***

## Casos de uso

### Contador de visitas

```
$visitas++;
```

***

### Avance de nivel en un juego

```
$experiencia += 100;
```

***

### Reducir vidas

```
$vidas--;
```

***

### Descontar stock

```
$stock -= 3;
```

***

## Ideas importantes

* `++` y `--` modifican el valor en una unidad. 
* &#x20;La posición del operador cambia el resultado. 
* `++$x` incrementa antes de usar el valor. 
* `$x++` utiliza el valor actual y luego incrementa. 
* `+=` y `-=` son más útiles cuando el cambio no es de una sola unidad. 
* &#x20;Estos operadores aparecen constantemente en bucles (`for`, `while`) y contadores. 



