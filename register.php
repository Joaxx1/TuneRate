<?php

session_start();
include "db.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
$oldUsername = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $confirm  = $_POST["confirm_password"];
    $oldUsername = $username;

    if ($username == "" || $password == "" || $confirm == "") {

        $error = "Please fill in every field.";

    } else if ($password !== $confirm) {

        $error = "Passwords do not match.";

    } else {

        // Check for a duplicate username
        $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($checkStmt, "s", $username);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {

            $error = "That username is already taken.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($insertStmt, "ss", $username, $hashedPassword);

            if (mysqli_stmt_execute($insertStmt)) {
                header("Location: index.php?registered=1");
                exit();
            } else {
                $error = "Could not create your account. Please try again.";
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuneRate &mdash; Register</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-shell">
    <div class="auth-card">
        <div class="auth-eyebrow">TuneRate</div>
        <h1>Create an account</h1>
        <p class="auth-sub">Start building your shelf of reviewed tracks.</p>

        <?php if ($error != "") { ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form method="POST">

            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($oldUsername); ?>" required autofocus>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="field">
                <label for="confirm_password">Confirm password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <button type="submit" class="btn btn-gold">Create account</button>

        </form>

        <div class="auth-foot">
            Already have an account? <a href="index.php">Log in</a>
        </div>
    </div>
</div>

</body>
</html>
