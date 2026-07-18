<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$userId = $_SESSION["user_id"];

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

$id = (int) $_GET["id"];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $score      = (int) $_POST["score"];
    $reviewText = trim($_POST["review_text"]);

    if ($score < 1 || $score > 5) {
        $error = "Please choose a star rating.";
    } else {
        $update = mysqli_prepare($conn, "
            UPDATE reviews
            SET score = ?, review_text = ?
            WHERE id = ? AND user_id = ?
        ");
        mysqli_stmt_bind_param($update, "isii", $score, $reviewText, $id, $userId);
        mysqli_stmt_execute($update);

        header("Location: review-details.php?id=$id");
        exit();
    }
}

$stmt = mysqli_prepare($conn, "
    SELECT reviews.score,
           reviews.review_text,
           songs.title,
           songs.artist
    FROM reviews
    JOIN songs ON reviews.song_id = songs.id
    WHERE reviews.id = ?
    AND reviews.user_id = ?
");
mysqli_stmt_bind_param($stmt, "ii", $id, $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Review not found.";
    echo "<br><a href='dashboard.php'>Back to Dashboard</a>";
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuneRate &mdash; Edit Review</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app-shell">

    <a class="btn btn-outline btn-sm back-btn" href="dashboard.php">&larr; Back to Dashboard</a>

    <div class="page-head">
        <div class="eyebrow">Editing</div>
        <h1><?php echo htmlspecialchars($row["title"]); ?></h1>
    </div>

    <?php if ($error != "") { ?>
        <div class="alert"><?php echo htmlspecialchars($error); ?></div>
    <?php } ?>

    <div class="panel">

        <p class="details-artist"><?php echo htmlspecialchars($row["artist"]); ?></p>

        <form method="POST">

            <div class="field">
                <label>Rating</label>
                <div class="star-rating">
                    <input type="radio" id="star5" name="score" value="5" <?php echo $row["score"] == 5 ? "checked" : ""; ?>><label for="star5" title="5 stars"></label>
                    <input type="radio" id="star4" name="score" value="4" <?php echo $row["score"] == 4 ? "checked" : ""; ?>><label for="star4" title="4 stars"></label>
                    <input type="radio" id="star3" name="score" value="3" <?php echo $row["score"] == 3 ? "checked" : ""; ?>><label for="star3" title="3 stars"></label>
                    <input type="radio" id="star2" name="score" value="2" <?php echo $row["score"] == 2 ? "checked" : ""; ?>><label for="star2" title="2 stars"></label>
                    <input type="radio" id="star1" name="score" value="1" <?php echo $row["score"] == 1 ? "checked" : ""; ?>><label for="star1" title="1 star"></label>
                </div>
            </div>

            <div class="field">
                <label for="review_text">Comment</label>
                <textarea id="review_text" name="review_text" rows="5"><?php echo htmlspecialchars($row["review_text"]); ?></textarea>
            </div>

            <button type="submit" class="btn btn-gold">Update Review</button>

        </form>

    </div>

</div>

</body>
</html>
