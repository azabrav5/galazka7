<?php
// Edycja wybranej gry. ID jest pobierane z URL, a zapytania korzystają z parametrów.
require_once 'db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$id]);
$game = $stmt->fetch();
if (!$game) { header('Location: index.php'); exit; }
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
        $stmt = $pdo->prepare("UPDATE games SET title=?, genre=?, platform=?, release_year=?, rating=?, description=? WHERE id=?");
        $stmt->execute([$title, $genre, $platform, $year, $rating, $description, $id]);
        header('Location: index.php?message=' . urlencode('Zaktualizowano dane gry.'));
        exit;
    }
    $game = array_merge($game, $_POST);
}
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edytuj grę - GameVault</title><link rel="stylesheet" href="style.css"></head>
<body><header class="topbar"><a class="brand" href="index.php"><span class="logo">🎮</span> GameVault</a><a class="button secondary" href="index.php">← Wróć</a></header>
<main class="container form-container"><h1>Edytuj grę</h1><p>Zmodyfikuj wybrane dane.</p>
<?php if ($error): ?><div class="notice error"><?= h($error) ?></div><?php endif; ?>
<form method="post" class="game-form">
<label>Tytuł *<input name="title" required maxlength="120" value="<?= h($game['title']) ?>"></label>
<label>Gatunek *<input name="genre" required maxlength="60" value="<?= h($game['genre']) ?>"></label>
<label>Platforma *<input name="platform" required maxlength="60" value="<?= h($game['platform']) ?>"></label>
<label>Rok wydania *<input type="number" name="release_year" required min="1950" max="2100" value="<?= h($game['release_year']) ?>"></label>
<label>Ocena (0-10) *<input type="number" name="rating" required min="0" max="10" step="0.1" value="<?= h($game['rating']) ?>"></label>
<label class="full">Opis<textarea name="description" rows="4" maxlength="500"><?= h($game['description']) ?></textarea></label>
<button type="submit">Zapisz zmiany</button></form></main></body></html>
