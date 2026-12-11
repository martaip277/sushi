<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Error";
    
    $methodName = $methodName ?? '';
    $errorInfo = $errorInfo ?? 'unknown error';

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
<?= $view->divStart("Error: $methodName $errorInfo") ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->checkShowStatusDiv($statusMsg) ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>