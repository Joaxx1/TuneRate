<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

include "db.php";

$userId = $_SESSION["user_id"];
$error  = "";

// Values to redisplay the form if something goes wrong
$mode        = "existing";
$songId      = "";
$newTitle    = "";
$newArtist   = "";
$newDate     = "";
$score       = "";
$reviewText  = "";
$dupReviewId = null;

function findExistingReview($conn, $userId, $songId) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM reviews WHERE user_id = ? AND song_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $userId, $songId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    return $row ? (int) $row["id"] : null;
}

function findExistingSong($conn, $title, $artist) {
    $stmt = mysqli_prepare($conn, "
        SELECT id, title, artist FROM songs
        WHERE LOWER(TRIM(title)) = LOWER(TRIM(?))
        AND LOWER(TRIM(artist)) = LOWER(TRIM(?))
        LIMIT 1
    ");
    mysqli_stmt_bind_param($stmt, "ss", $title, $artist);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mode       = isset($_POST["mode"]) ? $_POST["mode"] : "existing";
    $songId     = isset($_POST["song_id"]) ? $_POST["song_id"] : "";
    $newTitle   = trim($_POST["new_title"] ?? "");
    $newArtist  = trim($_POST["new_artist"] ?? "");
    $newDate    = trim($_POST["new_date"] ?? "");
    $score      = isset($_POST["score"]) ? (int) $_POST["score"] : 0;
    $reviewText = trim($_POST["review_text"] ?? "");

    if ($score < 1 || $score > 5) {
        $error = "Please choose a star rating.";
    }

    if ($error == "" && $mode == "new") {

        if ($newTitle == "" || $newArtist == "") {
            $error = "Please enter at least a title and artist for the new song.";
        } else {

            $dupSong = findExistingSong($conn, $newTitle, $newArtist);

            if ($dupSong) {

                $error = '"' . $dupSong["title"] . '" by ' . $dupSong["artist"] .
                         ' is already in the catalog. Please use "Pick existing" and search for it instead.';

            } else {

                $insertStmt = mysqli_prepare($conn, "
                    INSERT INTO songs (title, artist, release_date, added_by)
                    VALUES (?, ?, ?, ?)
                ");
                $releaseDate = $newDate != "" ? $newDate : null;
                mysqli_stmt_bind_param($insertStmt, "sssi", $newTitle, $newArtist, $releaseDate, $userId);

                if (mysqli_stmt_execute($insertStmt)) {
                    $songId = mysqli_insert_id($conn);
                } else {
                    $error = "Could not add the new song.";
                }
            }
        }

    } else if ($error == "" && $mode == "existing") {

        if ($songId == "") {
            $error = "Please select a song from the list.";
        }
    }

    if ($error == "" && $songId != "") {

        $dupId = findExistingReview($conn, $userId, $songId);

        if ($dupId !== null) {

            $error = "You've already reviewed this song.";
            $dupReviewId = $dupId;

        } else {

            $insertReview = mysqli_prepare($conn, "
                INSERT INTO reviews (user_id, song_id, score, review_text)
                VALUES (?, ?, ?, ?)
            ");
            mysqli_stmt_bind_param($insertReview, "iiis", $userId, $songId, $score, $reviewText);

            if (mysqli_stmt_execute($insertReview)) {
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Could not save the review.";
            }
        }
    }
}

$songsResult = mysqli_query($conn, "SELECT id, title, artist, release_date FROM songs ORDER BY title ASC");
$allSongs = array();
while ($s = mysqli_fetch_assoc($songsResult)) {
    $allSongs[] = array(
        "id"     => (int) $s["id"],
        "title"  => $s["title"],
        "artist" => $s["artist"],
    );
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuneRate &mdash; Add Review</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="app-shell">

    <a class="btn btn-outline btn-sm back-btn" href="dashboard.php">&larr; Back to Dashboard</a>

    <div class="page-head">
        <div class="eyebrow">New entry</div>
        <h1>Add a review</h1>
    </div>

    <?php if ($error != "") { ?>
        <div class="alert">
            <?php echo htmlspecialchars($error); ?>
            <?php if ($dupReviewId !== null) { ?>
                &mdash;
                <a href="review-details.php?id=<?php echo $dupReviewId; ?>">view</a>,
                <a href="edit-review.php?id=<?php echo $dupReviewId; ?>">edit</a>
                or
                <a class="js-confirm-delete" href="delete-review.php?id=<?php echo $dupReviewId; ?>"
                   data-message="Delete this review? This can't be undone.">delete</a>
                it.
            <?php } ?>
        </div>
    <?php } ?>

    <div class="panel">

        <form method="POST" id="reviewForm">

            <div class="section-label">1. Choose a song</div>

            <div class="picker-toggle">
                <button type="button" class="picker-btn <?php echo $mode == 'existing' ? 'is-active' : ''; ?>" data-pane="pane-existing">Pick existing</button>
                <button type="button" class="picker-btn <?php echo $mode == 'new' ? 'is-active' : ''; ?>" data-pane="pane-new">Add new song</button>
            </div>

            <input type="hidden" name="mode" id="modeField" value="<?php echo htmlspecialchars($mode); ?>">

            <div class="picker-pane <?php echo $mode == 'existing' ? 'is-active' : ''; ?>" id="pane-existing">
                <div class="field song-picker-search">
                    <label for="song_search">Search songs</label>
                    <input type="text" id="song_search" placeholder="Search by title or artist&hellip;">
                </div>

                <div class="song-results" id="songResults"></div>

                <div class="song-pagination">
                    <button type="button" class="btn btn-outline btn-sm" id="songPrev">&larr; Prev</button>
                    <span class="song-page-info" id="songPageInfo"></span>
                    <button type="button" class="btn btn-outline btn-sm" id="songNext">Next &rarr;</button>
                </div>

                <div class="song-selected-preview" id="songSelectedPreview"></div>

                <input type="hidden" name="song_id" id="song_id_input" value="<?php echo htmlspecialchars($songId); ?>">
            </div>

            <div class="picker-pane <?php echo $mode == 'new' ? 'is-active' : ''; ?>" id="pane-new">
                <div class="field-row">
                    <div class="field">
                        <label for="new_title">Title</label>
                        <input type="text" id="new_title" name="new_title" value="<?php echo htmlspecialchars($newTitle); ?>">
                    </div>
                    <div class="field">
                        <label for="new_artist">Artist</label>
                        <input type="text" id="new_artist" name="new_artist" value="<?php echo htmlspecialchars($newArtist); ?>">
                    </div>
                </div>
                <div class="field">
                    <label for="new_date">Date released</label>
                    <input type="date" id="new_date" name="new_date" value="<?php echo htmlspecialchars($newDate); ?>">
                </div>
            </div>

            <div class="section-label">2. Your review</div>

            <div class="field">
                <label>Rating</label>
                <div class="star-rating">
                    <input type="radio" id="star5" name="score" value="5" <?php echo $score == 5 ? "checked" : ""; ?>><label for="star5" title="5 stars"></label>
                    <input type="radio" id="star4" name="score" value="4" <?php echo $score == 4 ? "checked" : ""; ?>><label for="star4" title="4 stars"></label>
                    <input type="radio" id="star3" name="score" value="3" <?php echo $score == 3 ? "checked" : ""; ?>><label for="star3" title="3 stars"></label>
                    <input type="radio" id="star2" name="score" value="2" <?php echo $score == 2 ? "checked" : ""; ?>><label for="star2" title="2 stars"></label>
                    <input type="radio" id="star1" name="score" value="1" <?php echo $score == 1 ? "checked" : ""; ?>><label for="star1" title="1 star"></label>
                </div>
            </div>

            <div class="field">
                <label for="review_text">Comment</label>
                <textarea id="review_text" name="review_text" rows="5"><?php echo htmlspecialchars($reviewText); ?></textarea>
            </div>

            <button type="submit" class="btn btn-gold">Save Review</button>

        </form>

    </div>

</div>

<!-- replacement for window.confirm() -->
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

<script>
    (function () {
        var buttons = document.querySelectorAll(".picker-btn");
        var modeField = document.getElementById("modeField");
        var FADE_MS = 180;

        function switchTo(btn) {
            var current = document.querySelector(".picker-pane.is-active");
            var next = document.getElementById(btn.getAttribute("data-pane"));
            if (!next || current === next) return;

            buttons.forEach(function (b) { b.classList.remove("is-active"); });
            btn.classList.add("is-active");
            modeField.value = btn.getAttribute("data-pane") === "pane-new" ? "new" : "existing";

            if (current) {
                current.style.opacity = "0";
                current.style.transform = "translateY(6px)";
            }

            window.setTimeout(function () {
                if (current) current.classList.remove("is-active");
                next.classList.add("is-active");
                next.style.opacity = "0";
                next.style.transform = "translateY(-6px)";

                requestAnimationFrame(function () {
                    next.style.opacity = "1";
                    next.style.transform = "translateY(0)";
                });
            }, current ? FADE_MS : 0);
        }

        buttons.forEach(function (btn) {
            btn.addEventListener("click", function () { switchTo(btn); });
        });
    })();
</script>

<script>
    window.TUNERATE_SONGS = <?php echo json_encode($allSongs); ?>;
    window.TUNERATE_SELECTED_SONG_ID = <?php echo json_encode((string) $songId); ?>;
</script>
<script src="assets/song-picker.js"></script>
<script src="assets/confirm-modal.js"></script>

</body>
</html>
