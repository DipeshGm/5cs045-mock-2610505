<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $player_name    = trim($_POST['player_name'] ?? '');
    $age      = (int) ($_POST['age'] ?? 0);
    $city_id      = (int) ($_POST['city_id'] ?? 0);


    if ($player_name === '' || $age === '' || $city_id === '') { 
        exit('Please fill in all fields.');
    } elseif (isset($_POST['add'])) {
        $stmt = $pdo->prepare('INSERT INTO exam_players (player_name, age, city_id) VALUES (?, ?, ?)');
        $stmt->execute([$player_name, $age, $city_id]);

    }
}

header('Location: index.php');
exit;