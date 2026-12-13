<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Inicio";

    $statusMsg = $statusMsg ?? null;
    $userName = $userName ?? null;
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title, $userName) ?>
<?= $view->mainStart('container') ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->divStart() ?>
<p>¡Bienvenido/a a Sushi Zen! Haz tu pedido de sushi por encargo de forma rápida y sencilla.</p>
<?= $view->actionHref('Inicio', 'main', true) ?>
<?= $view->actionHref('Perfil', 'perfil', true) ?>
<?= $view->actionHref('Generar pedido', 'pedido', true) ?>
<?= $view->actionHref('Gestión de carta', 'carta', true) ?>
<?= $view->actionHref('Mejores clientes', 'clientes', true) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>