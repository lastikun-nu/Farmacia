## Comparación de los tres niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| ¿Cuántas líneas necesitas para listar todos? | Aproximadamente 45 | Aproximadamente 60 | Aproximadamente 44 |
| ¿Necesitas escribir SQL? | Sí | No | No |
| ¿Qué devuelve: arrays u objetos? | Generalmente devuelve un array. Si no se ha creado un modelo (clase), no se pueden obtener directamente objetos del modelo. | También devuelve resultados en forma de colección de objetos `stdClass`, no de modelos Eloquent. | Como ya hemos creado una clase (modelo), devuelve objetos del modelo. Además, podemos realizar consultas directamente utilizando las funciones que Laravel proporciona, sin necesidad de escribir instrucciones SQL. |
| ¿Cuál te parece más legible? | No, porque el código es más largo y repetitivo. | Más o menos. En algunos casos sí que lo utilizaría. | Sí, porque el código es más claro y fácil de entender. |
| ¿Cuál usarías en un proyecto real? ¿Por qué? | No lo utilizaría habitualmente porque el código es demasiado largo, tiene mucha repetición y resulta difícil de mantener. Además, no permite trabajar directamente con modelos. | Lo utilizaría en determinadas situaciones, por ejemplo, cuando solo se necesita realizar una consulta sencilla y puntual. | Lo utilizaría porque los modelos están relacionados directamente con la base de datos y permiten realizar operaciones CRUD fácilmente. Además, el código es más corto, claro y fácil de mantener. |

