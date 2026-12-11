<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Garage List";
    if(!isset($garageList_as_key_value) || !is_array($garageList_as_key_value)) {
        $garageList_as_key_value = [];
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
<?= $view->formStart() ?>
<?= $view->select($garageList_as_key_value, 'id') ?>
<?= $view->actionButton('Info', 'infoTaller') ?>
<?= $view->formEnd() ?>
<?= $view->mainEnd() ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>