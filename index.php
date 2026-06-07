<?php
    $page = isset($_GET["action"]) ? $_GET["action"] : "form";
    include_once("controller/controller.php");

    $controller = new Controller();
    $controller -> main($page);

?>