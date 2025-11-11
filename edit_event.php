<?php
include 'db.php';

// 1. Security Check: Only admins can access this page
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$message = "";
$event_id = $_GET['id'];

// 2. Handle Form Submission (UPDATE)
if (isset($_POST['update_event'])) {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $venue = $_POST['venue'];
    $desc = $_POST['description'];

    $stmt = $conn->prepare("UPDATE events SET title=?, date=?, venue=?, description=? WHERE event_id=?");
    $stmt->bind_param("ssssi", $title, $date, $venue, $desc, $event_id);

    if ($stmt->execute()) {
        $message = "<p class='success'>Event updated successfully! <a href='index.php'>Go back home</a></p>";
    } else {
        $message = "<p class='error'>Error updating event.</p>";
    }
}

// 3. Fetch Existing Event Data
$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Event not found.");
}
$event = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Event</title>
</head>
<body>
    <!-- Simple Navigation -->
    <nav>
        <a href="index.php" class="logo">Campus Events</a>
        <div class="nav-links">
            <a href="index.php">Back to Home</a>
        </div>
    </nav>

    <div class="container">
        <!-- Reuse the admin-form-container style for consistency -->
        <div class="admin-form-container" style="max-width: 600px; margin-top: 20px;">
            <h2>Edit Event</h2>
            
            <?php echo $message; ?>

            <form method="POST" class="admin-form">
                <div class="form-group">
                    <label for="title">Event Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="<?php echo $event['date']; ?>" required>
                </div>
                <div class="form-group">
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" name="venue" value="<?php echo htmlspecialchars($event['venue']); ?>" required>
                </div>
                <div class="form-group form-group-full">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required style="height: 150px;"><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>
                <div class="form-group-full">
                    <button type="submit" name="update_event" style="background-color: #f59e0b;">Update Event</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>