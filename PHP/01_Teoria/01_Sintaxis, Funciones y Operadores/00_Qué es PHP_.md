# 00\_Qué es PHP?

# Esquema

Usuario

&#x20;  ↓

Sitio web

&#x20;  ↓

Archivos PHP

&#x20;  ↓

Base de datos (MySQL)

&#x20;  ↓

PHP procesa la información

&#x20;  ↓

HTML generado

&#x20;  ↓

Respuesta al navegador

***

# Conceptos clave

* &#x20;PHP es un lenguaje de programación orientado al desarrollo web. 
* &#x20;Permite crear sitios web dinámicos. 
* &#x20;Ejecuta scripts en el servidor. 
* &#x20;Puede consultar bases de datos y mostrar resultados en una página web. 
* &#x20;Es gratuito, open source y multiplataforma. 
* &#x20;Se integra fácilmente con MySQL y otras bases de datos. 
* &#x20;Gran parte de la web utiliza PHP, especialmente gracias a WordPress. 

***

# ¿Qué es PHP?

PHP es un lenguaje de programación del lado del servidor diseñado para desarrollar aplicaciones web dinámicas.

### Evolución del nombre

* &#x20;Originalmente: **Personal Home Page**. 
* &#x20;Actualmente: **PHP Hypertext Preprocessor** (acrónimo recursivo). 

***

# Características principales

## Lenguaje interpretado

PHP no requiere compilación previa.

Cuando un usuario visita una página:

1. &#x20;El servidor ejecuta el script PHP. 
2. &#x20;PHP procesa la lógica. 
3. &#x20;Genera HTML. 
4. &#x20;Envía el resultado al navegador. 

### Diferencia con lenguajes compilados

| Interpretado            | Compilado             |
| ----------------------- | --------------------- |
| PHP, JavaScript         | C, C++, Java          |
| Se ejecuta directamente | Debe compilarse antes |

***

## Similitud con otros lenguajes

Su sintaxis tiene influencias de:

* &#x20;JavaScript 
* &#x20;C 
* &#x20;C++ 

Esto facilita el aprendizaje si ya conoces alguno de ellos.

***

# ¿Por qué es importante PHP?

* &#x20;Aproximadamente el 80% de los sitios web utilizan PHP de alguna forma. 
* &#x20;Gran parte de esta popularidad proviene de WordPress. 
* &#x20;WordPress está construido sobre PHP. 

***

# ¿Qué puede hacer PHP que HTML no puede?

HTML únicamente muestra contenido.

PHP puede:

* &#x20;Consultar bases de datos. 
* &#x20;Procesar formularios. 
* &#x20;Gestionar usuarios. 
* &#x20;Realizar autenticación. 
* &#x20;Generar contenido dinámico. 

### Ejemplo

HTML:

```
<h1>Bienvenido</h1>
```

PHP:

```
<?php
echo"Bienvenido ".$usuario;
?>
```

El contenido cambia según la información disponible.

***

# Ventajas de PHP

## Gratuito y Open Source

* &#x20;No requiere licencias. 
* &#x20;Gran comunidad de desarrolladores. 

## Multiplataforma

Funciona en:

* &#x20;Windows 
* &#x20;Linux 
* &#x20;macOS 

## Diseñado para la web

Incluye herramientas para:

* &#x20;Autenticación de usuarios. 
* &#x20;Gestión de contraseñas. 
* &#x20;Subida de archivos. 
* &#x20;Procesamiento de formularios. 
* &#x20;Conexión a bases de datos. 

## Flexibilidad

Permite programar:

* &#x20;Con funciones. 
* &#x20;Orientado a objetos. 

## Amplio soporte en hosting

La mayoría de los proveedores de hosting incluyen soporte para PHP, incluso en planes económicos.

## Compatibilidad con bases de datos

Puede conectarse a múltiples motores mediante extensiones como PDO:

* &#x20;MySQL 
* &#x20;SQL Server 
* &#x20;Oracle 
* &#x20;PostgreSQL 
* &#x20;Entre otros 

***

# Cómo funciona PHP con MySQL

## Flujo general

1. &#x20;El usuario visita una página web. 
2. &#x20;El servidor ejecuta los archivos PHP. 
3. &#x20;PHP consulta la base de datos. 
4. &#x20;La base de datos devuelve información. 
5. &#x20;PHP procesa los datos. 
6. &#x20;Se genera HTML. 
7. &#x20;El navegador muestra el resultado. 

## Ejemplo práctico

En una red social:

```
Usuario entra a Facebook
 ↓
PHP recibe la petición
 ↓
Consulta la base de datos
 ↓
Obtiene publicaciones y datos
 ↓
Genera la página
 ↓
Muestra el contenido al usuario
```

***

# Seguridad en PHP

PHP incluye herramientas para desarrollar aplicaciones seguras.

### Funciones de seguridad

* &#x20;Hash de contraseñas. 
* &#x20;Sentencias preparadas (Prepared Statements). 
* &#x20;Validación de datos. 
* &#x20;Filtrado de entradas. 

### Idea importante

PHP no es inseguro por sí mismo.

El problema suele aparecer cuando:

* &#x20;Los desarrolladores principiantes no aplican buenas prácticas. 
* &#x20;No validan datos. 
* &#x20;No protegen correctamente la aplicación. 

***

# Temas fundamentales para aprender PHP

## Fundamentos

* &#x20;Variables 
* &#x20;Tipos de datos 
* &#x20;Funciones 
* &#x20;Estructuras de control 

## Desarrollo web

* &#x20;Formularios 
* &#x20;Sesiones 
* &#x20;Autenticación de usuarios 

## Bases de datos

* &#x20;Conexión con MySQL 
* &#x20;Consultas 
* &#x20;Manipulación de datos 

***

# Ideas importantes

* &#x20;PHP se ejecuta en el servidor, no en el navegador. 
* &#x20;Su principal función es generar contenido dinámico. 
* &#x20;Trabaja especialmente bien junto a MySQL. 
* &#x20;HTML muestra información; PHP la obtiene y la procesa. 
* &#x20;La seguridad depende en gran medida de las prácticas del desarrollador. 
* &#x20;Es uno de los lenguajes más utilizados para desarrollo web debido a su simplicidad, compatibilidad y amplio soporte en hosting.

[04\_Ejecutar Archivos PHP con el Servidor Integrado](https://app.affine.pro/workspace/c7f0f13f-9fb4-4d45-8585-fd04ec0b3223/GdOrQVWhpX75uxQH8-JaG)
