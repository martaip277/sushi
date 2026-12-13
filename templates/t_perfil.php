<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Perfil";

    // Si algún dato no llega, le damos un valor vacío
    $datos = $datos ?? [];
    $paises = $paises ?? [];
    $avatares = $avatares ?? [];
    $conectado = $conectado ?? false;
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
<?= $view->formPerfil($datos, $paises, $avatares, $conectado) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>