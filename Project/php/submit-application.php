<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    $jobId = (int)($_POST["job_id"] ?? 0);
    header("Location: ../pages/login.html?job_id=" . $jobId);
    exit();
}

require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/jobs.html");
    exit();
}

$userId = (int)$_SESSION["user_id"];
$jobId = filter_input(INPUT_POST, "job_id", FILTER_VALIDATE_INT);
$coverLetter = trim($_POST["cover_letter"] ?? "");

if (!$jobId || $jobId < 1 || strlen($coverLetter) < 30 || strlen($coverLetter) > 3000) {
    header("Location: ../pages/apply-job.html?job_id=" . (int)$jobId . "&status=invalid");
    exit();
}

/* Check that the selected job exists and is active. */

$jobStmt = mysqli_prepare($conn, "SELECT id FROM jobs WHERE id = ? AND status = 'active'");

if (!$jobStmt) {
    die("Unable to check the selected job.");
}

mysqli_stmt_bind_param($jobStmt, "i", $jobId);
mysqli_stmt_execute($jobStmt);
$jobResult = mysqli_stmt_get_result($jobStmt);
$job = mysqli_fetch_assoc($jobResult);
mysqli_stmt_close($jobStmt);

if (!$job) {
    mysqli_close($conn);
    header("Location: ../pages/jobs.html?status=job-unavailable");
    exit();
}

/* Prevent the same user from applying to the same job twice. */

$checkStmt = mysqli_prepare($conn, "SELECT id FROM applications WHERE user_id = ? AND job_id = ?");

if (!$checkStmt) {
    die("Unable to check your application.");
}

mysqli_stmt_bind_param($checkStmt, "ii", $userId, $jobId);
mysqli_stmt_execute($checkStmt);
$checkResult = mysqli_stmt_get_result($checkStmt);
$alreadyApplied = mysqli_fetch_assoc($checkResult);
mysqli_stmt_close($checkStmt);

if ($alreadyApplied) {
    mysqli_close($conn);
    header("Location: ../pages/dashboard.html?application=already-submitted");
    exit();
}

/* Save the application in the applications table. */

$insertStmt = mysqli_prepare(
    $conn,
    "INSERT INTO applications (user_id, job_id, cover_letter) VALUES (?, ?, ?)"
);

if (!$insertStmt) {
    die("Unable to prepare your application.");
}

mysqli_stmt_bind_param($insertStmt, "iis", $userId, $jobId, $coverLetter);

if (mysqli_stmt_execute($insertStmt)) {
    mysqli_stmt_close($insertStmt);
    mysqli_close($conn);

    header("Location: ../pages/dashboard.html?application=submitted");
    exit();
}

$errorNumber = mysqli_errno($conn);

mysqli_stmt_close($insertStmt);
mysqli_close($conn);

if ($errorNumber == 1062) {
    header("Location: ../pages/dashboard.html?application=already-submitted");
    exit();
}

header("Location: ../pages/apply-job.html?job_id=" . $jobId . "&status=error");
exit();

?>
