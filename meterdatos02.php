 # Plan de Implementación - Conversión PHP a HTML/JS y SQL a JSON (Emiliano)
 
 Para que el portafolio de Emiliano sea compatible con GitHub Pages (que solo soporta hosting estático), convertiremos todos los archivos PHP a HTML estático, implementando la lógica de base de datos en el cliente con JavaScript y `localStorage`. Además, convertiremos el archivo de base de datos `datos.sql` a formato JSON.
 
 ## Proposed Changes
 
 ### Base de Datos JSON
 
 #### [NEW] [datos.json](file:///c:/Users/mario/Downloads/Emiliano%20Portilla%20Morales/datos.json)
 - Contendrá las colecciones de datos basadas en `datos.sql`: `personajes`, `comics`, `superpoderes`, y sus relaciones correspondientes.
 
 ### Conversiones de PHP a HTML
 
 Convertiremos los siguientes archivos a HTML estático con JS y soporte de `localStorage` para almacenamiento persistente local:
 
 1. **`relacionales01.php`** ➔ `relacionales01.html`: Muestra la lista de personajes, cómics y poderes usando Fetch del JSON y localStorage.
 2. **`capturador.php`** ➔ `capturador.html`: Formulario para registrar nuevos personajes, cómics y poderes, guardándolos en `localStorage`.
 3. **`insertar_datos.php`** ➔ `insertar_datos.html`: Lógica JavaScript que procesa el registro y redirecciona.
 4. **`meter_datos.php`** ➔ `meter_datos.html`: Panel de selección adaptado a HTML.
 5. **`meterdatos01.php`** ➔ `meterdatos01.html`: Formulario de Spiderman.
 6. **`meterdatos02.php`** ➔ `meterdatos02.html`: Formulario de Superman.
 7. **`formulario_cine.php`** ➔ `formulario_cine.html`: Formulario e inserción de Películas.
 8. **`formulario_bandas.php`** ➔ `formulario_bandas.html`: Formulario e inserción de Bandas.
 9. **`form.php`** ➔ `form.html`: Formulario de Anime.
 10. **`relacionales02.php`** ➔ `relacionales02.html`: Listado de Cine.
 11. **`relacionales03.php`** ➔ `relacionales03.html`: Listado de Bandas de Rock.
 
 Se actualizarán los enlaces de la barra de navegación en todos los archivos de `.php` a `.html`.
 
 ## Verification Plan
 
 ### Manual Verification
 - Comprobar que cada página cargue correctamente sin requerir servidor PHP/Apache.
 - Probar el ingreso de datos en los formularios y verificar que se reflejen de inmediato en las listas dinámicas locales.
 