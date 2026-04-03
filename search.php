<?php
require 'db.php';
$query = $_GET['query'];
$sql = "SELECT * FROM recipes WHERE name LIKE ? OR type LIKE ?";
$stmt = $conn->prepare($sql);
$search = "%$query%";
$stmt->bind_param("ss", $search, $search);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Search Results</h2>
<?php while ($row = $result->fetch_assoc()): ?>
    <h3><a href="recipe.php?rid=<?= $row['rid'] ?>"><?= $row['name'] ?></a></h3>
    <p><?= $row['description'] ?></p>
<?php endwhile; ?>
