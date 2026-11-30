<?php
// Strona główna katalogu GameVault. Wyświetla gry oraz umożliwia wyszukiwanie i filtrowanie.
require_once 'db.php';

$search = trim($_GET['search'] ?? '');
$genre = trim($_GET['genre'] ?? '');

$sql = "SELECT * FROM games WHERE 1=1";
$params = [];
if ($search !== '') {
    $sql .= " AND title LIKE ?";
    $params[] = '%' . $search . '%';
}
if ($genre !== '') {
    $sql .= " AND genre = ?";
    $params[] = $genre;
}
$sql .= " ORDER BY title ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$games = $stmt->fetchAll();

$genres = $pdo->query("SELECT DISTINCT genre FROM games ORDER BY genre")->fetchAll(PDO::FETCH_COLUMN);
$message = $_GET['message'] ?? '';
function h($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameVault - katalog gier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php">
        <span class="logo">🎮</span> GameVault
    </a>
    <a class="button" href="add.php">+ Dodaj grę</a>
</header>
<main class="container">
    <section class="hero">
        <p class="eyebrow">TWÓJ KATALOG GIER</p>
        <h1>Znajdź swoją <span>następną grę.</span></h1>
        <p>Przeglądaj, oceniaj i organizuj gry w jednym miejscu.</p>
    </section>
    <?php if ($message): ?><div class="notice"><?= h($message) ?></div><?php endif; ?>
    <form class="filters" method="get">
        <input type="search" name="search" placeholder="Szukaj po tytule..." value="<?= h($search) ?>">
        <select name="genre">
            <option value="">Wszystkie gatunki</option>
            <?php foreach ($genres as $g): ?>
                <option value="<?= h($g) ?>" <?= $genre === $g ? 'selected' : '' ?>><?= h($g) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Szukaj</button>
        <a class="button secondary" href="index.php">Reset</a>
    </form>
    <div class="section-heading">
        <h2>Biblioteka</h2><span><?= count($games) ?> gier</span>
    </div>
    <?php if (!$games): ?>
        <div class="empty">Nie znaleziono gier. Dodaj pierwszą pozycję do katalogu.</div>
    <?php else: ?>
        <div class="game-grid">
        <?php foreach ($games as $game): ?>
            <article class="game-card">
                <div class="game-art">
    <?php if (!empty($game['image'])): ?>
        <img src="<?= h($game['image']) ?>" alt="<?= h($game['title']) ?>">
    <?php else: ?>
        <span>🎮</span>
    <?php endif; ?>

    <small><?= h($game['platform']) ?></small>
</div>
                <div class="game-info">
                    <div class="meta"><?= h($game['genre']) ?> · <?= h($game['release_year']) ?></div>
                    <h3><?= h($game['title']) ?></h3>
                    <div class="rating">★ <?= h($game['rating']) ?>/10</div>
                    <?php if ($game['description']): ?><p><?= h($game['description']) ?></p><?php endif; ?>
                    <div class="actions">
                        <a class="button secondary small" href="edit.php?id=<?= (int)$game['id'] ?>">Edytuj</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Czy na pewno usunąć tę grę?');">
                            <input type="hidden" name="id" value="<?= (int)$game['id'] ?>">
                            <button class="danger small" type="submit">Usuń</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<footer>GameVault · Projekt szkolny HTML, CSS, PHP i MySQL</footer>
</body>
</html>
