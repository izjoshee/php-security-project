<?php 
require 'db.php';

if (!isset($_GET['rid'])) {
    echo "No recipe ID provided.";
    exit;
}

$rid = $_GET['rid'];
$stmt = $conn->prepare("SELECT recipes.*, users.username FROM recipes JOIN users ON recipes.uid = users.uid WHERE rid = ?");
$stmt->bind_param("i", $rid);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    echo "Recipe not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($row['name']) ?> – Virtual Kitchen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <span>🍳 Virtual Kitchen</span>
    <div>
        <a href="index.php">Home</a>
        <a href="add_recipe.php">Add Recipe</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2><?= htmlspecialchars($row['name']) ?></h2>

    <?php if ($row['image']): ?>
    <img src="<?= htmlspecialchars($row['image']) ?>" alt="Recipe Image" style="width: 300px; height: auto;">
    <?php endif; ?>

    <p><strong>Type:</strong> <?= $row['type'] ?></p>
    <p><strong>Cooking Time:</strong> <?= $row['Cookingtime'] ?> minutes</p>
    <p><strong>By:</strong> <?= $row['username'] ?></p>

    <h3>Ingredients</h3>
    <p><?= nl2br(htmlspecialchars($row['ingredients'])) ?></p>

    <h3>Instructions</h3>
    <p><?= nl2br(htmlspecialchars($row['instructions'])) ?></p>
</div>

</body>
</html>

