<?php
$tema_id = (int)($_GET['tema'] ?? 1);
$temas = json_decode(file_get_contents('temas.json'), true);
$nombre_tema = $temas[(string)$tema_id]['nombre'] ?? "Tema $tema_id";
$plantillas = $temas[(string)$tema_id]['plantillas'] ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Examen - <?= htmlspecialchars($nombre_tema) ?></title>
  <style>
    :root {--rosado: #ff9eca; --rosado-claro: #ffe6ee; --fondo: #fff1f5;}
    * {box-sizing: border-box; font-family: Arial, sans-serif;}
    body {background: var(--fondo); padding: 20px; color: #333;}
    .container {max-width: 800px; margin: auto;}
    h2 {color: var(--rosado); text-align: center; margin-bottom: 20px;}
    .question {background: white; padding: 16px; border-radius: 12px; margin: 15px 0; box-shadow: 0 1px 5px rgba(0,0,0,0.05);}
    .options {display: grid; gap: 8px; margin-top: 10px;}
    .option-btn {background: var(--rosado-claro); border: none; padding: 12px; border-radius: 8px; text-align: left; cursor: pointer; transition: background 0.2s;}
    .option-btn:hover {background: #ffd1dc;}
    .option-btn.selected {background: var(--rosado); color: white;}
    .btn {display: block; margin: 25px auto; padding: 12px 30px; background: var(--rosado); color: white; border: none; border-radius: 20px; font-weight: bold; cursor: pointer;}
    .result {text-align: center; padding: 15px; border-radius: 12px; margin: 20px 0; font-weight: bold; display: none;}
    .success {background: #e6f7ee; color: #2e7d32;}
    .fail {background: #ffeaea; color: #c62828;}
  </style>
</head>
<body>
  <div class="container">
    <h2>Examen: <?= htmlspecialchars($nombre_tema) ?></h2>
    <p style="text-align:center; margin-bottom:20px;">Responde las 5 preguntas. ¡Tú puedes, mamá! 💕</p>

    <div id="exam-container"></div>
    <button id="check-btn" class="btn">Corregir examen</button>
    <div id="result" class="result"></div>
    <a href="tema.php?tema=<?= $tema_id ?>" class="btn" style="margin-top:10px;">← Volver al tema</a>
  </div>

  <script>
    // Cargar datos del tema
    const plantillas = <?php echo json_encode($plantillas); ?>;
    let preguntas = [];
    let respuestas = [];

    // Generar preguntas solo si hay datos
    if (plantillas && plantillas.length > 0) {
      // Tomar hasta 5 frases únicas
      const seleccion = [];
      const indices = [];
      while (seleccion.length < 5 && seleccion.length < plantillas.length) {
        const idx = Math.floor(Math.random() * plantillas.length);
        if (!indices.includes(idx)) {
          indices.push(idx);
          seleccion.push(plantillas[idx]);
        }
      }

      seleccion.forEach((item, i) => {
        // Pregunta tipo: ¿Qué significa esta frase?
        const opciones = [
          item.trad,
          plantillas[(i + 1) % plantillas.length]?.trad || "Opción distractora 1",
          plantillas[(i + 2) % plantillas.length]?.trad || "Opción distractora 2",
          "No tengo idea"
        ].sort(() => Math.random() - 0.5);

        preguntas.push({
          pregunta: `¿Qué significa: "${item.fr}"?`,
          correcta: item.trad,
          opciones: opciones
        });
      });
    } else {
      // Fallback si no hay datos
      for (let i = 0; i < 5; i++) {
        preguntas.push({
          pregunta: `Pregunta ${i + 1} sobre francés`,
          correcta: "Respuesta correcta",
          opciones: ["Respuesta correcta", "Opción 2", "Opción 3", "Opción 4"].sort(() => Math.random() - 0.5)
        });
      }
    }

    respuestas = new Array(preguntas.length).fill(null);

    // Renderizar examen
    const container = document.getElementById('exam-container');
    preguntas.forEach((q, i) => {
      const div = document.createElement('div');
      div.className = 'question';
      div.innerHTML = `
        <p><strong>Pregunta ${i + 1}:</strong> ${q.pregunta}</p>
        <div class="options" id="q${i}"></div>
      `;
      const optDiv = div.querySelector('.options');
      q.opciones.forEach((opt, j) => {
        const btn = document.createElement('button');
        btn.className = 'option-btn';
        btn.textContent = opt;
        btn.onclick = () => {
          document.querySelectorAll(`#q${i} .option-btn`).forEach(b => b.classList.remove('selected'));
          btn.classList.add('selected');
          respuestas[i] = opt;
        };
        optDiv.appendChild(btn);
      });
      container.appendChild(div);
    });

    // Corregir
    document.getElementById('check-btn').onclick = () => {
      let aciertos = 0;
      for (let i = 0; i < preguntas.length; i++) {
        if (respuestas[i] === preguntas[i].correcta) aciertos++;
      }
      const porcentaje = Math.round((aciertos / preguntas.length) * 100);
      const resultDiv = document.getElementById('result');
      if (porcentaje >= 60) {
        resultDiv.textContent = `¡Felicitaciones, mamá! 🌸 Aprobaste con ${porcentaje}%.`;
        resultDiv.className = 'result success';
      } else {
        resultDiv.textContent = `Casi lo logras. Obtuviste ${porcentaje}%. ¡Inténtalo de nuevo!`;
        resultDiv.className = 'result fail';
      }
      resultDiv.style.display = 'block';
      
      // Guardar en localStorage (simulación de progreso)
      localStorage.setItem('examen_completado_tema_<?= $tema_id ?>', porcentaje >= 60 ? 'true' : 'false');
    };
  </script>
</body>
</html>