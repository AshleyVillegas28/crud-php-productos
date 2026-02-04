<?php
class IndexController {

    public function index() {
        header('Location: index.php?c=producto');
        exit;
    }

}