<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Sushi Zen";

    if(!is_null($statusMsg) && !is_string($statusMsg)) {
        $statusMsg = null;
    }
    if(!is_null($userName) && !is_string($userName)) {
        $userName = null;
    }
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title, $userName) ?>
<?= $view->mainStart('container') ?>
<?= $view->divStart() ?>
<?= $view->actionHref('Inicio', 'main', true) ?>
<?= $view->actionHref('Talleres', 'talleres', true) ?>
<?= $view->actionHref('Perfil', 'perfil', true) ?>
<?= $view->actionHref('Generar pedido', 'pedido', true) ?>
<?= $view->actionHref('Gestión de carta', 'carta', true) ?>
<?= $view->actionHref('Mejores clientes', 'clientes', true) ?>
<?= $view->divEnd() // saludo ?>
<?= $view->mainEnd() // container ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>