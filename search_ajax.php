<?php
require 'db.php';

$query = isset($_GET['q']) ? '%' . $_GET['q'] . '%' : '';

if ($query) {
    $stmt = $conn->prepare("SELECT recipes.*, users.username FROM recipes JOIN users ON recipes.uid = users.uid WHERE recipes.name LIKE ? OR recipes.description LIKE ?");
    $stmt->bind_param("ss", $query, $query);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '';
    while ($row = $result->fetch_assoc()) {
        $output .= '
        <div class="recipe-card" style="display: flex; gap: 15px; align-items: center; margin-bottom: 20px;">
            '. ($row['image'] ? '<img src="' . htmlspecialchars($row['image']) . '" style="width: 100px; height: auto;">' : '<div style="width: 100px; height: 75px; background-color: #eee;"></div>') .'
            <div>
                <a href="recipe.php?rid='. $row['rid'] .'"><h3>'. htmlspecialchars($row['name']) .'</h3></a>
                <p><strong>Type:</strong> '. $row['type'] .' | <strong>By:</strong> '. $row['username'] .'</p>
                <p>'. htmlspecialchars($row['description']) .'</p>
            </div>
        </div>';
    }

    echo $output ?: '<p>No recipes found.</p>';
}
?>
