<?php
session_start();
require 'db.php';
require 'csrf.php';

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ✅ CSRF token check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("CSRF token validation failed.");
    }

    $uid = $_SESSION['uid'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $type = $_POST['type'];
    $time = (int)$_POST['cookingtime'];
    $ingredients = trim($_POST['ingredients']);
    $instructions = trim($_POST['instructions']);
    // Auto-fill example details for known recipes (if left blank)
if (empty($ingredients) && strtolower($name) == "tikka masala") {
    $ingredients = "- 500g chicken breast\n- 200g plain yogurt\n- 3 cloves garlic\n- 1 tbsp grated ginger\n- 1 onion\n- 400g canned tomatoes\n- 100ml cream\n- 2 tbsp tikka masala spice mix";
}
if (empty($instructions) && strtolower($name) == "tikka masala") {
    $instructions = "1. Mix chicken, yogurt, garlic, and spice. Marinate for 1 hour.\n2. Sauté onion, garlic, and ginger.\n3. Add tomatoes and simmer.\n4. Add chicken and cook until done.\n5. Stir in cream and simmer 3 mins.";
}

    $imagePath = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = basename($_FILES['image']['name']);
        $targetDir = "uploads/";
        $fileExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExt, $allowed)) {
            $newFileName = uniqid() . "_" . $imageName;
            $targetFile = $targetDir . $newFileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imagePath = $targetFile;
            } else {
                echo "Failed to upload image.";
            }
        } else {
            echo "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
        }
    }

    if ($name && $description && $type && $time && $ingredients && $instructions) {
        $stmt = $conn->prepare("INSERT INTO recipes (name, description, type, Cookingtime, ingredients, instructions, image, uid) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssi", $name, $description, $type, $time, $ingredients, $instructions, $imagePath, $uid);
        $stmt->execute();

        echo "Recipe added successfully! <a href='index.php'>View Recipes</a>";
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
    <title>Add Recipe – Virtual Kitchen</title>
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
    <h2>Add New Recipe</h2>
    <form method="post" enctype="multipart/form-data">
    <?php csrf_input(); ?>

        <label for="image">Image:</label>
        <input type="file" name="image" id="image"><br><br>

        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br>

        <label for="description">Short Description:</label>
        <textarea name="description" id="description" required></textarea><br>

        <label for="type">Type:</label>
        <select name="type" id="type" required>
            <option value="">-- Select Type --</option>
            <option>French</option>
            <option>Italian</option>
            <option>Chinese</option>
            <option>Indian</option>
            <option>Mexican</option>
            <option>Others</option>
        </select><br>

        <label for="cookingtime">Cooking Time (in minutes):</label>
        <input type="number" name="cookingtime" id="cookingtime" required><br>

        <label for="ingredients">Ingredients:</label>
        <textarea name="ingredients" id="ingredients" required></textarea><br>

        <label for="instructions">Instructions:</label>
        <textarea name="instructions" id="instructions" required></textarea><br>

        <button type="submit">Add Recipe</button>
    </form>
</div>

</body>
</html>
