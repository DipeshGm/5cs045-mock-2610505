<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add player</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Add player</h1>
            <form method="POST" action="action.php">
                <input type="text" name="player_name" placeholder="player Name" required>
                <input type="number" name="age" placeholder="Age" required>
                <input type="number" name="city_id" placeholder="City id" required>
                <div class="btn-box">
                    <button type="submit" class="btn" name="add">Submit</button>
                    <a href="index.php">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>