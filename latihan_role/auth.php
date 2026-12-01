
<?php

// Alamat dasar folder proyek
define('BASE_URL', '/latihan_role');

// Pengaturan session
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Menghapus session dan cookie
function hancurkanSession()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $p['path'],
            $p['domain'],
            $p['secure'],
            $p['httponly']
        );
    }

    session_destroy();
}

// Memeriksa login dan timeout
function wajibLogin()
{
    if (empty($_SESSION['login'])) {
        header("Location: " . BASE_URL . "/login.php");
        exit;
    }

    // Session berakhir setelah 2 menit tidak aktif
    if (time() - ($_SESSION['last_activity'] ?? 0) > 120) {
        hancurkanSession();

        header("Location: " . BASE_URL . "/login.php?expired=1");
        exit;
    }

    // Pemeriksaan browser
    $fingerprint = hash(
        'sha256',
        $_SERVER['HTTP_USER_AGENT'] ?? ''
    );

    if (
        !isset($_SESSION['fingerprint']) ||
        !is_string($_SESSION['fingerprint']) ||
        !hash_equals($_SESSION['fingerprint'], $fingerprint)
    ) {
        hancurkanSession();

        header("Location: " . BASE_URL . "/login.php");
        exit;
    }

    // Perbarui waktu aktivitas
    $_SESSION['last_activity'] = time();
}

// Memeriksa hak akses berdasarkan role
function wajibRole(array $boleh)
{
    wajibLogin();

    if (!in_array($_SESSION['role'] ?? '', $boleh, true)) {
        http_response_code(403);
        exit("403 - Akses ditolak!");
    }
}

// Membuat CSRF token
function buatToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Memeriksa CSRF token
function cekToken()
{
    if (
        !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
        !is_string($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit("403 - Token tidak valid!");
    }
}
