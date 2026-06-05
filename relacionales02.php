 <!DOCTYPE html>
 <html lang="es">
 <head>
     <meta charset="UTF-8">
     <title>Cine - Emiliano</title>
     <meta name="viewport" content="width=device-width, initial-scale=1">
     <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Cinzel:wght@700&display=swap" rel="stylesheet">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
     <style>
     body {
         background: linear-gradient(120deg, #000000, #0f172a);
         color: #f1f5f9;
         font-family: 'Rajdhani', sans-serif;
     }
     h1 {
         font-family: 'Cinzel', serif;
         text-align: center;
         margin-top: 30px;
         font-size: 2.8rem;
         color: #facc15;
         text-shadow: 0 0 20px rgba(250,204,21,0.4);
     }
     .navbar {
         position: relative;
         z-index: 1030;
         background: #020617 !important;
         border-bottom: 2px solid #facc15;
     }
     .navbar-brand { color: #facc15 !important; font-family: 'Cinzel', serif; }
     .navbar a { color: #f1f5f9 !important; font-weight: bold; }
     .navbar a:hover { color: #facc15 !important; }
     .dropdown-menu {
         z-index: 1050 !important;
         background: #020617;
         border: 1px solid #facc15;
     }
     .dropdown-item { color: #f1f5f9 !important; }
     .dropdown-item:hover { background: rgba(250,204,21,0.15) !important; color: #facc15 !important; }
 
     /* Tabs */
41
<truncated 8659 bytes>
b-pane fade" id="tab-actores">
       <table>
         <thead><tr>
           <th>ID</th><th>Actor</th><th>Películas</th><th>Personajes</th>
         </tr></thead>
         <tbody>
         <?php
         $sql3 = "SELECT
             a.ActorID,
             a.Nombre,
             GROUP_CONCAT(DISTINCT p.Titulo ORDER BY p.Titulo SEPARATOR ', ') AS Peliculas,
             GROUP_CONCAT(DISTINCT pa.Personaje ORDER BY pa.Personaje SEPARATOR ', ') AS Personajes
         FROM actores a
         LEFT JOIN peliculaactor pa ON a.ActorID = pa.ActorID
         LEFT JOIN peliculas p ON pa.PeliculaID = p.PeliculaID
         GROUP BY a.ActorID
         ORDER BY a.Nombre";
 
         $result3 = $conexion->query($sql3);
         if ($result3 && $result3->num_rows > 0) {
             while ($row = $result3->fetch_assoc()) {
                 echo "<tr>";
                 echo "<td>" . htmlspecialchars($row['ActorID']) . "</td>";
                 echo "<td><strong>" . htmlspecialchars($row['Nombre']) . "</strong></td>";
                 echo "<td>" . htmlspecialchars($row['Peliculas'] ?? '—') . "</td>";
                 echo "<td><span class='badge-tag'>" . htmlspecialchars($row['Personajes'] ?? '—') . "</span></td>";
                 echo "</tr>";
             }
         } elseif ($conexion->error) {
             echo "<tr><td colspan='4' class='msg-error'>❌ Error SQL: " . htmlspecialchars($conexion->error) . "</td></tr>";
         } else {
             echo "<tr><td colspan='4' class='msg-vacio'>No hay actores registrados.</td></tr>";
         }
         $conexion->close();
         ?>
         </tbody>
       </table>
     </div>
 
   </div>
 </div>
 
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 </body>
 </html>