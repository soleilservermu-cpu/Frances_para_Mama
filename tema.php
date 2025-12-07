<?php
$tema_id = (int)($_GET['tema'] ?? 1);
$temas = json_decode(file_get_contents('temas.json'), true);
$nombre = $temas[(string)$tema_id]['nombre'] ?? "Tema $tema_id";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($nombre) ?></title>
  <style>
    :root {--rosado: #ff9eca; --fondo: #fff1f5;}
    body {background: var(--fondo); padding: 20px; font-family: Arial;}
    .container {max-width: 900px; margin: auto;}
    h2 {color: var(--rosado); margin-bottom: 20px;}
    .lecciones-grid {display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px;}
    .leccion-btn {display: block; background: var(--rosado); color: white; text-align: center; padding: 10px; border-radius: 10px; text-decoration: none;}
  </style>
</head>
<body>
  <div class="container">
    <h2><?= htmlspecialchars($nombre) ?></h2>
    <div class="lecciones-grid">
      <?php for ($i = 1; $i <= 50; $i++): ?>
        <a href="leccion.php?tema=<?= $tema_id ?>&leccion=<?= $i ?>" class="leccion-btn">Lección <?= $i ?></a>
      <?php endfor; ?>
    </div>
    <br>
    <a href="index.php" style="display: inline-block; background: var(--rosado); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none;">← Volver</a>
  </div>
</body>
</html>