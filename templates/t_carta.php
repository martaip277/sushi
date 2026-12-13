<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Gestión de carta";

    // Si no llegan los platos, usamos un array vacío
    if(!isset($platos) || !is_array($platos)) {
        $platos = [];
    }

    $statusMsg = $statusMsg ?? null;
    $userName = $userName ?? null;
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title, $userName) ?>
<?= $view->mainStart('container') ?>
<?= $view->divStart() ?>
<?= $view->actionHref('Inicio', 'main', true) ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->formCarta($platos) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>