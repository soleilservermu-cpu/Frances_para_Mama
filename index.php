<?php
$temas = json_decode(file_get_contents('temas.json'), true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frances para Mamá</title>
  <style>
    :root {--rosado: #ff9eca; --rosado-claro: #ffe6ee; --fondo: #fff1f5; --blanco: #ffffff;}
    * {box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif;}
    body {background: var(--fondo); color: #333; padding: 20px;}
    .container {max-width: 900px; margin: 0 auto;}
    h1 {text-align: center; color: var(--rosado); margin-bottom: 20px; font-size: 28px;}
    .nivel {background: var(--rosado-claro); padding: 20px; border-radius: 16px; margin: 20px 0;}
    .temas-grid {display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px; margin-top: 15px;}
    .tema-btn {display: block; background: var(--rosado); color: var(--blanco); text-decoration: none; padding: 12px; border-radius: 12px; text-align: center; font-weight: bold; transition: opacity 0.2s;}
    .tema-btn:hover {opacity: 0.9;}
  </style>
</head>
<body>
  <div class="container">
    <h1>Frances para Mamá 💕</h1>
    
    <div class="nivel">
      <h2>Nivel 1: Básico</h2>
      <div class="temas-grid">
        <?php for ($i = 1; $i <= 40; $i++): ?>
          <a href="tema.php?tema=<?= $i ?>" class="tema-btn"><?= htmlspecialchars($temas[(string)$i]['nombre'] ?? "Tema $i") ?></a>
        <?php endfor; ?>
      </div>
    </div>

    <div class="nivel">
      <h2>Nivel 2: Intermedio</h2>
      <div class="temas-grid">
        <?php for ($i = 41; $i <= 80; $i++): ?>
          <a href="tema.php?tema=<?= $i ?>" class="tema-btn">Tema <?= $i ?></a>
        <?php endfor; ?>
      </div>
    </div>

    <div class="nivel">
      <h2>Nivel 3: Avanzado</h2>
      <div class="temas-grid">
        <?php for ($i = 81; $i <= 120; $i++): ?>
          <a href="tema.php?tema=<?= $i ?>" class="tema-btn">Tema <?= $i ?></a>
        <?php endfor; ?>
      </div>
    </div>
  </div>
</body>
</html>