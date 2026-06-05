 <!DOCTYPE html>
 <html lang="es">
 <head>
     <meta charset="UTF-8">
     <title>Heavy Metal DB - Emiliano</title>
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <meta name="description" content="Sistema de base de datos relacional de bandas de heavy metal y géneros relacionados.">
 
     <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
 
     <!-- Google Fonts -->
     <link href="https://fonts.googleapis.com/css2?family=Metal+Mania&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
 
 <style>
 
 /* ===== FONDO ===== */
 body {
     background: linear-gradient(135deg, #0a0a0a, #1a0000, #0a0a0a);
     color: #e2e8f0;
     font-family: 'Rajdhani', sans-serif;
     font-size: 1rem;
     min-height: 100vh;
 }
 
 /* ===== TÍTULOS ===== */
 h1 {
     font-family: 'Metal Mania', cursive;
     color: #ef4444;
     text-align: center;
     font-size: 3rem;
     text-shadow: 0 0 20px rgba(239,68,68,0.6), 0 0 40px rgba(239,68,68,0.3);
     margin: 30px 0 10px;
     letter-spacing: 3px;
 }
 
 h2 {
     font-family: 'Metal Mania', cursive;
     text-align: center;
     color: #fbbf24;
     margin: 30px 0 20px;
     font-size: 1.8rem;
     text-shadow: 0 0 10px rgba(251,191,36,0.4);
 }
 
 /* ===== NAVBAR ===== */
 .navbar {
     background: rgba(10, 0, 0, 0.95) !important;
     border-bottom: 2px solid #ef4444;

<truncated 9403 bytes>
    <th>Banda</th>
             <th>Álbum</th>
             <th>Año</th>
             <th>Canción</th>
             <th>Duración</th>
         </tr>
     </thead>
     <tbody>
     <?php
     $sql3 = "SELECT 
         b.nombre AS banda,
         a.titulo AS album,
         a.anio_lanzamiento,
         c.titulo AS cancion,
         c.duracion
     FROM bandas b
     INNER JOIN albumes a ON b.id_banda = a.id_banda
     LEFT JOIN canciones c ON a.id_album = c.id_album
     ORDER BY b.nombre, a.anio_lanzamiento, c.titulo";
 
     $result3 = $conexion->query($sql3);
 
     if ($result3 && $result3->num_rows > 0) {
         while ($row = $result3->fetch_assoc()) {
             echo "<tr>";
             echo "<td><strong>" . htmlspecialchars($row['banda']) . "</strong></td>";
             echo "<td>" . htmlspecialchars($row['album']) . "</td>";
             echo "<td>" . htmlspecialchars($row['anio_lanzamiento'] ?? '—') . "</td>";
             echo "<td>" . htmlspecialchars($row['cancion'] ?? '—') . "</td>";
             echo "<td>" . htmlspecialchars($row['duracion'] ?? '—') . "</td>";
             echo "</tr>";
         }
     } elseif ($conexion->error) {
         echo "<tr><td colspan='5' class='msg-error'>Error SQL: " . htmlspecialchars($conexion->error) . "</td></tr>";
     } else {
         echo "<tr><td colspan='5' class='msg-vacio'>No hay datos disponibles.</td></tr>";
     }
 
     $conexion->close();
     ?>
     </tbody>
 </table>
 </div>
 
 <footer>
     &copy; <?php echo date('Y'); ?> Emiliano &mdash; Base de Datos Relacionales &mdash; Heavy Metal DB
 </footer>
 
 <!-- Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 
 </body>
 </html>
 