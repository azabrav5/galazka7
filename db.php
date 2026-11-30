<?php
// Połączenie z bazą danych MySQL.
$host = 'db.fr-roub1.bengt.wasmernet.com';
$port = '20184';
$dbname = 'azabra';
$username = 'user_f80e35dd';
$password = 'pw_ZVVCZcgL6Q2h7cc1bxfk7CyGXGFYEWXq';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('Nie udało się połączyć z bazą danych. Sprawdź ustawienia w pliku db.php.');
}
?>
