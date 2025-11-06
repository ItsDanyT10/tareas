<?php
if(isset($_GET['id'])){
  $id = intval($_GET['id']);
  $tareas = json_decode(file_get_contents('tareas.json'), true);
  if(isset($tareas[$id])){
    $tareas[$id]['completa'] = true;
    file_put_contents('tareas.json', json_encode($tareas, JSON_PRETTY_PRINT));
  }
}
header('Location: index.php');
exit;
