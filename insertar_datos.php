 <?php
 if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
     header("Location: capturador.php");
     exit();
 }
 
 $username = "root";  //Sebastian Lopez Roa
 $password = "";
 $server = "localhost";
 $database = "roa";
 
 // Intentar conectar a la base de datos "roa", si falla intentar con "superheroe"
 $conexion = new mysqli($server, $username, $password, $database);
 if ($conexion->connect_error) {
     $database = "superheroe";
     $conexion = new mysqli($server, $username, $password, $database);
     if ($conexion->connect_error) {
         die("conexion fallida: " . $conexion->connect_error);
     }
 }
 
 // Obtener datos del formulario
 $nombre = htmlspecialchars($_POST['nombre'] ?? '');
 $alias = htmlspecialchars($_POST['alias'] ?? '');
 $fechacreacion = htmlspecialchars($_POST['fechadecreacion'] ?? $_POST['fecha_creacion'] ?? '');
 $descripcion = htmlspecialchars($_POST['descripcion'] ?? '');
 
 $comics_raw = $_POST['comics'] ?? '';
 $superpoderes_raw = $_POST['superpoderes'] ?? '';
 
 // Si los cómics y superpoderes vienen como texto separado por comas, los convertimos a array
 if (is_array($comics_raw)) {
     $comics = $comics_raw;
 } else {
     $comics = array_filter(array_map('trim', explode(',', $comics_raw)));
 }
 
 if (is_array($superpoderes_raw)) {
     $superpoderes = $superpoderes_raw;
 } else {
     $superpoderes = array_filter(array_map('trim', explode(',', $superpoderes_raw)));
 }
 
 // Insertar personaje en la tabl
<truncated 4144 bytes>
 
     $superpoder_id = null;
     // Verificar si el superpoder ya existe
     $col_nombre_sp = ($database === "superheroe") ? "Nombre" : "nombre";
     $col_sp_id = ($database === "superheroe") ? "SuperpoderID" : "superpoderID";
 
     $sql_superpoder = "SELECT $col_sp_id FROM $tabla_superpoderes WHERE $col_nombre_sp = ?";
     $stmt = $conexion->prepare($sql_superpoder);
     $stmt->bind_param("s", $superpoder_nombre);
     $stmt->execute();
     $result = $stmt->get_result();
 
     if ($result->num_rows > 0) {
         $superpoder_id = $result->fetch_assoc()[$col_sp_id];
     } else {
         // Insertar el superpoder si no existe
         $sql_insert_superpoder = "INSERT INTO $tabla_superpoderes ($col_nombre_sp) VALUES (?)";
         $stmt_insert = $conexion->prepare($sql_insert_superpoder);
         $stmt_insert->bind_param("s", $superpoder_nombre);
         $stmt_insert->execute();
         $superpoder_id = $stmt_insert->insert_id;
         $stmt_insert->close();
     }
     $stmt->close();
 
     if ($superpoder_id && $personaje_id) {
         // Relacionar el personaje con el superpoder
         $col_pid = ($database === "superheroe") ? "PersonajeID" : "personajeID";
         $col_sid = ($database === "superheroe") ? "SuperpoderID" : "superpoderID";
         $sql_personaje_superpoder = "INSERT INTO $tabla_personajesuperpoder ($col_pid, $col_sid) VALUES (?, ?)";
         $stmt_relacion = $conexion->prepare($sql_personaje_superpoder);
         $stmt_relacion->bind_param("ii", $personaje_id, $superpoder_id);
         $stmt_relacion->execute();
         $stmt_relacion->close();
     }
 }
 
 // Cerrar la conexión
 $conexion->close();
 
 // Redireccionar a la página de visualización de Superhéroes
 header("Location: relacionales01.php");
 exit();
 ?>