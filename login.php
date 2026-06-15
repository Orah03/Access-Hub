<?php include "db.php"; session_start(); ?>

<?php
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['fullname'];
            header("Location: dashboard.php");
        } else {
            $error = "Wrong password";
        }
    } else {
        $error = "User not found";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="left">
    <h1>Welcome Back</h1>
    <p>Login to continue accessing your account.</p>
</div>

<div class="right">
    <div class="form-box">
        <h2>Login</h2>

        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>

        <a href="register.php">Create account</a>
    </div>
</div>