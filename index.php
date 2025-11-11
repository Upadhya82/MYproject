<?php
include 'db.php';
$message = ""; // NEW: Variable to hold success/error messages

// NEW: All processing logic is now at the top
// 1. Add Event Logic (Moved from add_event.php)
if (isset($_POST['add_event']) && isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $venue = $_POST['venue'];
    $desc = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO events (title, date, venue, description) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $date, $venue, $desc);
    if ($stmt->execute()) {
        $message = "<p class='success'>Event added successfully!</p>";
    } else {
        $message = "<p class='error'>Error adding event.</p>";
    }
}

// 2. Registration Logic (Moved from further down)
if (isset($_POST['register_event'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    $event_id = $_POST['event_id'];
    $user_id = $_SESSION['user_id'];
    $check = $conn->prepare("SELECT reg_id FROM registrations WHERE user_id = ? AND event_id = ?");
    $check->bind_param("ii", $user_id, $event_id);
    $check->execute();
    if ($check->get_result()->num_rows == 0) {
        $reg = $conn->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
        $reg->bind_param("ii", $user_id, $event_id);
        if ($reg->execute()) {
            $message = "<p class='success'>✅ Registered successfully!</p>";
        }
    } else {
        $message = "<p class='error'>⚠️ You are already registered.</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Event Hub</title>
</head>
<body>
    <nav>
        <a href="index.php" class="logo">ITUM Events</a>
        <div class="nav-links">
    <a href="index.php">Home</a>
    <?php if (isset($_SESSION['user_id'])): ?>

        <?php // NEW: Only show this link if the user is NOT an admin
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'): ?>
            <a href="my_registrations.php">My Registrations</a>
        <?php endif; ?>

        <a href="logout.php" class="btn" style="width: auto; display: inline-block; padding: 8px 15px; margin-left: 15px;">Logout</a>
    <?php else: ?>
        <a href="login.php">Login</a>
    <?php endif; ?>
</div>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <?php if (isset($_SESSION['name'])): ?>
                <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?>!</h1>
                
                <?php // NEW: Check if user is a normal user or an admin
                if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    
                    <p>Manage all upcoming events for the campus.</p>
                
                <?php else: ?>
                
                    <p>Find your next campus experience or manage your registrations.</p>
                    <div class="hero-cta">
                        <a href="my_registrations.php" class="btn">My Registrations</a>
                    </div>
                    
                <?php endif; ?>

            <?php else: // This part stays the same (for guests)
                ?>
                <h1>Welcome to ITUM Events</h1>
                <p>Your one-stop hub for all university happenings. Join, participate, and engage.</p>
                <div class="hero-cta">
                    <a href="register.php" class="btn">Get Started</a>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                </div>
            <?php endif; ?>
        </div>
    </header>
    
    <div class="container">
        
        <?php
        if (!empty($message)) {
            echo $message;
        }
        ?>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <div class="admin-form-container">
                <h2>Add New Event</h2>
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label for="title">Event Title</label>
                        <input type="text" id="title" name="title" placeholder="Event Title" required>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    <div class="form-group">
                        <label for="venue">Venue</label>
                        <input type="text" id="venue" name="venue" placeholder="Venue" required>
                    </div>
                    <div class="form-group form-group-full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" placeholder="Event Description" required></textarea>
                    </div>
                    <div class="form-group-full">
                        <button type="submit" name="add_event">Create Event</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
        
        <h2 class="section-title">Upcoming Events</h2>

        <div class="event-grid">
            <?php
            $result = $conn->query("SELECT * FROM events ORDER BY date ASC");
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                ?>
                    <div class='event-card'>
                        <div>
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <div class="event-details">
                                📅 <?php echo date("M d, Y", strtotime($row['date'])); ?> <br>
                                📍 <?php echo htmlspecialchars($row['venue']); ?>
                            </div>
                            <p><?php echo htmlspecialchars($row['description']); ?></p>
                        </div>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                        
                        <?php 
                        // Case 1: User is an ADMIN -> Show Edit Button
                        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <a href="edit_event.php?id=<?php echo $row['event_id']; ?>" class="btn" style="text-align: center; text-decoration: none; display: inline-block; background-color: #f59e0b;">Edit Event</a>
                        
                        <?php 
                        // Case 2: User is NOT an admin -> Check registration status
                        else: 
                            $user_id = $_SESSION['user_id'];
                            $event_id = $row['event_id'];
                            
                            $check_reg = $conn->prepare("SELECT reg_id FROM registrations WHERE user_id = ? AND event_id = ?");
                            $check_reg->bind_param("ii", $user_id, $event_id);
                            $check_reg->execute();
                            $is_registered = $check_reg->get_result()->num_rows > 0;
                            $check_reg->close(); // Good practice to close the statement

                            if ($is_registered):
                        ?>
                                <button class="btn-registered" disabled>✅ Registered</button>
                        <?php 
                            else: 
                        ?>
                                <form method='POST'>
                                    <input type='hidden' name='event_id' value='<?php echo $row['event_id']; ?>'>
                                    <button type='submit' name='register_event'>Register Now</button>
                                </form>
                        <?php 
                            endif; // End of is_registered check
                        endif; // End of admin check
                        ?>
                        
                    <?php else: // Case 3: User is NOT logged in -> Show Login Link
                        ?>
                        <a href="login.php" class="btn text-center" style="text-decoration:none; display:inline-block;">Login to Attend</a>
                    <?php endif; ?>
                    </div>
                <?php 
                } // end while
            } else {
                echo "<p style='text-align:center; grid-column: 1 / -1;'>No upcoming events found. Check back soon!</p>";
            }
            ?>
        </div>
    </div>
    
    <footer>
        <p>&copy; <?php echo date("Y"); ?> ITUM Events - University of Moratuwa. All rights reserved.</p>
    </footer>

</body>
</html>