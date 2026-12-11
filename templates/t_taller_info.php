<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Garage Info";
    if(!isset($garageInfo) || !is_array($garageInfo)) {
        $garageInfo = [];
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
<?= $view->actionHref('Inicio', 'main', true) ?>
<?= $view->divStart() ?>
<?= $view->infoBox($garageInfo) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?> 