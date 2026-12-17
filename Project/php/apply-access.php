
<?php

session_start();

$job_id = filter_input(INPUT_GET, "job_id", FILTER_VALIDATE_INT);

if (!$job_id || $job_id < 1) {
    header("Location: ../pages/jobs.html");
    exit();
}

if (isset($_SESSION["user_id"])) {
    header("Location: ../pages/apply-job.html?job_id=" . $job_id);
    exit();
}

header("Location: ../pages/login.html?job_id=" . $job_id);
exit();

?>
