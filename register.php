<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"><title>Register</title></head>
<body>

    <nav>
        <a href="index.php" class="logo">ITUM events</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
        </div>
    </nav>

    <div class="login-wrapper fade-in">

        <div class="login-info">
            <h2>Join the Community!</h2>
            <p>Sign up to get access to all nts, register in one click, and be part of the community.</p>
        </div>

        <div class="form-container">
            <h2>Register</h2>
            
            <?php
            if (isset($_POST['register'])) {
                $name = $_POST['name'];
                $email = $_POST['email'];
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $password);

                if ($stmt->execute()) {
                    echo "<p class'success'>Registration successful! <a href='login.php'>Login here</a></p>";
                } else {
                    echo "<p class='error'>Error: Email might already be taken.</p>";
                }
            }
            ?>
            
            <form method="POST" onsubmit="return validateForm()">
                <input type="text" name="name" id="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <button type="submit" name="register">Register</button>
            </form>
            <p class="text-center">Already have an account? <a href="login.php">Login</a></p>

        </div> </div> <script>
    function validateForm() {
        let pw = document.getElementById("password").value;
        if (pw.length < 6) {
            alert("Password must be at least 6 characters long.");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>