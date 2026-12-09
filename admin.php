<?php

session_start();


function test_input($data) {
    if (!is_string($data)) {
        return "";
    }

    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}


$errors = [];

$user_id = $_SESSION["user_id"] ?? "";
$username = test_input($_SESSION["username"] ?? "");
$role = test_input($_SESSION["role"] ?? "");

$method = $_SERVER["REQUEST_METHOD"];


// Validate request method
if ($method !== "GET" && $method !== "HEAD") {
    http_response_code(405);
    header("Allow: GET, HEAD");
    exit("Invalid request method.");
}

// Validate login
if ($user_id === "") {
    header("Location: login.php");
    exit();
}

// Validate user ID
if (filter_var(
    $user_id,
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
) === false) {
    $errors["user_id"] = "Invalid user ID.";
}

// Validate username
if ($username === "") {
    $errors["username"] = "Username is required.";
} elseif (!preg_match("/^[a-zA-Z0-9_ ]+$/", $username)) {
    $errors["username"] = "Invalid username format.";
}

// Validate administrator role
if ($role === "") {
    $errors["role"] = "User role is required.";
} elseif ($role !== "admin") {
    $errors["role"] = "Only administrators can access this page.";
}


// STEP 4: RESULT

if (count($errors) > 0) {

    http_response_code(403);

    echo "<h2>Access Denied</h2>";

    foreach ($errors as $error) {
        echo "<p style='color:red;'>";
        echo htmlspecialchars($error);
        echo "</p>";
    }

    exit();
}

// STEP 5: CONNECT TO THE DATABASE
require_once "config.php";

// Return the number of rows matching a SQL COUNT query.
function get_count($conn, $sql) {
    $result = $conn->query($sql);

    if ($result === false) {
        error_log($conn->error);
        http_response_code(500);
        exit("Unable to load dashboard data.");
    }

    $row = $result->fetch_assoc();
    $result->free();
    return (int) $row["total"];
}

// STEP 6: GET DASHBOARD DATA
$memberCount = get_count($conn,
    "SELECT COUNT(*) AS total FROM members WHERE status = 'Pending'");

$reportCount = get_count($conn,
    "SELECT COUNT(*) AS total FROM reports WHERE status = 'Pending review'");

$issueCount = get_count($conn,
    "SELECT COUNT(*) AS total FROM issues WHERE status != 'Resolved'");

$publishedEvents = get_count($conn,
    "SELECT COUNT(*) AS total FROM `events` WHERE status = 'Published'");

$activeServices = get_count($conn,
    "SELECT COUNT(*) AS total FROM services WHERE status = 'Active'");

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin overview | NeighbourNest</title>

    <link rel="stylesheet" href="shorme.css">

</head>

<body data-page="admin" data-module="SHORME">

<div class="app-shell">

    <p class="demo-notice">
        Database-connected dashboard · SHORME module
    </p>

    <header class="topbar">

        <a class="brand" href="index.html">
            Neighbour<span>Nest</span>
        </a>

        <span class="community">
            Greenview Community
        </span>

        <span class="user">
            <?php echo htmlspecialchars($username); ?>
        </span>

    </header>

    <div class="layout">

        <aside class="sidebar">

            <nav aria-label="Main navigation">

                <a class="nav-link active"
                   href="admin.php"
                   aria-current="page">
                    Overview
                </a>

                <a class="nav-link" href="members.html">
                    Memberships
                </a>

                <a class="nav-link" href="moderation.html">
                    Moderation
                </a>

                <a class="nav-link" href="content.html">
                    Events &amp; services
                </a>

            </nav>

            <div class="sidebar-bottom">

                <span>Greenview, Dhaka</span>

                <a href="index.html">Module home</a>

            </div>

        </aside>

        <main class="main">

            <header class="page-title">

                <h1>Community overview</h1>

                <p class="muted">
                    Your dashboard for keeping the
                    neighbourhood connected.
                </p>

            </header>

            <div class="cards three">

                <section class="panel compact">

                    <div class="stat" id="memberCount"><?php echo $memberCount; ?></div>

                    <p class="muted">
                        Pending memberships
                    </p>

                </section>

                <section class="panel compact">

                    <div class="stat" id="reportCount"><?php echo $reportCount; ?></div>

                    <p class="muted">
                        Flagged posts
                    </p>

                </section>

                <section class="panel compact">

                    <div class="stat" id="issueCount"><?php echo $issueCount; ?></div>

                    <p class="muted">
                        Unresolved issues
                    </p>

                </section>

            </div>

            <div class="cards admin-cards">

                <section class="panel">

                    <h2>Today's priorities</h2>

                    <p>
                        Review membership requests,
                        check flagged posts and
                        update local issues.
                    </p>

                    <a class="btn small" href="members.html">
                        Review memberships
                    </a>

                </section>

                <section class="panel">

                    <h2>Community content</h2>

                    <p id="contentSummary">
                        <?php echo $publishedEvents; ?> upcoming events ·
                        <?php echo $activeServices; ?> active service listings
                    </p>

                    <a class="btn small" href="content.html">
                        Manage content
                    </a>

                </section>

            </div>

        </main>

    </div>

</div>

<div id="toast"
     class="toast"
     role="status"
     aria-live="polite"
     hidden>
</div>

</body>
</html>
