# 01\_Hola Mundo en PHP

## Esquema

```
Archivo .php
 ↓
Bloque PHP (<?php ... ?>)
 ↓
Código PHP
 ↓
Función de salida (echo, print, var_dump...)
 ↓
HTML generado
 ↓
Navegador
```

***

# Conceptos clave

* &#x20;Todo código PHP debe estar dentro de un bloque `<?php ?>`. 
* &#x20;PHP puede mezclarse con HTML en el mismo archivo. 
* &#x20;El punto y coma (`;`) es obligatorio al final de cada instrucción. 
* `echo` es la forma más utilizada para mostrar información. 
* `var_dump()` es la herramienta principal para depuración. 
* &#x20;Los archivos PHP se ejecutan accediendo directamente a ellos desde la URL. 

***

# Bloque de PHP

Todo código PHP comienza con:

```
<?php
```

Y opcionalmente puede cerrarse con:

```
?>
```

## Cuándo cerrar PHP

Si después vas a escribir HTML:

```
<?php
echo"Hola Mundo";
?>

<h1>Contenido HTML</h1>
```

Si el archivo contiene únicamente PHP, normalmente no se cierra.

***

# PHP y HTML

PHP puede generar HTML de dos formas.

## Separando PHP y HTML

```
<?php
?>

<h1>Hola Mundo</h1>
```

***

## Generando HTML desde PHP

```
<?php

echo"<h1>Hola Mundo</h1>";

?>
```

Resultado:

```
<h1>Hola Mundo</h1>
```

***

# Mostrar información

## echo (recomendado)

Es la forma más utilizada.

```
<?php

echo"Hola Mundo";

?>
```

También puede escribirse:

```
<?php

echo("Hola Mundo");

?>
```

### Características

* &#x20;Más común en PHP moderno. 
* &#x20;Puede utilizarse con o sin paréntesis. 
* &#x20;Se utiliza para mostrar texto, variables y resultados. 

***

## print

Alternativa a `echo`.

```
<?php

print"Hola Mundo";

?>
```

o

```
<?php

print("Hola Mundo");

?>
```

### Idea importante

* &#x20;Hace prácticamente lo mismo que `echo`. 
* &#x20;Puede aparecer en algunos proyectos o frameworks antiguos. 

***

## print\_r()

Muestra información legible de variables y estructuras de datos.

```
<?php

print_r("Hola Mundo");

?>
```

### Uso habitual

* &#x20;Arrays. 
* &#x20;Objetos. 
* &#x20;Depuración básica. 

***

## var\_dump()

Herramienta de depuración más útil.

```
<?php

var_dump("Hola Mundo");

?>
```

Resultado:

```
string(10) "Hola Mundo"
```

***

### Ejemplo con números

```
<?php

var_dump(20);

?>
```

Resultado:

```
int(20)
```

### Ventajas

Muestra:

* &#x20;Tipo de dato. 
* &#x20;Valor. 
* &#x20;Estructura interna. 

Será muy útil para:

* &#x20;Variables. 
* &#x20;Arrays. 
* &#x20;Objetos. 
* &#x20;Resultados de consultas. 

***

# Punto y coma

En PHP todas las instrucciones terminan con:

```
;
```

Ejemplo:

```
<?php

echo"Hola Mundo";

?>
```

Omitirlo suele provocar errores de sintaxis.

***

# Inclusión de archivos

PHP permite dividir el código en varios archivos.

## include

Permite cargar un archivo dentro de otro.

```
<?php

include'header.php';

?>
```

### Ventajas

* &#x20;Reutilizar código. 
* &#x20;Separar estilos. 
* &#x20;Separar funciones. 
* &#x20;Evitar archivos excesivamente grandes. 

Más adelante se verá también:

```
require
```

***

# Ejecución de archivos

Durante el curso se accederá directamente a cada archivo.

Ejemplo:

```
http://localhost:3000/01-hola-mundo.php
```

o

```
http://localhost:3000/02-variables.php
```

Es obligatorio indicar:

* &#x20;Nombre del archivo. 
* &#x20;Extensión `.php`. 
