<?php

session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if (isset($_GET["error"])) {
    $error = "Invalid username or password.";
}

$notice = "";
if (isset($_GET["registered"])) {
    $notice = "Account created. Log in below.";
}
if (isset($_GET["loggedout"])) {
    $notice = "You've been logged out.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuneRate &mdash; Log in</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-shell">
    <div class="auth-card">
        <div class="auth-eyebrow">TuneRate</div>
        <h1>Welcome back</h1>
        <p class="auth-sub">Log in to spin through your reviewed tracks.</p>

        <?php if ($error != "") { ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <?php if ($notice != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($notice); ?></div>
        <?php } ?>

        <form action="login.php" method="POST">

            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-gold">Log in</button>

        </form>

        <div class="auth-foot">
            New here? <a href="register.php">Create an account</a>
        </div>
    </div>
</div>

</body>
</html>
