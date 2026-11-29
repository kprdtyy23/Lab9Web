
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Daftar halaman yang boleh diakses
$routes = [
    'home' => __DIR__ . '/views/home.php',
    'profil' => __DIR__ . '/views/profil.php',
    'kontak' => __DIR__ . '/views/kontak.php',
    'dashboard' => __DIR__ . '/views/dashboard.php',

    'user/list' => __DIR__ . '/modules/user/list.php',
    'user/add' => __DIR__ . '/modules/user/add.php',
    'user/edit' => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php',
];

// Mengambil parameter halaman
$page = $_GET['page'] ?? 'dashboard';

// Memeriksa apakah rute valid
if (!is_string($page) || !array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

// Memanggil template dan halaman
require_once __DIR__ . '/views/header.php';

require $contentFile;

require_once __DIR__ . '/views/footer.php';

?>
