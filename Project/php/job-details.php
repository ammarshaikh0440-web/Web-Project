
<?php

session_start();

require_once "connection.php";

$job_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$job_id || $job_id < 1) {
    die("Invalid Job ID. <a href='../pages/jobs.html'>Back to Jobs</a>");
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM jobs WHERE id = ? AND status = 'active'"
);

if (!$stmt) {
    die("Something went wrong. Please try again.");
}

mysqli_stmt_bind_param($stmt, "i", $job_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$job = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);

function safe($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

if (!$job) {
    die("Job not found. <a href='../pages/jobs.html'>Back to Jobs</a>");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo safe($job["title"]); ?> - JobFinder</title>

    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/jobs.css">
    <script src="../js/script.js" defer></script>
</head>

<body>

    <header>
        <h1>JobFinder</h1>

        <nav>
            <a href="../index.html">Home</a> |
            <a href="../pages/jobs.html">Find Jobs</a> |
            <a href="../pages/companies.html">Companies</a> |
            <a href="../pages/about.html">About Us</a> |
            <a href="../pages/contact.html">Contact Us</a> |

            <?php if (isset($_SESSION["user_id"])) { ?>

                <a href="../seeker/dashboard.php">Dashboard</a> |
                <a href="logout.php">Logout</a>

            <?php } else { ?>

                <a href="../pages/login.html">Login</a> |
                <a href="../pages/register.html">Register</a>

            <?php } ?>

        </nav>
    </header>

    <main class="listing-page">

        <h2>Job Details</h2>

        <section class="job-card">

            <h2><?php echo safe($job["title"]); ?></h2>

            <p>
                <strong>Company:</strong>
                <?php echo safe($job["company_name"]); ?>
            </p>

            <p>
                <strong>Location:</strong>
                <?php echo safe($job["location"]); ?>
            </p>

            <p>
                <strong>Job Type:</strong>
                <?php echo safe($job["job_type"]); ?>
            </p>

            <p>
                <strong>Salary:</strong>

                <?php
                if ($job["salary_min"] !== null && $job["salary_max"] !== null) {
                    echo "Rs. " . number_format((float)$job["salary_min"]) .
                         " - " . number_format((float)$job["salary_max"]);
                } else {
                    echo "Not specified";
                }
                ?>
            </p>

            <h3>Job Description</h3>

            <p>
                <?php echo nl2br(safe($job["description"])); ?>
            </p>

            <h3>Requirements</h3>

            <p>
                <?php
                echo !empty($job["requirements"])
                    ? nl2br(safe($job["requirements"]))
                    : "Not specified";
                ?>
            </p>

            <h3>Responsibilities</h3>

            <p>
                <?php
                echo !empty($job["responsibilities"])
                    ? nl2br(safe($job["responsibilities"]))
                    : "Not specified";
                ?>
            </p>

            <a href="apply-access.php?job_id=<?php echo (int)$job["id"]; ?>"
               class="apply-button">
                Apply Now
            </a>

            <p>
                <a href="../pages/jobs.html">Back to Jobs</a>
            </p>

        </section>

    </main>

    <footer>
        <p>Copyright &copy; 2026 JobFinder. All Rights Reserved.</p>
    </footer>

</body>

</html>
