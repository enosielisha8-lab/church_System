<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Church Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>Church System</h2>

    <button>Dashboardii</button>
    <a href="dashboard.php">Dashboard</a>
    <a href="members.html">Members</a>
    <a href="donations.html">Donations</a>
    <a href="services.html">Services</a>
    <a href="attendance.html">Attendance</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Welcome, <?php echo $_SESSION['user']; ?> 👋</h1>

    <div class="cards">

        <div class="card">
            <h3>Total Members</h3>
            <p id="members">0</p>
        </div>

        <div class="card">
            <h3>Total Donations</h3>
            <p id="donations">0</p>
        </div>

        <div class="card">
            <h3>Total Services</h3>
            <p id="services">0</p>
        </div>

        <div class="card">
            <h3>Total Attendance</h3>
            <p id="attendance">0</p>
        </div>

    </div>
</div>

<script>
function loadDashboard(){
    fetch("dashboard_data.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("members").innerText = data.members;
        document.getElementById("donations").innerText = data.donations;
        document.getElementById("services").innerText = data.services;
        document.getElementById("attendance").innerText = data.attendance;
    });
}

loadDashboard();
</script>

</body>
</html>