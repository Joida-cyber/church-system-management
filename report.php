<?php
$servername = "localhost";  // Change if needed
$username = "root";         // Your DB username
$password = "";             // Your DB password
$dbname = "church_db";  // Your DB name

$conn = new mysqli($servername, $username, $password, $dbname);
$total_members = 0;
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== 4) FETCH REPORT DATA =====
$total_members_result = $conn->query("SELECT COUNT(*) FROM members");
$total_members_row = $total_members_result ? $total_members_result->fetch_row() : [0];
$total_members = $total_members_row[0];

$total_offerings_result = $conn->query("SELECT COALESCE(SUM(amount), 0) FROM offerings");
$total_offerings_row = $total_offerings_result ? $total_offerings_result->fetch_row() : [0];
$total_offerings = $total_offerings_row[0];

$total_tithing_result = $conn->query("SELECT COALESCE(SUM(amount), 0) FROM tithing");
$total_tithing_row = $total_tithing_result ? $total_tithing_result->fetch_row() : [0];
$total_tithing = $total_tithing_row[0];

$latest_offerings_result = $conn->query("SELECT * FROM offerings ORDER BY date_given DESC LIMIT 5");
$latest_offerings = [];
if ($latest_offerings_result) {
    while ($row = $latest_offerings_result->fetch_assoc()) {
        $latest_offerings[] = $row;
    }
}

$latest_tithing_result = $conn->query("SELECT * FROM tithing ORDER BY date_given DESC LIMIT 5");
$latest_tithing = [];
if ($latest_tithing_result) {
    while ($row = $latest_tithing_result->fetch_assoc()) {
        $latest_tithing[] = $row;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Church Management System - Reports</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f4f4; display: flex; }
        .sidebar { width: 200px; background: #2c3e50; color: white; height: 123vh; padding: 20px; }
        .sidebar a { display: block; color: white; padding: 8px; margin: 4px 0; text-decoration: none; }
        .sidebar a:hover { background: #34495e; }
        .content { flex: 1; padding: 20px; }
        h1 { margin-top: 0; }
        .card { background: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .card h2 { margin: 0; font-size: 1.2em; }
        .card p { font-size: 1.4em; font-weight: bold; color: #27ae60; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 20px; }
        table th, table td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        table th { background: #2980b9; color: white; }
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
    <a href="#" style="background:#16a085;">Reports</a>
</div>

<div class="content">
    <h1>Reports</h1>

    <div class="card">
        <h2>Total Members</h2>
        
        <p>Total Members: <?= isset($total_members) ? $total_members : 0 ?></p>
    </div>
    <div class="card">
        <h2>Total Offerings</h2>
        <p>Ghc<?= number_format($total_offerings, 2) ?></p>
    </div>
    <div class="card">
        <h2>Total Tithing</h2>
        <p>Ghc<?= number_format($total_tithing, 2) ?></p>
    </div>

    <h2>Latest Offerings</h2>
    <table>
        <tr>
            <th>Member Name</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
        <?php foreach ($latest_offerings as $offering): ?>
        <tr>
            <td><?= htmlspecialchars($offering['giver_name']) ?></td>
            <td>Ghc<?= number_format($offering['amount'], 2) ?></td>
            <td><?= htmlspecialchars($offering['date_given']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h2>Latest Tithing</h2>
    <table>
        <tr>
            <th>Member Name</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
        <?php foreach ($latest_tithing as $tithe): ?>
        <tr>
            <td><?= htmlspecialchars($tithe['member_name']) ?></td>
            <td>Ghc<?= number_format($tithe['amount'], 2) ?></td>
            <td><?= htmlspecialchars($tithe['date_given']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js">
     
    // You could add chart display here in future using Chart.js
</script>

</body>
</html>