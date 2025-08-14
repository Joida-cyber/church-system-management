<?php
session_start();
include 'db.php';
$host = "localhost"; // or 127.0.0.1
$username = "root";   // your DB username
$password = "";       // your DB password
$db_name = "church_db";

$dbcon = new mysqli($host, $username, $password, $db_name);
$query = "SELECT id FROM contact ";
    $result = mysqli_query($dbcon,$query);
	  $row = @mysqli_num_rows($result);
	

// ===== 4) FETCH COUNTS =====
//$membersCount = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Church Management System - Dashboard</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; display: flex; background: #f4f4f4; }
        .sidebar { width: 200px; background: #2c3e50; color: white; height: 100vh; overflow-y: auto; padding: 20px; }
        .sidebar h2 { font-size: 18px; margin-bottom: 10px; }
        .sidebar a { display: block; color: white; padding: 8px; text-decoration: none; margin: 4px 0; }
        .sidebar a:hover { background: #34495e; }
        .content { flex: 1; padding: 20px; }
        h1 { margin-top: 0; }
        .cards { display: flex; gap: 20px; flex-wrap: wrap;}
        .card { background: white; padding: 20px; border-radius: 6px; flex: 1; min-width: 200px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-radius: 20px; }
        .card h3 { margin: 0 0 10px 0; }
        .card p { font-size: 24px; font-weight: bold; color: #2c3e50; }
        .img8 { width: 60px; height: 60px; border-radius: 50%; }
        .user-info { display: flex; align-items: center; margin-bottom: 20px;float: right; margin-top: -60px; }
        .user-info span { margin-right: 10px; font-weight: bold; }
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
    <a href="#" style="background:#16a085;">Dashboard</a>
</div>

<div class="content">
    <h1>Dashboard - <span style="color:#16a085";>Glorious Star Assemblies Of God</span></h1>
    <div class="user-info">
          <span>Pastor John</span>
          <img id="img8" src="http://localhost/Church/aac.png" height="60px"  alt="User" />
        </div>

    <div class="cards">
        <div class="card">
            <h3>Total Members</h3>
           
            <p>
            <?php
            $membersCount = $dbcon->query("SELECT COUNT(*) FROM members")->fetch_row()[0];
            echo $membersCount; 
            ?></p>
        </div>
        <div class="card">
            <h3>Total Events</h3>
            <p>
            <?php
            $eventsCount = $dbcon->query("SELECT COUNT(*) FROM events")->fetch_row()[0];
            echo $eventsCount;
            ?></p>
        </div>
        <div class="card">
            <h3>Total Offerings</h3>
            <p>
               <?php
            // Calculate total offerings sum
            $offeringsSumResult = $dbcon->query("SELECT SUM(amount) FROM offerings");
            $offeringsSum = $offeringsSumResult ? $offeringsSumResult->fetch_row()[0] : 0;
            echo 'Ghc' . number_format($offeringsSum, 2);
            ?></p>
        </div>
    </div>
</div>

<script>
    console.log("Dashboard loaded successfully.");
</script>

</body>
</html>

