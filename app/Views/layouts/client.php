<?php
require APP_PATH . '/Views/layouts/header.php';
if (!empty($contentView) && is_file(APP_PATH . '/Views/' . $contentView . '.php')) {
    require APP_PATH . '/Views/' . $contentView . '.php';
}
require APP_PATH . '/Views/layouts/footer.php';
