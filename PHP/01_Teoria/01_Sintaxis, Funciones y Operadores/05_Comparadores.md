# 05\_Comparadores 

## Esquema

```
Comparaciones
│
├─ > Mayor que
├─ < Menor que
├─ >= Mayor o igual que
├─ <= Menor o igual que
├─ == Igualdad (solo valor)
├─ === Igualdad estricta (valor y tipo)
│
└─ <=> Operador nave espacial (spaceship)
 ├─ -1 → izquierda menor
 ├─ 0 → iguales
 └─ 1 → izquierda mayor
```

***

## Conceptos clave

* &#x20;Devuelven normalmente un valor booleano (`true` o `false`). 
* &#x20;Se utilizan para tomar decisiones en estructuras como `if`. 
* &#x20;PHP distingue entre: 
  * &#x20;Comparación de valor (`==`) 
  * &#x20;Comparación estricta (`===`) 
* &#x20;Existe un operador especial llamado **Spaceship Operator** (`<=>`). 

***

## Variables de ejemplo

```
$numero1 = 20;
$numero2 = 30;
$numero3 = 30;
$numero4 = "30";
```

***

## Mayor que (>)

Comprueba si el valor de la izquierda es mayor.

```
var_dump($numero1 > $numero2);
```

Resultado:

```
bool(false)
```

Porque:

```
20 > 30 → false
```

***

## Menor que (<)

Comprueba si el valor de la izquierda es menor.

```
var_dump($numero1 < $numero2);
```

Resultado:

```
bool(true)
```

Porque:

```
20 < 30 → true
```

***

## Mayor o igual (>=)

```
var_dump($numero1 >= $numero2);
```

Resultado:

```
bool(false)
```

***

## Menor o igual (<=)

```
var_dump($numero1 <= $numero2);
```

Resultado:

```
bool(true)
```

***

## Igualdad (==)

Compara únicamente el valor.

```
var_dump($numero2 == $numero3);
```

Resultado:

```
bool(true)
```

Porque:

```
30 == 30
```

***

### Comparación entre número y string

```
var_dump($numero2 == $numero4);
```

Resultado:

```
bool(true)
```

Porque PHP convierte automáticamente:

```
30 == "30"
```

***

## Igualdad estricta (===)

Compara:

* &#x20;Valor 
* &#x20;Tipo de dato 

```
var_dump($numero2 === $numero4);
```

Resultado:

```
bool(false)
```

Porque:

```
30 → int
"30" → string
```

Aunque tengan el mismo valor, el tipo es distinto.

***

## Comparación recomendada

Siempre que sea posible utiliza:

```
===
```

Porque evita conversiones automáticas inesperadas.

***

## Operador Nave Espacial (<=>)

### Sintaxis

```
$valor1 <=> $valor2
```

Devuelve:

| Resultado | Significado     |
| --------- | --------------- |
| -1        | Izquierda menor |
| 0         | Iguales         |
| 1         | Izquierda mayor |

***

### Ejemplo 1

```
echo $numero1 <=> $numero2;
```

```
20 <=> 30
```

Resultado:

```
-1
```

***

### Ejemplo 2

```
echo $numero2 <=> $numero3;
```

```
30 <=> 30
```

Resultado:

```
0
```

***

### Ejemplo 3

```
echo $numero2 <=> $numero1;
```

```
30 <=> 20
```

Resultado:

```
1
```

***

## Tabla resumen

| Operador | Descripción          |
| -------- | -------------------- |
| `>`      | Mayor que            |
| `<`      | Menor que            |
| `>=`     | Mayor o igual        |
| `<=`     | Menor o igual        |
| `==`     | Igual valor          |
| `===`    | Igual valor y tipo   |
| `<=>`    | Comparación completa |

***

## Ejemplo completo

```
<?php

$numero1=20;
$numero2=30;
$numero3=30;
$numero4="30";

var_dump($numero1>$numero2);
var_dump($numero1<$numero2);

var_dump($numero2==$numero3);
var_dump($numero2==$numero4);

var_dump($numero2===$numero4);

echo$numero1<=>$numero2;
echo"<br>";

echo$numero2<=>$numero3;
echo"<br>";

echo$numero2<=>$numero1;
```

***

## Ideas importantes

* `==` compara solo el valor. 
* `===` compara valor y tipo. 
* &#x20;Prefiere `===` para evitar errores difíciles de detectar. 
* &#x20;El operador `<=>` devuelve `-1`, `0` o `1`. 
* &#x20;Los operadores de comparación son prácticamente iguales a los de JavaScript. 
* &#x20;Son la base para trabajar con condiciones (`if`, `else`, `switch`, bucles, etc.).
