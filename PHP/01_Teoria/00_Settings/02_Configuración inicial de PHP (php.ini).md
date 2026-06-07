# 02\_Configuración inicial de PHP (php.ini)

## Crear un proyecto de prueba

1. Crear una carpeta para el proyecto.
2. Abrirla con VS Code.
3. Crear un archivo:

```
index.php

```

***

## Primer archivo PH

Ejemplo para mostrar información sobre la instalación de PHP:

```
<?php

phpinfo();

```

> En PHP el punto y coma (`;`) es obligatorio al final de cada instrucción.

***

## Iniciar el servidor local

Abrir una terminal y ejecutar:

```
php -S localhost:3000
```

Abrir en el navegador:

```
http://localhost:3000
```

Esto mostrará la página de información de PHP.

***

## Archivo php.ini

El archivo `php.ini` contiene la configuración de PHP:

* Extensiones habilitadas.
* Gestión de errores.
* Subida de archivos.
* Configuración de librerías.

Para comprobar si está cargado:

1. Ejecutar `phpinfo()`.
2. Buscar:

```
Loaded Configuration File
```

***

## Crear php.ini

Dentro de la carpeta de instalación de PHP existen dos archivos:

```
php.ini-development
php.ini-production
```

### Desarrollo

```
php.ini-development
```

Muestra los errores y facilita la depuración.

### Producción

```
php.ini-production
```

Oculta los errores al usuario.

***

## Configuración recomendada para el curso

1. Copiar:

```
php.ini-development
```

1. Renombrar la copia a:

```
php.ini
```

***

## Aplicar los cambios

Después de crear o modificar `php.ini`:

1. Detener el servidor:

```
Ctrl + C
```

1. Iniciarlo de nuevo:

```
php -S localhost:3000
```

1. Recargar el navegador.

***

## Lo que debo recordar

* `phpinfo()` muestra la configuración actual de PHP.
* `php.ini` controla el comportamiento de PHP.
* Para desarrollo se utiliza `php.ini-development`.
* Tras modificar `php.ini` es necesario reiniciar el servidor PHP.
* El servidor local se inicia con:

```
php -S localhost:3000
```

