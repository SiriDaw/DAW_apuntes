# 00\_Instalación de PHP en Windows

## 1. Descargar PHP

1. Ir a php.net.
2. Entrar en **Downloads**.
3. Descargar una versión estable recomendada por el curso (8.2 o 8.3).
4. En **Windows Downloads**, descargar la versión **Non Thread Safe (NTS)** en formato ZIP.

> Para este curso se recomienda PHP 8.2 o 8.3 para evitar posibles incompatibilidades con versiones más recientes.

***

## 2. Extraer PHP

1. Crear la carpeta:

```
C:\php
```

1. Extraer el contenido del ZIP dentro de esa carpeta.

La estructura debe quedar así:

```
C:\
 └── php
      ├── php.exe
      ├── ext
      ├── ...
```

> Evitar estructuras como `C:\php\php\`.

***

## 3. Añadir PHP al PATH

1. Buscar:

```
Editar las variables de entorno del sistema
```

1. Abrir **Variables de entorno**.
2. En las variables del sistema, seleccionar **Path**.
3. Pulsar **Editar** → **Nuevo**.
4. Añadir la ruta:

```
C:\php
```

1. Guardar los cambios.

***

## 4. Comprobar la instalación

Abrir una nueva terminal y ejecutar:

```
php -v
```

Si la instalación es correcta aparecerá algo similar a:

```
PHP 8.3.14
```

***

## Lo que debo recordar

* PHP puede instalarse simplemente descargando y descomprimiendo los archivos.
* La carpeta recomendada es `C:\php`.
* Es necesario añadir PHP al **PATH** para poder ejecutarlo desde cualquier terminal.
* El comando para verificar la instalación es:

```
php -
```