**Ejercicios 11.1**  
Nuno@18-BEREZIN MINGW64 /c/laragon/www/Farmacia (master)
$ php artisan route:list

  GET|HEAD        / ............................................................................................................................................................................................ routes/web.php:8  
  GET|HEAD        Medicamentos ................................................................................................................................................ Medicamentos.index › MedicamentosController@index  
  POST            Medicamentos ................................................................................................................................................ Medicamentos.store › MedicamentosController@store  
  GET|HEAD        Medicamentos/create ....................................................................................................................................... Medicamentos.create › MedicamentosController@create  
  GET|HEAD        Medicamentos/{Medicamento} .................................................................................................................................... Medicamentos.show › MedicamentosController@show  
  PUT|PATCH       Medicamentos/{Medicamento} ................................................................................................................................ Medicamentos.update › MedicamentosController@update  
  DELETE          Medicamentos/{Medicamento} .............................................................................................................................. Medicamentos.destroy › MedicamentosController@destroy  
  GET|HEAD        Medicamentos/{Medicamento}/edit ............................................................................................................................... Medicamentos.edit › MedicamentosController@edit  
  GET|HEAD        nivel1/medicamentos ......................................................................................................................................................................... routes/web.php:12  
  GET|HEAD        nivel1/medicamentos/actualizar/{id}/{precio} ................................................................................................................................................ routes/web.php:48  
  GET|HEAD        nivel1/medicamentos/baratos/{precio} ........................................................................................................................................................ routes/web.php:27  
  GET|HEAD        nivel1/medicamentos/eliminar/{id} ........................................................................................................................................................... routes/web.php:53  
  GET|HEAD        nivel1/medicamentos/id/{id} ................................................................................................................................................................. routes/web.php:17  
  GET|HEAD        nivel1/medicamentos/insertar ................................................................................................................................................................ routes/web.php:43  
  GET|HEAD        nivel1/medicamentos/laboratorio/{laboratorio} ............................................................................................................................................... routes/web.php:22  
  GET|HEAD        nivel1/medicamentos/stats ................................................................................................................................................................... routes/web.php:32  
  GET|HEAD        nivel2/buscar/{nombre} ...................................................................................................................................................................... routes/web.php:83  
  GET|HEAD        nivel2/medicamentos ......................................................................................................................................................................... routes/web.php:59  
  GET|HEAD        nivel2/medicamentos/actualizar/{id}/{precio} ............................................................................................................................................... routes/web.php:103  
  GET|HEAD        nivel2/medicamentos/eliminar/{id} .......................................................................................................................................................... routes/web.php:113  
  GET|HEAD        nivel2/medicamentos/id/{id} ................................................................................................................................................................. routes/web.php:64  
  GET|HEAD        nivel2/medicamentos/insertar ................................................................................................................................................................ routes/web.php:90  
  GET|HEAD        nivel2/medicamentos/nombre/{valor} .......................................................................................................................................................... routes/web.php:69  
  GET|HEAD        nivel2/stats ................................................................................................................................................................................ routes/web.php:74  
  GET|HEAD        nivel3/medicamentos ........................................................................................................................................................................ routes/web.php:119  
  GET|HEAD        nivel3/medicamentos/actualizar/{id}/{precio} ............................................................................................................................................... routes/web.php:150  
  GET|HEAD        nivel3/medicamentos/eliminar/{id} .......................................................................................................................................................... routes/web.php:158  
  GET|HEAD        nivel3/medicamentos/filtro/{nombre} ........................................................................................................................................................ routes/web.php:130  
  GET|HEAD        nivel3/medicamentos/id/{id} ................................................................................................................................................................ routes/web.php:124  
  GET|HEAD        nivel3/medicamentos/insertar ............................................................................................................................................................... routes/web.php:135  
  GET|HEAD        storage/{path} ............................................................................................ storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:98  
  PUT             storage/{path} .................................................................................... storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvider.php:106  
  GET|HEAD        up ................................................................................................................ vendor/laravel/framework/src/Illuminate/Foundation/Configuration/ApplicationBuilder.php:219  

  **Ejercicios 11.2**  
  Si colocamos la ruta `{id}` antes que la ruta `create`, cuando introducimos `medicamentos/create` en el navegador, Laravel interpretará la palabra `create` como si fuera el ID que queremos buscar. Esto claramente no es correcto.  

  Por eso, podemos colocar la ruta `create` antes que la ruta `{id}` o cambiar la URL de la ruta del ID, por ejemplo, añadiendo `/id/{id}`. De esta manera, evitamos conflictos entre las rutas.  

  **Ejercicios 13**  
  Se mostrar un EROR 404  

  **Ejercicios 17**  
  | Prueba | Resultado esperado | Resultado obtenido |
  |---|---|---|
  | Enviar el alta vacío | Errores de validación, nada se guarda | Mostrará en rojo y en español qué campos no cumplen los requisitos, por ejemplo, si falta el nombre. |
  | Alta con un número negativo en un campo que no lo admite | Error con tu mensaje | Mostrará en rojo, en español o en inglés por defecto, que el valor de stock o precio no puede ser inferior a 0. |
  | Alta válida	| Aparece en el listado con aviso | Redirige automáticamente a la vista index, muestra un mensaje indicando que se ha creado correctamente en la parte superior de la página y el nuevo registro también aparece en la tabla. |
  | Editar y cambiar un valor | El listado muestra el valor nuevo | Después de guardar, vuelve automáticamente a la vista index, muestra un mensaje indicando que la modificación se ha realizado correctamente y actualiza los datos correspondientes en la tabla. |
  | Borrar un registro | Desaparece del listado con aviso | Al hacer clic en el botón de eliminar, aparecerá una ventana emergente para confirmar la eliminación. El registro solo se eliminará si se pulsa el botón de confirmación. |
  | Abrir un id que no existe | Error 404 | 404 Not Found |
  | Quitar @csrf de un formulario | Error 419 (vuelve a ponerlo) | 419 Page Expired |

  **Ejercicios 18**  
  1).Titulo  
  Nombre de proyecto: Farmacia  
  Nombre de base de datos: Medicamentos  
  Estructura y ejemplo de BD:  
  | id | nombre | laboratorio | precio | receta | stock | created_at | updated-at |
  |---|---|---|---|---|---|---|---|
  | 1 |Dolocatil | Ferrer | 0.66 | 1 | 20.0 | 2026-12-09 11:17:58 | 2026-12-10 11:08:02 |

  2).Como ejecutarlo  
  Comandos en orden:  
  git init: Crear arichivo de git  
  git add.: Añadir tu archivo/codigo a zona  
  git commit -m "Start Project": crear commit  
  git branch -M main / En mi caso es master: Selecciona branch main    
  git remote add origin https://github.com/lastikun-nu/Farmacia.git(O tus github)  
  git push -u origin main: Subir tu proyecto a github  
  /.env: archivo de configuracion  
  php artisan route:list: Mirar la ruta de laravel  
  php artisan migrate: Generar base de datos de migration  
  php artisan serve: Ejecutar servidor de laravel  
  https://localhost:8000: Entra navegador con este enlace  

  3).En Ejercicio 11.1  

  4).  
  1. *Orden de las rutas:* En `routes`, las rutas `/.../create` y `/.../{id}` pueden entrar en conflicto, lo que puede impedir el acceso a la página de creación. Es necesario cambiar el nombre de la ruta o modificar el orden en el que están definidas.  

  2. *CSRF:* En PHP tradicional no había utilizado este sistema, pero en Laravel sirve como mecanismo de protección y verificación de las solicitudes. Si el token CSRF es incorrecto, la página no podrá enviar los datos al backend correctamente.  

  3. *Timestamps:* Laravel puede gestionar automáticamente los campos `created_at` y `updated_at`, generando sus valores al crear o actualizar registros. Anteriormente, tenía que crear y gestionar estas columnas manualmente.

  5).En ejercicios 17  

  6).En ejercicios 11.2  

  **Ejercicios 19**  
  1. Por ejemplo, en `/medicamentos?nombre=A&page=1`, he introducido la letra «a» en el campo de búsqueda. En el código, he creado un formulario independiente para el filtro. Este formulario envía el valor «a» al método `index()` del controlador mediante el método GET.

  2. Cuando el controlador recibe este valor, realiza una nueva consulta utilizando la siguiente instrucción:

   ```php
   $query->where('nombre', 'LIKE', '%' . $request->nombre . '%');
   ```

