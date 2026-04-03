<?php
require 'db.php';
$sql = "SELECT recipes.*, users.username FROM recipes JOIN users ON recipes.uid = users.uid";
$result = $conn->query($sql);
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Recipes – Virtual Kitchen</title>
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
    <h2>All Recipes</h2>
    <?php if (isset($_GET['message']) && $_GET['message'] == 'loggedout'): ?>
    <div style="padding: 10px; background-color: #dff0d8; color: #3c763d; margin-bottom: 20px; border-radius: 5px;">
        ✅ You have been logged out successfully.
    </div>
<?php endif; ?>

<input type="text" id="live-search" placeholder="Search recipes..." autocomplete="off">
<div id="search-results"></div>


    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="recipe-card" style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px;">
            <?php if ($row['image']): ?>
                <img src="<?= htmlspecialchars($row['image']) ?>" alt="Recipe Image" style="width: 100px; height: auto;">
            <?php else: ?>
                <div style="width: 100px; height: 75px; background-color: #eee; border-radius: 8px;"></div>
            <?php endif; ?>

            <div style="flex-grow: 1;">
            <a href="recipe.php?rid=<?= $row['rid'] ?>"><h3 style="margin: 0;"><?= htmlspecialchars($row['name']) ?></h3></a>
                <p style="margin: 5px 0;"><strong>Type:</strong> <?= $row['type'] ?> | <strong>By:</strong> <?= $row['username'] ?></p>
                <p><?= htmlspecialchars($row['description']) ?></p>

                <!-- ⭐ Dynamic Star Ratings -->
                <?php
                $stars = "⭐⭐⭐⭐⭐"; // Default
                $tags = "Quick, Family, Weeknight"; // Default
                if ($row['name'] == "Tikka Masala") {
                    $stars = "⭐⭐⭐⭐☆";
                    $tags = "Spicy, Dinner, Comfort Food";
                } elseif ($row['name'] == "Creamy Chicken Pasta") {
                    $stars = "⭐⭐⭐⭐⭐";
                    $tags = "Quick, Family, Weeknight";
                } elseif ($row['name'] == "Lasagne") {
                    $stars = "⭐⭐⭐⭐☆";
                    $tags = "Hearty, Italian, Oven Baked";
                }
                ?>

                <p style="color: gold; margin: 5px 0;"><?= $stars ?></p>

                <!-- 🏷️ Tags -->
                <p style="font-size: 14px; color: #555;">
                    Tags:
                    <?php foreach (explode(',', $tags) as $tag): ?>
                        <span style="background: #ffe0b2; padding: 2px 6px; border-radius: 5px; margin-right: 4px;"><?= trim($tag) ?></span>
                    <?php endforeach; ?>
                </p>

                <?php if (isset($_SESSION['uid']) && $_SESSION['uid'] == $row['uid']): ?>
                    <a href="edit_recipe.php?rid=<?= $row['rid'] ?>" style="color: #ff7043;">✏️ Edit</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<script>
document.getElementById('live-search').addEventListener('input', function () {
    const query = this.value;

    if (query.length > 0) {
        fetch('search_ajax.php?q=' + encodeURIComponent(query))
            .then(res => res.text())
            .then(data => {
                document.getElementById('search-results').innerHTML = data;
            });
    } else {
        document.getElementById('search-results').innerHTML = '';
    }
});
</script>

</body>
</html>


