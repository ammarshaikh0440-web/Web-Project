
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

$sql = "SELECT
            users.full_name,
            users.email,
            users.phone,
            seeker_profiles.education,
            seeker_profiles.skills,
            seeker_profiles.experience,
            seeker_profiles.bio
        FROM users
        LEFT JOIN seeker_profiles
        ON users.id = seeker_profiles.user_id
        WHERE users.id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(["error" => "Database query failed."]);
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$profile = mysqli_fetch_assoc($result);

if ($profile) {
    echo json_encode($profile);
} else {
    http_response_code(404);
    echo json_encode(["error" => "Profile not found."]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
