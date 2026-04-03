<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <span>🍳 Virtual Kitchen</span>
    <div>
        <a href="index.php">Home</a>
        <a href="register.php">Register</a>
    </div>
</div>

<div class="container">
    <h2>Login</h2>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green;">Registration successful! Please log in.</p>
    <?php endif; ?>

    <form action="process_login.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" required><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>
</div>
</body>
</html>
