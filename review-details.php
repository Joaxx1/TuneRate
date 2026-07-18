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

$stmt = mysqli_prepare($conn, "
    SELECT reviews.id AS review_id,
           reviews.score,
           reviews.review_text,
           reviews.created_at,
           songs.id AS song_id,
           songs.title,
           songs.artist,
           songs.release_date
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

$stars = str_repeat("\u{2605}", $row["score"]) . str_repeat("\u{2606}", 5 - $row["score"]);
$releaseDate = $row["release_date"] ? date("F j, Y", strtotime($row["release_date"])) : "Unknown";
$reviewedAt  = date("F j, Y \a\\t g:i A", strtotime($row["created_at"]));

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuneRate &mdash; <?php echo htmlspecialchars($row["title"]); ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app-shell">

    <a class="btn btn-outline btn-sm back-btn" href="dashboard.php">&larr; Back to Dashboard</a>

    <div class="page-head">
        <div class="eyebrow">Review details</div>
    </div>

    <div class="panel details-grid">

        <div>
            <div class="details-cover" style="--cover-bg: linear-gradient(150deg, var(--gold), var(--shelf-wood-2));">
                <div class="sleeve-title"><?php echo htmlspecialchars($row["title"]); ?></div>
            </div>
        </div>

        <div>
            <div class="details-song-title"><?php echo htmlspecialchars($row["title"]); ?></div>
            <div class="details-artist"><?php echo htmlspecialchars($row["artist"]); ?> &middot; released <?php echo $releaseDate; ?></div>

            <div class="stat-row">
                <div class="stat">
                    <div class="stat-label">Rating</div>
                    <div class="stat-value"><?php echo $stars; ?> (<?php echo (int) $row["score"]; ?>/5)</div>
                </div>
                <div class="stat">
                    <div class="stat-label">Reviewed on</div>
                    <div class="stat-value" style="font-size:0.95rem;"><?php echo $reviewedAt; ?></div>
                </div>
            </div>

            <div class="section-label">Your comment</div>
            <div class="details-review-text"><?php echo nl2br(htmlspecialchars($row["review_text"])); ?></div>

            <div class="details-actions">
                <a class="btn btn-outline" href="edit-review.php?id=<?php echo $row['review_id']; ?>">Edit</a>
                <a class="btn btn-coral js-confirm-delete"
                   href="delete-review.php?id=<?php echo $row['review_id']; ?>"
                   data-message="Delete this review? This can't be undone.">Delete</a>
            </div>
        </div>

    </div>

</div>

<!-- Themed confirm modal (replaces window.confirm()) -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-panel">
        <div class="confirm-eyebrow">Delete review</div>
        <p class="confirm-message" id="confirmMessage">Delete this review? This can't be undone.</p>
        <div class="confirm-actions">
            <button type="button" class="btn btn-outline btn-sm" id="confirmCancel">Cancel</button>
            <button type="button" class="btn btn-coral btn-sm" id="confirmDelete">Delete</button>
        </div>
    </div>
</div>

<script src="assets/confirm-modal.js"></script>

</body>
</html>
