<?php
$servername = "localhost";  // Change if needed
$username = "root";         // Your DB username
$password = "";             // Your DB password
$dbname = "church_db";  // Your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

$total = 0; // Initialize total variable
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ===== 4) ADD OFFERING =====
$member = '';
if (isset($_POST['add_offering'])) {
    $member = trim($_POST['giver_name']);
    $amount = floatval($_POST['amount']);
    $date = $_POST['date_given'];

    if ($member != "" && $amount > 0 && $date != "") {
       // $stmt = $pdo->prepare("INSERT INTO tithing (member_name, amount, date_given) VALUES (?, ?, ?)");
       // $stmt->execute([$giver, $amount, $date]);
        $insertSQL = "INSERT INTO tithing (member_name, amount, date_given) VALUES ('" . $conn->real_escape_string($member) . "', $amount, '" . $conn->real_escape_string($date) . "')";
        $conn->query($insertSQL);
    }
}

// ===== 5) FETCH ALL OFFERINGS =====
//$offering = $pdo->query("SELECT * FROM offerings ORDER BY date_given DESC")->fetchAll(PDO::FETCH_ASSOC);
$result = $conn->query("SELECT * FROM tithing ORDER BY id ASC"); // Changed to ASC for ascending order
$tithings = $result->fetch_all(MYSQLI_ASSOC);

//===== 6) TOTAL OFFERINGS =====
$totalResult = $conn->query("SELECT COALESCE(SUM(amount), 0) AS total FROM tithing");
$totalRow = $totalResult->fetch_assoc();
$total = $totalRow['total'];
//$total = $pdo->query("SELECT COALESCE(SUM(`amount`), 0) FROM `offerings`")->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Church Management System - Tithing</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f4f4; display: flex; }
        .sidebar { width: 200px; background: #2c3e50; color: white; height: 100vh; padding: 20px; }
        .sidebar a { display: block; color: white; padding: 8px; margin: 4px 0; text-decoration: none; }
        .sidebar a:hover { background: #34495e; }
        .content { flex: 1; padding: 20px; }
        h1 { margin-top: 0; }
        form { background: white; padding: 15px; border-radius: 6px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input, button { padding: 8px; margin: 5px 0; width: 100%; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table th, table td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        table th { background: #16a085; color: white; }
        .total { margin-top: 15px; padding: 10px; background: #27ae60; color: white; font-weight: bold; border-radius: 4px; }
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
    <a href="#" style="background:#16a085;">Tithing</a>
</div>

<div class="content">
    <h1>Tithing</h1>
    
    <form id="offeringForm" method="POST">
        <label>Member's Name</label>
        <input type="text" name="giver_name" required>

        <label>Amount</label>
        <input type="number" name="amount" step="0.01" required>

        <label>Date Given</label>
        <input type="date" name="date_given" required>

        <button type="submit" name="add_offering">Add Tithing</button>
    </form>

    <table>
        <tr>
            <th>Member's Name</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
        <?php foreach ($tithings as $tithing): ?>
        <tr>
            <td><?= htmlspecialchars($tithing['member_name']) ?></td>
            <td>Ghc<?= number_format($tithing['amount'], 2) ?></td>
            <td><?= htmlspecialchars($tithing['date_given']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="tithing">Total Offerings: Ghc<?= number_format($total, 2) ?></div>
</div>

<script>
    document.getElementById("tithingForm").addEventListener("submit", function(e) {
        const amount = parseFloat(document.querySelector('input[name="amount"]').value);
        if (amount <= 0) {
            alert("Amount must be greater than zero!");
            e.preventDefault();
        }
    });
</script>

</body>
</html>