<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Generar pedido";

    // Si algún dato no llega, le damos un valor vacío
    $platos = $platos ?? [];
    $cantidades = $cantidades ?? [];
    $lineas = $lineas ?? [];
    $total = $total ?? 0;
    $comprobado = $comprobado ?? false;
    $factura = $factura ?? [];
    $totalFactura = $totalFactura ?? 0;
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
<?= $view->factura($factura, $totalFactura) ?>
<?= $view->resumenPedido($lineas, $total) ?>
<?= $view->formPedido($platos, $cantidades, $comprobado) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>