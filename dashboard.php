<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$userId = $_SESSION["user_id"];
$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";

if ($search !== "") {
    $like = "%" . $search . "%";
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
        WHERE reviews.user_id = ?
        AND (songs.title LIKE ? OR songs.artist LIKE ? OR reviews.review_text LIKE ?)
        ORDER BY reviews.created_at DESC
    ");
    mysqli_stmt_bind_param($stmt, "isss", $userId, $like, $like, $like);
} else {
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
        WHERE reviews.user_id = ?
        ORDER BY reviews.created_at DESC
    ");
    mysqli_stmt_bind_param($stmt, "i", $userId);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$reviews = array();
while ($row = mysqli_fetch_assoc($result)) {
    $reviews[] = array(
        "review_id"    => (int) $row["review_id"],
        "song_id"      => (int) $row["song_id"],
        "title"        => $row["title"],
        "artist"       => $row["artist"],
        "score"        => (int) $row["score"],
        "review_text"  => $row["review_text"],
        "created_at"   => $row["created_at"],
    );
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuneRate &mdash; Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app-shell">

    <div class="app-topbar">
        <div class="brand">TuneRate <small>Your shelf</small></div>
        <div class="app-nav">
            <span>Hi, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
            <a href="logout.php" class="btn btn-outline btn-sm">Log out</a>
        </div>
    </div>

    <div class="dash-toolbar">
        <form class="search-form" method="GET">
            <input type="search" name="search" placeholder="Search by song, artist, or review&hellip;"
                   value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-outline btn-sm">Search</button>
            <?php if ($search !== "") { ?>
                <a href="dashboard.php" class="btn-clear-search" title="Clear search" aria-label="Clear search">&#8635;</a>
            <?php } ?>
        </form>
    </div>

    <?php if (count($reviews) === 0) { ?>

        <div class="empty-state panel">
            <div class="eyebrow">Empty shelf</div>
            <?php if ($search !== "") { ?>
                <p>No reviews match &ldquo;<?php echo htmlspecialchars($search); ?>&rdquo;.</p>
                <p><a href="dashboard.php">Clear search</a></p>
            <?php } else { ?>
                <p>You haven&rsquo;t reviewed anything yet. Start your collection below.</p>
            <?php } ?>
        </div>

    <?php } else { ?>

        <div class="shelf-wrap">

            <button type="button" class="shelf-arrow prev" id="shelfPrev" aria-label="Previous records">&larr;</button>

            <div class="shelf-viewport">
                <div class="shelf-pages" id="shelfPages"></div>
                <div class="shelf-plank"></div>
            </div>

            <button type="button" class="shelf-arrow next" id="shelfNext" aria-label="Next records">&rarr;</button>

        </div>

    <?php } ?>

    <div style="text-align:center; margin-top: 2.4rem;">
        <a href="add-review.php" class="btn btn-gold">+ Add Review</a>
    </div>

</div>

<!-- Zoom / flip overlay -->
<div class="shelf-overlay" id="shelfOverlay">
    <button type="button" class="overlay-close" id="overlayClose" aria-label="Close">&times;</button>
    <div class="zoom-stage">
        <div class="zoom-card" id="zoomCard"></div>
    </div>
</div>

<div class="flip-bubble" id="flipBubble">Flip</div>

<script>
    window.TUNERATE_REVIEWS = <?php echo json_encode($reviews); ?>;
</script>
<script src="assets/dashboard.js"></script>

</body>
</html>
