<?php
// controllers/Controller.php
class Controller {
    protected function render($view, $data = []) {
        extract($data);
        require_once "views/layout/header.php";
        require_once "views/$view.php";
        require_once "views/layout/footer.php";
    }
    
    protected function redirect($url) {
        header("Location: $url");
        exit();
    }
    
    protected function jsonResponse($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
}