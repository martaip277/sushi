<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Gestión de carta";

    // Si no llegan los platos, usamos un array vacío
    if(!isset($platos) || !is_array($platos)) {
        $platos = [];
    }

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
<?= $view->tablaPlatos($platos) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>