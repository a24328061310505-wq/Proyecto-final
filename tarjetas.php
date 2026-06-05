 <?php
 require_once 'conexiones.php';
 
 // Consultamos todos los animes con su género
 try {
     $sql = "SELECT a.*, g.nombre_genero
             FROM animes a
             LEFT JOIN generos g ON a.genero_id = g.id
             ORDER BY a.id DESC";
 
     $stmt = $conexion->query($sql);
     $animes = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
 } catch (PDOException $e) {
     $animes = [];
     $error = $e->getMessage();
 }
 ?>
 
 <!DOCTYPE html>
 <html>
 <head>
     <title>Catálogo de Animes</title>
     <style>
         body {
             background: #0f172a;
             color: white;
             font-family: Arial;
         }
 
         h1 {
             text-align: center;
             color: #38bdf8;
         }
 
         .cards-grid {
             display: grid;
             grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
             gap: 20px;
             padding: 20px;
         }
 
         .card {
             background: #1e293b;
             border-radius: 15px;
             overflow: hidden;
             box-shadow: 0px 5px 15px rgba(0,0,0,0.5);
         }
 
         .card-header {
             background: #38bdf8;
             color: black;
             padding: 10px;
             font-weight: bold;
             text-align: center;
         }
 
         .card-body {
             padding: 15px;
         }
     </style>
 </head>
 <body>
 
 <h1>🎴 Catálogo de Animes</h1>
 
 <div class="cards-grid">
 
 <?php if (empty($animes)) : ?>
     <p style="text-align:center;">No hay animes registrados</p>
 <?php endif; ?>
 
 <?php foreach ($animes as $a): ?>
     <div class="card">
 
         <div class="card-header">
             <?php echo htmlspecialchars($a['titulo']); ?>
         </div>
 
         <div class="card-body">
             <p><strong>Protagonista:</strong> <?php echo htmlspecialchars($a['protagonista']); ?></p>
             <p><strong>Estudio:</strong> <?php echo htmlspecialchars($a['estudio']); ?></p>
             <p><strong>Género:</strong> <?php echo htmlspecialchars($a['nombre_genero'] ?? 'Sin género'); ?></p>
             <p><strong>Sinopsis:</strong> <?php echo htmlspecialchars($a['sinopsis']); ?></p>
         </div>
 
     </div>
 <?php endforeach; ?>
 
 </div>
 
 </body>
 </html>