<?php
$tema_id = (int)($_GET['tema'] ?? 1);
$leccion_id = (int)($_GET['leccion'] ?? 1);
$temas = json_decode(file_get_contents('temas.json'), true);
$plantillas = $temas[(string)$tema_id]['plantillas'] ?? [];
if (!empty($plantillas)) {
    $idx = ($leccion_id - 1) % count($plantillas);
    $item = $plantillas[$idx];
    $fr = $item['fr'];
    $fon = $item['fon'];
    $trad = $item['trad'];
} else {
    $fr = "Phrase en français $leccion_id";
    $fon = "fonética en español latino $leccion_id";
    $trad = "traducción al español $leccion_id";
}
$ejemplos = [
    "Al usar esta frase en una situación real en Francia.",
    "Durante un viaje o intercambio cultural.",
    "Al comunicarte con un hablante nativo.",
    "En una clase de francés o práctica oral.",
    "Al escribir un mensaje o correo en francés."
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lección <?= $leccion_id ?></title>
  <style>
    :root {--rosado: #ff9eca; --fondo: #fff1f5;}
    body {background: var(--fondo); padding: 20px; font-family: Arial; line-height: 1.6;}
    .container {max-width: 800px; margin: auto; background: white; padding: 25px; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);}
    h2 {color: var(--rosado); margin-bottom: 20px;}
    .btn {background: var(--rosado); color: white; border: none; padding: 12px 24px; border-radius: 20px; cursor: pointer; margin: 15px 0; font-weight: bold;}
    ul {padding-left: 20px; margin: 15px 0;}
    li {margin-bottom: 8px;}
  </style>
</head>
<body>
  <div class="container">
    <h2><?= htmlspecialchars($fr) ?></h2>
    <p><strong>Pronunciación (español latino):</strong> <?= htmlspecialchars($fon) ?></p>
    <p><strong>Traducción:</strong> <?= htmlspecialchars($trad) ?></p>
    <button class="btn" onclick="alert('🔊 Reproduciendo: <?= addslashes($fr) ?>')">Escuchar pronunciación</button>
    <h3>Ejemplos de uso:</h3>
    <ul>
      <?php foreach ($ejemplos as $ej): ?>
        <li><?= htmlspecialchars($ej) ?></li>
      <?php endforeach; ?>
    </ul>
    <a href="tema.php?tema=<?= $tema_id ?>" style="display: inline-block; background: var(--rosado); color: white; padding: 10px 20px; border-radius: 20px; text-decoration: none;">← Volver al tema</a>
  </div>
</body>
</html>