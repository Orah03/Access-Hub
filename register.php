<?php include "db.php"; ?>

<?php
if (isset($_POST['register'])) {
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname, email, password)
            VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql)) {
        header("Location: login.php");
    } else {
        $error = "Email already exists";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="left">
    <h1>Create Account</h1>
    <p>Join the platform in seconds.</p>
</div>

<div class="right">
    <div class="form-box">
        <h2>Register</h2>

        <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="register">Create Account</button>
        </form>

        <a href="login.php">Already have an account?</a>
    </div>
</div>