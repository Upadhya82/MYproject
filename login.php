<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Login</title></head>
<body>

    <nav>
        <a href="index.php" class="logo">ITUM Events</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="register.php">Register</a>
        </div>
    </nav>

    <div class="login-wrapper fade-in">
        
        <div class="login-info">
            <h2>Welcome Back!</h2>
            <p>Log in to see your registered events, find new activities, and stay connected with the campus.</p>
        </div>

        <div class="form-container">
            <h2>Login</h2>
            
            <?php
            if (isset($_POST['login'])) {
                $email = $_POST['email'];
                $password = $_POST['password'];

                $stmt = $conn->prepare("SELECT user_id, name, password, role FROM users WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
                    if (password_verify($password, $row['password'])) {
                        $_SESSION['user_id'] = $row['user_id'];
                        $_SESSION['name'] = $row['name'];
                        $_SESSION['role'] = $row['role']; 
                        header("Location: index.php");
                        exit();
                    } else {
                        echo "<p class='error'>Invalid password.</p>";
                    }
                } else {
                    echo "<p class='error'>User not found.</p>";
                }
            }
            ?>
            
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
            <p class="text-center">No account? <a href="register.php">Register here</a></p>
        </div> </div> </body>
</html>