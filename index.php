<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO exam_players (name, age, id) VALUES (?, ?)');
    $stmt->execute([$_POST['name'], $_POST['age'], $_POST['id']]);
    header('Location: index.php');
    exit;
}

$players = $pdo->query('SELECT * FROM exam_players')->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Players</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Players</h1>

    <form method="post">
        <label>Name: <input type="text" name="name" required></label>
        <label>Age: <input type="number" name="age" required></label>
        <label>City_id: <input type="number" name="city_id" required></label>
        <button type="submit">Add</button>
    </form>
        <div class="cards">
        <?php foreach ($players as $player): ?> 
            <div class="card">
                <p>id: <?= htmlspecialchars($player['id']) ?></p>
                <p>Name: <?= htmlspecialchars($player['name']) ?></p>
                <p>Age: <?=htmlspecialchars ($player['age']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>

