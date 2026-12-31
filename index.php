<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$exam_players = $pdo->query('SELECT * FROM exam_players ORDER BY city_id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Players List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Players</h1>
        <a href="add.php">Add player</a>

        <table>
            <tr>
                <th>player_name</th>
                <th>age</th>
                <th>city_id</th>

            </tr>

  
        </table>
    </div>
</body>
</html>