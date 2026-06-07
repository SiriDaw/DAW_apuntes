# 09\_Arrays asociativos

## Esquema

```
Arrays Asociativos
│
├─ Acceso por clave (propiedad)
├─ Equivalentes a objetos en JavaScript
│
├─ Datos simples
│ ├─ Strings
│ ├─ Números
│ └─ Booleanos
│
├─ Datos complejos
│ ├─ Arrays
│ └─ Arrays anidados
│
└─ Operaciones
 ├─ Leer propiedades
 ├─ Modificar propiedades
 └─ Añadir propiedades nuevas
```

***

## Conceptos clave

* &#x20;Son el equivalente a los **objetos de JavaScript**. 
* &#x20;No se accede mediante índices (`0`, `1`, `2`). 
* &#x20;Se accede mediante **claves** o **propiedades**. 
* &#x20;Son una de las estructuras más utilizadas en PHP. 
* &#x20;Los resultados de consultas SQL suelen devolverse como arrays asociativos. 

***

## Crear un array asociativo

```
$cliente = [
 'nombre' => 'Juan',
 'saldo' => 200,
 'informacion' => [
 'tipo' => 'Premium'
 ]
];
```

***

## Estructura visual

```
cliente
│
├─ nombre → Juan
├─ saldo → 200
│
└─ informacion
 │
 └─ tipo → Premium
```

***

## Mostrar todo el array

```
echo "<pre>";
var_dump($cliente);
echo "</pre>";
```

Resultado simplificado:

```
array(
 "nombre" => "Juan",
 "saldo" => 200,
 "informacion" => array(
 "tipo" => "Premium"
 )
)
```

***

## Acceder a una propiedad

### Nombre

```
echo $cliente['nombre'];
```

Resultado:

```
Juan
```

***

### Saldo

```
echo $cliente['saldo'];
```

Resultado:

```
200
```

***

## Acceder a arrays anidados

### Estructura

```
'informacion' => [
 'tipo' => 'Premium'
]
```

Para acceder:

```
echo $cliente['informacion']['tipo'];
```

Resultado:

```
Premium
```

***

## ¿Por qué dos pares de corchetes?

Primer acceso:

```
$cliente['informacion']
```

Devuelve:

```
[
 'tipo' => 'Premium'
]
```

Como el resultado es otro array:

```
['tipo' => 'Premium']
```

necesitamos seguir accediendo:

```
$cliente['informacion']['tipo']
```

***

## Añadir una propiedad nueva

Si la propiedad no existe:

```
$cliente['codigo'] = 843298;
```

PHP la añade automáticamente.

Resultado:

```
[
 'nombre' => 'Juan',
 'saldo' => 200,
 'informacion' => [...],
 'codigo' => 843298
]
```

***

## Modificar una propiedad existente

Si ya existe:

```
$cliente['nombre'] = 'Pedro';
```

Resultado:

```
'nombre' => 'Pedro'
```

PHP reemplaza el valor anterior.

***

## Comparación con JavaScript

### JavaScript

```
cliente.nombre
cliente.saldo
cliente.informacion.tipo
```

### PHP

```
$cliente['nombre']
$cliente['saldo']
$cliente['informacion']['tipo']
```

***

## Diferencia principal

| JavaScript          | PHP                        |
| ------------------- | -------------------------- |
| `cliente.nombre`    | `$cliente['nombre']`       |
| `cliente.saldo`     | `$cliente['saldo']`        |
| `cliente.info.tipo` | `$cliente['info']['tipo']` |

***

## Ejemplo completo

```
<?php

$cliente= [
'nombre' => 'Juan',
'saldo' => 200,
'informacion' => [
'tipo' => 'Premium',
'disponible' => 100
 ]
];

echo$cliente['nombre'];
echo"<br>";

echo$cliente['saldo'];
echo"<br>";

echo$cliente['informacion']['tipo'];
echo"<br>";

echo$cliente['informacion']['disponible'];
```

Resultado:

```
Juan
200
Premium
100
```

***

## Casos de uso reales

### Resultado de una consulta SQL

```
$usuario = [
 'id' => 1,
 'nombre' => 'Juan',
 'email' => 'juan@email.com'
];
```

Acceso:

```
echo $usuario['email'];
```

***

### Datos de una sesión

```
$_SESSION = [
 'id' => 1,
 'nombre' => 'Juan'
];
```

Acceso:

```
echo $_SESSION['nombre'];
```

***

### Configuración de una aplicación

```
$config = [
 'host' => 'localhost',
 'database' => 'tienda',
 'user' => 'root'
];
```

***

## Ideas importantes

* &#x20;Los arrays asociativos son equivalentes a los objetos de JavaScript. 
* &#x20;Se accede mediante claves, no mediante índices numéricos. 
* &#x20;Pueden contener cualquier tipo de dato. 
* &#x20;Pueden contener otros arrays (arrays anidados). 
* &#x20;Si una clave no existe, puedes crearla asignándole un valor. 
* &#x20;Si una clave ya existe, PHP sobrescribe su contenido. 
* &#x20;Son fundamentales porque la mayoría de consultas a bases de datos devuelven estructuras de este tipo. 
* &#x20;Memoriza esta sintaxis: 

```
$cliente['nombre']
$cliente['informacion']['tipo']
```

porque aparecerá constantemente en proyectos PHP reales.



