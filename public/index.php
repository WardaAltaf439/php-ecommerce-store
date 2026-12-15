<?php
require_once '../app/config/config.php';
require_once APP_ROOT . '/core/helpers.php';

// Class ka naam dekh kar file khud load ho jati hai
spl_autoload_register(function (string $class) {
    foreach (['core', 'controllers', 'models'] as $folder) {
        $file = APP_ROOT . "/$folder/$class.php";

        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

session_start();

new Router();