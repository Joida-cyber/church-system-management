<?php
$servername = "localhost";  // Change if needed
$username = "root";         // Your DB username
$password = "";             // Your DB password
$dbname = "church_db";  // Your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== ADD EVENT =====
if (isset($_POST['add_event'])) {
    $title = $_POST['title'];
    $date = $_POST['date'];
    $time = $_POST['time'] ?: null;
    $location = $_POST['location'];
    $description = $_POST['description'];

   // $stmt = $pdo->prepare("INSERT INTO events (title, event_date, event_time, location, description) VALUES (?, ?, ?, ?, ?)");
   // $stmt->execute([$title, $date, $time, $location, $description]);
    $stmt = $conn->prepare("INSERT INTO events (title, event_date, event_time, location, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $date, $time, $location, $description);
    $stmt->execute();
    $stmt->close();
}

// =====  DELETE EVENT =====
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->execute([$id]);
}

// =====  FETCH EVENTS =====
//$events = $pdo->query("SELECT * FROM events ORDER BY event_date ASC")->fetchAll(PDO::FETCH_ASSOC);
$result = $conn->query("SELECT * FROM events ORDER BY event_date ASC"); 

?>
<!DOCTYPE html>
<html>
<head>
    <title>Church Management System - Events</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f4f4f4; }
        .sidebar { width: 200px; background: #2c3e50; color: white; height: 100vh; overflow-y: auto; padding: 20px; }
        .sidebar h2 { font-size: 18px; margin-bottom: 10px; }
        .sidebar a { display: block; color: white; padding: 8px; text-decoration: none; margin: 4px 0; }
        .sidebar a:hover { background: #34495e; }
        .content { flex: 1; padding: 20px; }
        h1 { margin-top: 0; }
        form input, form textarea { width: 100%; padding: 8px; margin: 5px 0; }
        form button { background: #27ae60; color: white; border: none; padding: 10px; cursor: pointer; }
        form button:hover { background: #2ecc71; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        table th, table td { padding: 10px; border: 1px solid #ddd; }
        table th { background: #3498db; color: white; }
        .delete-btn { background: red; color: white; padding: 6px 10px; text-decoration: none; }
        .delete-btn:hover { background: darkred; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Church Admin</h2>
    <a href="dashboard.php">Dashboard</a> 
    <a href="members.php">Members</a>
    <a href="offerings.php">Offerings</a>
    <a href="tithing.php">Tithing</a>
    <a href="report.php">Reports</a>
    <a href="events.php">Events</a>
    <a href="logout.php">Logout</a>
    <hr>
    <a href="#" style="background:#16a085;">Events</a>
</div>

<div class="content">
    <h1>Manage Events</h1>

    <form method="POST">
        <input type="text" name="title" placeholder="Event Title" required>
        <input type="date" name="date" required>
        <input type="time" name="time">
        <input type="text" name="location" placeholder="Location">
        <textarea name="description" placeholder="Description"></textarea>
        <button type="submit" name="add_event">Add Event</button>
    </form>

    <table>
        <tr>
            <th>Title</th>
            <th>Date</th>
            <th>Time</th>
            <th>Location</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php foreach ($result as $event): ?>
        <tr>
            <td><?= htmlspecialchars($event['title']) ?></td>
            <td><?= htmlspecialchars($event['event_date']) ?></td>
            <td><?= $event['event_time'] ?: '-' ?></td>
            <td><?= htmlspecialchars($event['location']) ?></td>
            <td><?= htmlspecialchars($event['description']) ?></td>
            <td><a class="delete-btn" href="?delete=<?= $event['id'] ?>" onclick="return confirm('Delete this event?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script>
    // You could add more interactivity here
    console.log("Church Management System loaded.");
</script>

</body>
</html>