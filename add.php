<?php
// Formularz dodawania gry oraz zapis danych przy użyciu prepared statement.
require_once 'db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $platform = trim($_POST['platform'] ?? '');
    $year = trim($_POST['release_year'] ?? '');
    $rating = trim($_POST['rating'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($title === '' || $genre === '' || $platform === '' || $year === '' || $rating === '') {
        $error = 'Uzupełnij wszystkie wymagane pola.';
    } elseif (!filter_var($year, FILTER_VALIDATE_INT) || $year < 1950 || $year > 2100) {
        $error = 'Podaj poprawny rok wydania.';
    } elseif (!is_numeric($rating) || $rating < 0 || $rating > 10) {
        $error = 'Ocena musi być liczbą od 0 do 10.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO games (title, genre, platform, release_year, rating, description) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $genre, $platform, $year, $rating, $description]);
        header('Location: index.php?message=' . urlencode('Dodano grę do katalogu.'));
        exit;
    }
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dodaj grę - GameVault</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><a class="brand" href="index.php"><span class="logo">🎮</span> GameVault</a><a class="button secondary" href="index.php">← Wróć</a></header>
<main class="container form-container"><h1>Dodaj nową grę</h1><p>Wypełnij informacje o grze.</p>
<?php if ($error): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="game-form">
<label>Tytuł *<input name="title" required maxlength="120" value="<?= h($_POST['title'] ?? '') ?>"></label>
<label>Gatunek *<input name="genre" required maxlength="60" placeholder="np. RPG" value="<?= h($_POST['genre'] ?? '') ?>"></label>
<label>Platforma *<input name="platform" required maxlength="60" placeholder="np. PC, PS5, Xbox" value="<?= h($_POST['platform'] ?? '') ?>"></label>
<label>Rok wydania *<input type="number" name="release_year" required min="1950" max="2100" value="<?= h($_POST['release_year'] ?? '') ?>"></label>
<label>Ocena (0-10) *<input type="number" name="rating" required min="0" max="10" step="0.1" value="<?= h($_POST['rating'] ?? '') ?>"></label>
<label class="full">Opis<textarea name="description" rows="4" maxlength="500"><?= h($_POST['description'] ?? '') ?></textarea></label>
<button type="submit">Zapisz grę</button></form></main></body></html>
