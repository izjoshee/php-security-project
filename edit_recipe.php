<?php
session_start();
require 'db.php';
require 'csrf.php';

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    // continue with rest of the form handling...

$uid = $_SESSION['uid'];
$rid = $_GET['rid'] ?? null;

if (!$rid) {
    echo "No recipe selected.";
    exit;
}

$stmt = $conn->prepare("SELECT * FROM recipes WHERE rid = ? AND uid = ?");
$stmt->bind_param("ii", $rid, $_SESSION['uid']);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    echo "You don't have permission to edit this recipe.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $type = $_POST['type'];
    $time = (int)$_POST['cookingtime'];
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);

    if (empty($name) || empty($description) || empty($ingredients) || empty($instructions)) {
        echo "Please fill in all fields.";
        exit;
    }
    
    $stmt = $conn->prepare("UPDATE recipes SET name=?, description=?, type=?, Cookingtime=?, ingredients=?, instructions=? WHERE rid=? AND uid=?");
    $stmt->bind_param("sssissii", $name, $description, $type, $time, $ingredients, $instructions, $rid, $uid);
    $stmt->execute();
    echo "Recipe updated successfully! <a href='recipe.php?rid=$rid'>View Recipe</a>";
    exit;   
    } else {
        echo "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Recipe – Virtual Kitchen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <span>🍳 Virtual Kitchen</span>
    <div>
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Edit Recipe</h2>
    <form method="post" enctype="multipart/form-data">
    <?php csrf_input(); ?>
    
        <label>Name:</label>
        <input name="name" value="<?= htmlspecialchars($recipe['name']) ?>" required>

        <label>Short Description:</label>
        <textarea name="description" required><?= htmlspecialchars($recipe['description']) ?></textarea>

        <label>Type:</label>
        <select name="type" required>
            <?php
            $types = ['French', 'Italian', 'Chinese', 'Indian', 'Mexican', 'Others'];
            foreach ($types as $type) {
                $selected = ($recipe['type'] == $type) ? 'selected' : '';
                echo "<option value='$type' $selected>$type</option>";
            }
            ?>
        </select>

        <label>Cooking Time (in minutes):</label>
        <input type="number" name="cookingtime" value="<?= $recipe['Cookingtime'] ?>" required>

        <label>Ingredients:</label>
        <textarea name="ingredients" required><?= htmlspecialchars($recipe['ingredients']) ?></textarea>

        <label>Instructions:</label>
        <textarea name="instructions" required><?= htmlspecialchars($recipe['instructions']) ?></textarea>

        <button type="submit">Update Recipe</button>
    </form>
</div>

</body>
</html>
