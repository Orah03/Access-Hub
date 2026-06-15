<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>MyApp</h2>

        <a href="#">🏠 Home</a>
        <a href="#">👤 Profile</a>
        <a href="#">⚙ Settings</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <div class="topbar">
            <h1>Welcome, <?php echo $_SESSION['user']; ?> 👋</h1>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Active Sessions</h3>
                <p>1</p>
            </div>

            <div class="card">
                <h3>Account Status</h3>
                <p>Active</p>
            </div>

            <div class="card">
                <h3>Security</h3>
                <p>Protected 🔒</p>
            </div>
        </div>

    </div>
</div>