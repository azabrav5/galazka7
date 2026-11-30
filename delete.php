<?php
// Usuwanie wpisu. Przyjmujemy ID z formularza POST.
require_once 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM games WHERE id = ?");
        $stmt->execute([$id]);
    }
}
header('Location: index.php?message=' . urlencode('Usunięto grę z katalogu.'));
exit;
?>
