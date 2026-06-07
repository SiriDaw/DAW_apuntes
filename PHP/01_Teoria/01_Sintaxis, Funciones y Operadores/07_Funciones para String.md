# 07\_Funciones para String

## Esquema

```
Strings
│
├─ Longitud
│ └─ strlen()
│
├─ Limpiar texto
│ └─ trim()
│
├─ Mayúsculas y minúsculas
│ ├─ strtoupper()
│ └─ strtolower()
│
├─ Reemplazar texto
│ └─ str_replace()
│
├─ Buscar texto
│ └─ strpos()
│
└─ Concatenar
 ├─ Operador .
 └─ Interpolación de variables
```

***

## Conceptos clave

* &#x20;PHP dispone de muchas funciones para trabajar con strings. 
* &#x20;Las más utilizadas son: 
  * `strlen()`
  * `trim()`
  * `strtoupper()`
  * `strtolower()`
  * `str_replace()`
  * `strpos()`
* &#x20;Son especialmente útiles para: 
  * &#x20;Validar formularios. 
  * &#x20;Limpiar datos. 
  * &#x20;Procesar emails. 
  * &#x20;Construir textos dinámicos. 

***

## Variable de ejemplo

```
$nombreCliente = "Juan Pablo";
```

***

## Obtener longitud: strlen()

Devuelve la cantidad de caracteres.

```
echo strlen($nombreCliente);
```

Resultado:

```
10
```

Cuenta también:

* &#x20;Espacios. 
* &#x20;Símbolos. 
* &#x20;Números. 

### Uso habitual

Validar formularios:

```
if(strlen($nombre) < 3){
 echo "Nombre demasiado corto";
}
```

***

## Eliminar espacios: trim()

Elimina espacios al inicio y al final.

### Problema

```
$texto = " Juan Pablo ";
```

Puede generar datos incorrectos en la base de datos.

### Solución

```
$texto = trim($texto);
```

Resultado:

```
Juan Pablo
```

### Buena práctica

Antes de guardar cualquier dato recibido de un formulario:

```
$correo = trim($_POST['email']);
```

***

## Convertir a mayúsculas: strtoupper()

```
echo strtoupper($nombreCliente);
```

Resultado:

```
JUAN PABLO
```

***

## Convertir a minúsculas: strtolower()

```
echo strtolower($nombreCliente);
```

Resultado:

```
juan pablo
```

***

## Caso real: comparación de emails

### Problema

```
$correo1 = "correo@correo.com";
$correo2 = "Correo@correo.com";
```

```
var_dump($correo1 == $correo2);
```

Resultado:

```
false
```

***

### Solución

Normalizar ambos correos:

```
var_dump(
 strtolower($correo1) ==
 strtolower($correo2)
);
```

Resultado:

```
true
```

### Buena práctica

Al guardar usuarios:

```
$email = strtolower(trim($email));
```

***

## Reemplazar texto: str\_replace()

Permite sustituir una cadena por otra.

### Sintaxis

```
str_replace(
 texto_a_buscar,
 reemplazo,
 texto_original
);
```

### Ejemplo

```
echo str_replace(
 "Juan",
 "Pedro",
 $nombreCliente
);
```

Resultado:

```
Pedro Pablo
```

***

## Buscar texto: strpos()

Busca una cadena dentro de otra.

### Sintaxis

```
strpos($texto, $busqueda);
```

### Ejemplo

```
echo strpos(
 $nombreCliente,
 "Juan"
);
```

Resultado:

```
0
```

### Importante

`0` significa:

```
Encontrado en la primera posición
```

***

### Si no existe

```
echo strpos(
 $nombreCliente,
 "Pedro"
);
```

Resultado:

```
false
```

***

## Concatenación con punto (.)

En PHP se unen cadenas usando `.`

### Ejemplo

```
$tipoCliente = "Premium";

echo "El cliente "
 . $nombreCliente
 . " es "
 . $tipoCliente;
```

Resultado:

```
El cliente Juan Pablo es Premium
```

***

## Interpolación de variables

Alternativa más legible.

### Sintaxis

```
echo "El cliente {$nombreCliente} es {$tipoCliente}";
```

Resultado:

```
El cliente Juan Pablo es Premium
```

### Importante

Funciona únicamente con:

```
"comillas dobles"
```

No funciona con:

```
'comillas simples'
```

***

## Comparación de métodos de concatenación

### Tradicional

```
echo "Hola " . $nombre;
```

### Interpolación

```
echo "Hola {$nombre}";
```

Ambas son válidas.

La interpolación suele ser más cómoda cuando el texto es largo.

***

## Ejemplo completo

```
<?php

$nombreCliente=" Juan Pablo ";
$tipoCliente="Premium";

$nombreCliente=trim($nombreCliente);

echostrlen($nombreCliente);
echo"<br>";

echostrtoupper($nombreCliente);
echo"<br>";

echostrtolower($nombreCliente);
echo"<br>";

echostr_replace(
"Juan",
"Pedro",
$nombreCliente
);
echo"<br>";

echostrpos(
$nombreCliente,
"Pablo"
);
echo"<br>";

echo"El cliente {$nombreCliente} es {$tipoCliente}";
```

***

## Ideas importantes

* `strlen()` obtiene la longitud de un string. 
* `trim()` elimina espacios innecesarios. 
* `strtolower()` es muy útil para normalizar emails. 
* `strtoupper()` convierte texto a mayúsculas. 
* `str_replace()` reemplaza texto. 
* `strpos()` busca texto dentro de otro texto. 
* &#x20;En PHP se concatena con `.`. 
* &#x20;La interpolación (`{$variable}`) suele ser más legible que concatenar múltiples cadenas. 
* &#x20;Antes de guardar datos de formularios: **trim + strtolower** suele ser una buena práctica.
