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

// Add Member
if (isset($_POST['add_member'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $phoneNumber = $conn->real_escape_string($_POST['phoneNumber']);
    $join_date = $conn->real_escape_string($_POST['joinDate']);

    $sql = "INSERT INTO members (name, phoneNumber, joinDate) 
            VALUES ('$name', '$phoneNumber', '$join_date')";

    if ($conn->query($sql) === TRUE) {
       // echo "<p style='color:green;'>Member added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
    $stmt->execute([$id]);
}
//$result = $conn->query("SELECT * FROM members ORDER BY id DESC");
$result = $conn->query("SELECT * FROM members ORDER BY id ASC"); // Changed to ASC for ascending order
?>

<!DOCTYPE html>
<html>
<head>
    <title>Church Management System - Members</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f4f4f4; }
        .sidebar { width: 200px; background: #2c3e50; color: white; height: 100vh; overflow-y: auto; padding: 20px; }
        .sidebar h2 { font-size: 18px; margin-bottom: 10px; }
        .sidebar a { display: block; color: white; padding: 8px; text-decoration: none; margin: 4px 0; }
        .sidebar a:hover { background: #34495e; }
        .content { flex: 1; padding: 20px; }
        h1 { margin-top: 0; }
        form input { width: 100%; padding: 8px; margin: 5px 0; }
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
    <a href="#" style="background:#16a085;">Members</a> 
</div>

<div class="content">
    <h1>Manage Members</h1>

    <form method="POST">
        <input type="text" name="name" placeholder="Member Name" required>
        <input type="text" name="phoneNumber" placeholder="Phone Number">
        <input type="date" name="joinDate" required>
        <button type="submit" name="add_member">Add Member</button>
    </form>

    <table>
        <tr>
            <th>Name</th>
            <th>Phone Number</th>
            <th>Join Date</th>
            <th>Action</th>
        </tr>
        <?php foreach ($result as $member): ?>
        <tr>
            <td><?= htmlspecialchars($member['name']) ?></td>
            <td><?= htmlspecialchars($member['phoneNumber']) ?></td>
            <td><?= htmlspecialchars($member['joinDate']) ?></td>
            <td><a class="delete-btn" href="?delete=<?= $member['id'] ?>" onclick="return confirm('Delete this member?')">Delete</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script>
    console.log("Members module loaded successfully.");
</script>

</body>
</html>