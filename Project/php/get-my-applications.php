
<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please login first."]);
    exit();
}

require_once "connection.php";

$user_id = $_SESSION["user_id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        jobs.title,
        jobs.company_name,
        applications.applied_at,
        applications.status
     FROM applications
     INNER JOIN jobs
        ON applications.job_id = jobs.id
     WHERE applications.user_id = ?
     ORDER BY applications.applied_at DESC"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "Unable to retrieve applications."]);
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$applications = [];

while ($row = mysqli_fetch_assoc($result)) {
    $row["applied_at"] = date(
        "d M Y",
        strtotime($row["applied_at"])
    );

    $applications[] = $row;
}

echo json_encode($applications);

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
