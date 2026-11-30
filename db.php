<?php
// Połączenie z bazą danych MySQL.
$host = 'localhost';
$dbname = 'gamevault';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('Nie udało się połączyć z bazą danych. Sprawdź ustawienia w pliku db.php.');
}
?>
