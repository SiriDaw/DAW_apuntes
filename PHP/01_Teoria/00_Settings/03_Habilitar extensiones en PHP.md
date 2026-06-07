# 03\_Habilitar extensiones en PHP

## ¿Qué son las extensiones?

Las extensiones añaden funcionalidades a PHP.

Algunos ejemplos:

* Conexión a bases de datos.
* Subida de archivos.
* Creación de imágenes.
* Cifrado y seguridad.
* Consumo de APIs.

Muchas funciones de PHP no estarán disponibles hasta habilitar la extensión correspondiente.

***

## Abrir el archivo de configuración

Abrir:

```
C:\php\php.ini
```

***

## Buscar las extensiones

Dentro de `php.ini` buscar:

```
extension=
```

Las extensiones deshabilitadas aparecen comentadas con:

```
;extension=...
```

Para habilitarlas, eliminar el punto y coma (`;`).

***

## Extensiones recomendadas

### curl

```
extension=curl
```

Permite realizar peticiones HTTP y consumir APIs.

***

### fileinfo

```
extension=fileinfo
```

Obtiene información sobre archivos.

***

### gd

```
extension=gd
```

Permite trabajar con imágenes.

***

### mbstring

```
extension=mbstring
```

Mejora el manejo de texto y caracteres especiales.

***

### mysqli

```
extension=mysqli
```

Permite conectarse a bases de datos MySQL.

***

### openssl

```
extension=openssl
```

Proporciona funciones de cifrado y seguridad.

***

### pdo\_mysql

```
extension=pdo_mysql
```

Permite acceder a MySQL mediante PDO.

Muy utilizada por frameworks como Laravel.

***

### pdo\_pgsql (opcional)

```
extension=pdo_pgsql
```

Permite conectarse a bases de datos PostgreSQL.

***

## Aplicar los cambios

Después de modificar `php.ini`:

1. Detener el servidor:

```
Ctrl + C
```

1. Volver a iniciarlo:

```
php -S localhost:3000
```

***

## Lo que debo recordar

* Las extensiones amplían las capacidades de PHP.
* Se configuran en `php.ini`.
* Para habilitarlas hay que eliminar el `;` inicial.
* Tras cualquier cambio en `php.ini`, es necesario reiniciar el servidor.
* Las más importantes para este curso son:

```
curl
fileinfo
gd
mbstring
mysqli
openssl
pdo_mysql
```

[04\_Ejecutar Archivos PHP con el Servidor Integrado](https://app.affine.pro/workspace/c7f0f13f-9fb4-4d45-8585-fd04ec0b3223/GdOrQVWhpX75uxQH8-JaG)
