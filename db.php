
<?php
// Połączenie z bazą danych pobierające dane z konfiguracji środowiska.

$host = getenv('db.fr-roub1.bengt.wasmernet.com');
$port = getenv('20184');
$dbname = getenv('azabra');
$username = getenv('user_f80e35dd');
$password = getenv('pw_ZVVCZcgL6Q2h7cc1bxfk7CyGXGFYEWXq');

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    die("Nie udało się połączyć z bazą danych.");
}
?>
