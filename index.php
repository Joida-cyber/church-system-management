<?php
include 'db.php';
$servername = "localhost";
$username = "root";
$password = "";


session_start();

$host = "localhost"; // or 127.0.0.1
$username = "root";   // your DB username
$password = "";       // your DB password
$db_name = "church_db";



$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Process login form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $sql = "SELECT * FROM users WHERE username = ?";
   $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            if ($row['password'] === $password) { // Plain-text check (INSECURE)
                $_SESSION['username'] = $username;
                header('Location:dashboard.php?d=dashboard');
            } else {
             echo "Invalid username or password.";
              
            }
        } else {
            echo "User not found.";
        }
        $stmt->close();
    } else {
        echo "SQL error.";
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <style>
    body {
        
        margin: 0;
        font-family: "Segoe UI", sans-serif;
        background:floralwhite;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        
    }

    .login-container {
        
        background-color: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        max-width: 400px;
        width: 90%;
        opacity: 0;
        transform: translateY(100px);
        transition: all 1s ease;
    }

    .login-container.show {
        opacity: 1;
        transform: translateY(0);
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
    }

    input[type="text"], input[type="password"] {
        width: 90%;
        padding: 12px 15px;
        margin: 10px 0 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        font-size: 16px;
    }

    input[type="submit"] {
        width: 50%;
        padding: 12px;
        background: #3a8ef0;
        color: white;
        font-size: 18px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s;
        margin-left: 90px;
    }

    input[type="submit"]:hover {
        background: #2c6dd2;
    }

    .error {
        color: red;
        margin-bottom: 15px;
        font-size: 14px;
    }
   img{
      float: right;
      padding-left: 155px;
      padding-bottom: -100px;
      height: 60px;
      
   }
  
  </style>
</head>
<body>

<div class="login-container" id="loginBox" style="background-color: aqua;">
    <img src="http://localhost/Church/aa2.png" height="100px">
    <h1>CHURCH MANAGEMENT SYSTEM (CMS)</h1><br>
    <h2>User Details</h2> 
    <form method="post" action="">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="submit" value="Login">
        
    </form>
</div>


<script>
  // Slide in on page load
  window.addEventListener("load", function () {
    document.getElementById("loginBox").classList.add("show");
  });

</script>


</body>
</html>
