# 02\_Variables y Constantes

## Esquema

```
Variables
│
├─ Se crean con $
├─ Pueden cambiar de valor
├─ Tienen reglas de nomenclatura
│
└─ Se muestran con:
 ├─ echo (solo valor)
 └─ var_dump() (tipo + información)

Constantes
│
├─ define()
└─ const
```

***

## Conceptos clave

* &#x20;Todas las variables en PHP comienzan con `$`. 
* &#x20;Una variable puede cambiar de valor (reasignarse). 
* `echo` muestra únicamente el valor. 
* `var_dump()` muestra tipo, tamaño y valor. 
* &#x20;Las constantes no pueden modificarse. 
* &#x20;Las constantes se acceden sin `$`. 

***

## Variables

### Sintaxis

```
$nombre = "Juan";
```

### Reglas de nombres

✅ Válidos:

```
$nombre = "Juan";
$usuarios99 = 99;
$_nombre = "Juan";
$nombre_ = "Juan";
```

❌ Inválidos:

```
$99usuarios = 99;
$mi-variable = "Juan";
```

### Reglas generales

* &#x20;No pueden comenzar por números. 
* &#x20;Pueden contener números después del primer carácter. 
* &#x20;Se permiten guiones bajos (`_`). 
* &#x20;No deben contener caracteres especiales. 

***

## Mostrar variables

### echo

Muestra únicamente el contenido.

```
$nombre = "Juan";

echo $nombre;
```

Resultado:

```
Juan
```

***

### var\_dump()

Muestra información detallada.

```
$nombre = "Juan";

var_dump($nombre);
```

Resultado aproximado:

```
string(4) "Juan"
```

Información mostrada:

* &#x20;Tipo de dato. 
* &#x20;Longitud. 
* &#x20;Valor. 

***

## Reasignación de variables

Las variables pueden cambiar su contenido.

```
$nombre = "Juan";

$nombre = "Juan 2";

echo $nombre;
```

Resultado:

```
Juan 2
```

***

## Constantes

Sirven para almacenar valores que no deben cambiar.

### Usando define()

```
define("CONSTANTE", "Hola");

echo CONSTANTE;
```

Resultado:

```
Hola
```

### Importante

Las constantes:

* &#x20;No llevan `$`. 
* &#x20;Se acceden directamente por su nombre. 

❌ Incorrecto:

```
echo $CONSTANTE;
```

✅ Correcto:

```
echo CONSTANTE;
```

***

## Otra forma: const

```
const CONSTANTE2 = "Hola 2";

echo CONSTANTE2;
```

Resultado:

```
Hola 2
```

***

## Variables de varias palabras

### camelCase

```
$nombreCliente = "Pedro";
```

### snake\_case

```
$nombre_cliente = "Pedro";
```

Ambas son válidas.

En PHP suele verse mucho:

```
$nombre_cliente
```

aunque `camelCase` también es aceptado y muy utilizado.

***

## Ejemplo completo

```
<?php

$nombre="Juan";
$edad=30;

define("PAIS", "España");

echo$nombre;
echo$edad;
echo PAIS;

var_dump($nombre);
```

***

## Ideas importantes

* `$` identifica una variable en PHP. 
* &#x20;Las variables pueden cambiar de valor. 
* `echo` imprime el valor. 
* `var_dump()` ayuda a depurar mostrando información completa. 
* &#x20;Las constantes se crean con `define()` o `const`. 
* &#x20;Las constantes se usan sin `$`. 
* &#x20;Usa nombres descriptivos para las variables. 



