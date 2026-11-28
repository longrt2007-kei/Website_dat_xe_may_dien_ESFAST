<?php
require APP_PATH . '/Views/layouts/admin_header.php';
if (!empty($contentView) && is_file(APP_PATH . '/Views/' . $contentView . '.php')) {
    require APP_PATH . '/Views/' . $contentView . '.php';
}
require APP_PATH . '/Views/layouts/admin_footer.php';
