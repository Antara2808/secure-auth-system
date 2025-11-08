<?php

class BaseController {
    protected function render($view, $data = []) {
        extract($data);
        include "../views/$view";
    }

    protected function redirect($url) {
        header("Location: $url");
        exit();
    }
}