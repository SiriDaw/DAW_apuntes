# 04\_Ejecutar Archivos PHP con el Servidor Integrado

## Esquema

```
Proyecto PHP
 ↓
Abrir en VS Code
 ↓
Abrir Terminal
 ↓
Iniciar servidor PHP
 ↓
http://localhost:3000
 ↓
Especificar archivo PHP
 ↓
Ejecutar en el navegador
```

***

# Conceptos clave

* &#x20;PHP incluye un servidor de desarrollo integrado. 
* &#x20;Los archivos PHP deben ejecutarse mediante un servidor, no abriéndose directamente como archivos locales. 
* &#x20;Cada archivo se accede mediante su ruta en la URL. 
* &#x20;Los cambios en el código requieren recargar el navegador. 

***

# Preparación del proyecto

## 1. Descomprimir el proyecto

* &#x20;Descargar el archivo `.zip`. 
* &#x20;Extraer su contenido. 
* &#x20;Abrir la carpeta del proyecto en VS Code. 

***

## 2. Abrir la terminal

Desde VS Code:

```
Terminal → Nueva Terminal
```

***

# Iniciar el servidor PHP

Ejecutar:

```
php -S localhost:3000
```

## ¿Qué hace este comando?

* `php` → ejecuta PHP. 
* `-S` → inicia el servidor integrado. 
* `localhost` → servidor local. 
* `3000` → puerto donde se ejecutará. 

Resultado esperado:

```
PHP Development Server started at http://localhost:3000
```

***

# Acceder a los archivos PHP

## Error común

Si visitas:

```
http://localhost:3000
```

puede aparecer:

```
Not Found
```

Esto ocurre porque PHP necesita que se indique qué archivo ejecutar.

***

## Abrir un archivo específico

Ejemplo:

```
http://localhost:3000/01-hola-mundo.php
```

o si está dentro de una carpeta:

```
http://localhost:3000/01/01-hola-mundo.php
```

La URL debe coincidir con la estructura de carpetas del proyecto.

***

# Ejemplo básico

Archivo:

```
<h1>Hola Mundo</h1>
```

Al visitar la URL correspondiente:

```
http://localhost:3000/01/01-hola-mundo.php
```

Resultado:

```
Hola Mundo
```

***

# Flujo de trabajo durante el curso

```
Modificar archivo PHP
 ↓
Guardar cambios
 ↓
Recargar navegador
 ↓
Ver resultado actualizado
```

***

# Ideas importantes

* &#x20;PHP no se ejecuta abriendo el archivo directamente con doble clic. 
* &#x20;Siempre debe ejecutarse mediante un servidor. 
* &#x20;El servidor integrado de PHP es suficiente para aprender y desarrollar localmente. 
* &#x20;Cada archivo debe indicarse explícitamente en la URL. 
* &#x20;Después de modificar el código, es necesario recargar la página para ver los cambios. 
* &#x20;Durante el curso se irá cambiando el nombre del archivo en la URL para probar cada ejercicio. 



***

# Ejecutar código PHP desde la terminal

Permite ejecutar scripts PHP directamente sin navegador.

```
php archivo.php
```

### Uso recomendado

* &#x20;Practicar sintaxis. 
* &#x20;Variables y funciones. 
* &#x20;Ejercicios sencillos. 

