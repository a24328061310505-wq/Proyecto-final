  <!DOCTYPE html>
  <html lang="es">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dinosaurios - Emiliano</title>
    <meta name="description" content="Explorador de dinosaurios usando DinoAPI">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilosdinosaurio.css">
  </head>
  <body>
  
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
      <a class="navbar-brand" href="index.html">🦖 EOLIANO</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav ms-auto">
  
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">📚 Unidad 1</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="relacionales01.php">🦸 Superhéroes</a></li>
              <li><a class="dropdown-item" href="relacionales03.php">🎸 Bandas de Rock</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="capturador.php">➕ Agregar Persona
 <truncated 6188 bytes>
 span>Diet: ${d.diet || 'Unknown'}</span>
        <span>Period: ${d.period || 'Unknown'}</span>
        <span>Type: ${d.type || 'Unknown'}</span>
        <span>Region: ${d.region || 'Unknown'}</span>
        <span>Height: ${d.height || '—'}</span>
        <span>Weight: ${d.weight || '—'}</span>
        <span>Length: ${d.length || '—'}</span>
      `;
      
      document.getElementById('modal-description').textContent = d.description || 'Sin descripción disponible.';
  
      new bootstrap.Modal(document.getElementById('dinoModal')).show();
    }
  
The above content does NOT show the entire file contents. If you need to view any lines of the file which were not shown to complete your task, call this tool again to view those lines.
