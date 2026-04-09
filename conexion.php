<?php
define('DB_HOST', 'sql100.infinityfree.com');
define('DB_NAME', 'if0_41609728_db_libreria');
define('DB_USER', 'if0_41609728');
define('DB_PASS', 'XSC27K8u2k');
define('DB_CHARSET', 'utf8mb4');

function conectar() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);

        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }

    return $pdo;
}
?>
}
?>