Después, los datos obtenidos mediante la búsqueda con `LIKE` se envían de nuevo a la página a través de la vista. Esto se hace siempre que se detecte que `$request->nombre` contiene algún valor. Si no se introduce ningún dato, no se aplica ningún   filtro.

 3. He utilizado `when()` directamente en la consulta para evitar tener que utilizar varias instrucciones `if` y comprobar por separado si existen valores en `$request->laboratorio` o `$request->nombre`.

 4. Como este formulario únicamente envía datos para realizar búsquedas y no modifica la base de datos, no es necesario utilizar el método POST. Por eso utilizo GET, que permite enviar los datos a través de la URL y consultar fácilmente los parámetros utilizados.

 5. He utilizado un elemento `select` para crear el desplegable. Primero, mediante `foreach`, se muestran todos los laboratorios existentes en la base de datos, sin tener que escribirlos manualmente. Después, el usuario selecciona el laboratorio que desea buscar y, al pulsar el botón «Aplicar», se envía al controlador el valor seleccionado mediante `value="{{ $laboratorio->laboratorio }}"`. Finalmente, el controlador aplica simultáneamente los filtros de `laboratorio` y `nombre` y devuelve los registros que cumplen ambas condiciones.

**Ejercicios 20**  
1. Tanto `get()` como `paginate()` permiten obtener datos mediante una consulta, pero `get()` devuelve todos los resultados de una sola vez, mientras que `paginate()` divide automáticamente los resultados en páginas según el número máximo de registros que indiquemos dentro de `paginate()`.

   Después, en el archivo Blade, colocamos `{{ $medicamentos->links() }}` al final de la tabla para generar automáticamente los botones de paginación. Esta es una función que Laravel incorpora por defecto.

2. Por ejemplo: `http://localhost:8000/medicamentos?nombre=A&page=2`.

3. Después de introducir los datos de búsqueda, aparecerá el parámetro `page` en la URL, que indica en qué página te encuentras.

4. Como necesitamos adaptar los estilos de paginación al CSS del navegador, debemos configurar Bootstrap manualmente. Laravel utiliza Tailwind CSS por defecto, pero el navegador Google Chrome no incluye sus estilos automáticamente.

5. Utilizamos `->withQueryString()` después de `->paginate(5)`. La función de esta instrucción es conservar los parámetros de búsqueda anteriores cuando cambiamos de página. Así, al pasar a la siguiente página, no perdemos los filtros que habíamos aplicado.
  
  

  

  
