# 01\_Instalación de Composer

## ¿Qué es Composer?

Composer es el gestor de dependencias de PHP.

Equivale a:

```
PHP → Composer
JavaScript → npm
Python → pip
```

Permite instalar y gestionar librerías externas en un proyecto.

Ejemplos:

* ORM.
* Frameworks (Laravel).
* Autenticación.
* Subida de archivos.
* APIs.
* JWT.

***

## Descargar Composer

1. Ir a:

```
https://getcomposer.org
```

1. Entrar en **Download**.
2. Descargar el instalador para Windows:

```
Composer-Setup.exe
```

***

## Instalación

1. Ejecutar el instalador.
2. Seleccionar:

```
Install for all users
```

1. Indicar la ubicación de PHP:

```
C:\php\php.exe
```

1. Continuar con la instalación.
2. Finalizar el asistente.

***

## Verificar la instalación

Abrir una nueva terminal y ejecutar:

```
composer
```

Si Composer está instalado correctamente aparecerá información sobre el programa y los comandos disponibles.

***

## Archivo composer.json

Composer utiliza un archivo llamado:

```
composer.json
```

Este archivo contiene:

* Dependencias del proyecto.
* Versiones requeridas.
* Configuración del proyecto.

***

## Lo que debo recordar

* Composer es el gestor de dependencias de PHP.
* Es una herramienta imprescindible para trabajar con Laravel.
* Permite instalar librerías externas de forma sencilla.
* La configuración del proyecto se guarda en:

```
composer.json
```

* Para comprobar que está instalado:

```
composer
```
