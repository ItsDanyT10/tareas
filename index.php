<?php
// Carga las tareas desde el archivo JSON
$tareasFile = 'tareas.json';
$tareas = file_exists($tareasFile) ? json_decode(file_get_contents($tareasFile), true) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestor de Tareas Básico (PHP)</title>
  <style>
    body{ font-family:Arial, sans-serif; background:#f2f2f2; padding:30px;}
    h1{ text-align:center; color:#333; }
    form{ display:flex; justify-content:center; margin-bottom:20px; }
    input[type=text]{ width:300px; padding:10px; }
    button{ padding:10px 15px; margin-left:10px; }
    ul{ list-style:none; padding:0; max-width:500px; margin:auto; }
    li{ background:#fff; margin:10px 0; padding:10px; border-radius:6px; display:flex; justify-content:space-between; align-items:center; }
    .hecha{ text-decoration:line-through; color:gray; }
  </style>
</head>
<body>
  <h1>Gestor de Tareas (PHP)</h1>

  <form action="agregar.php" method="POST">
    <input type="text" name="titulo" placeholder="Nueva tarea..." required>
    <button>Agregar</button>
  </form>

  <ul>
    <?php foreach($tareas as $i => $t): ?>
      <li>
        <span class="<?= $t['completa'] ? 'hecha' : '' ?>">
          <?= htmlspecialchars($t['titulo']) ?>
        </span>
        <span>
          <?php if(!$t['completa']): ?>
            <a href="completar.php?id=<?= $i ?>">✅</a>
          <?php endif; ?>
          <a href="eliminar.php?id=<?= $i ?>">🗑️</a>
        </span>
      </li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
