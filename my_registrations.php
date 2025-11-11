<?php
include 'db.php';

if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("Location: index.php");
    exit();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT e.title, e.date, e.venue, e.description FROM events e 
        JOIN registrations r ON e.event_id = r.event_id 
        WHERE r.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>My Registrations</title>
</head>
<body>

    <nav>
        <a href="index.php" class="logo">ITUM Events</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                
                <?php // Only show "My Registrations" if NOT an admin
                if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'): ?>
                    <a href="my_registrations.php">My Registrations</a>
                <?php endif; ?>
                
                <a href="logout.php" class="btn" style="width: auto; display: inline-block; padding: 8px 15px; margin-left: 15px;">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="container">
        <h2 class="section-title">Events I'm Attending</h2>
        
        <div class="event-grid">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <div class='event-card' style="text-align: left;">
                    <div>
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <div class="event-details">
                            📅 <?php echo date("M d, Y", strtotime($row['date'])); ?> <br>
                            📍 <?php echo htmlspecialchars($row['venue']); ?>
                        </div>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                    </div>
                    </div>
            <?php
                } // end while
            } else {
                echo "<p style='text-align:center; grid-column: 1 / -1;'>You haven't registered for any events yet. <a href='index.php'>Find an event!</a></p>";
            }
            $stmt->close();
            ?>
        </div> </div> <footer>
        <p>&copy; <?php echo date("Y"); ?> ITUM Events - University of Moratuwa. All rights reserved.</p>
    </footer>

</body>
</html>