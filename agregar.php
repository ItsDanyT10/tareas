<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $titulo = trim($_POST['titulo']);
  if($titulo !== ''){
    $tareas = file_exists('tareas.json') ? json_decode(file_get_contents('tareas.json'), true) : [];
    $tareas[] = ['titulo' => $titulo, 'completa' => false];
    file_put_contents('tareas.json', json_encode($tareas, JSON_PRETTY_PRINT));
  }
}
header('Location: index.php');
exit;
