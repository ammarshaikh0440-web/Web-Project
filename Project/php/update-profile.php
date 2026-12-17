
<?php
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please login first."
    ]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit();
}

require_once "connection.php";

$user_id = $_SESSION["user_id"];

$full_name = trim($_POST["full_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$education = trim($_POST["education"] ?? "");
$skills = trim($_POST["skills"] ?? "");
$experience = trim($_POST["experience"] ?? "");
$bio = trim($_POST["bio"] ?? "");

/* Validation */

if ($full_name === "" || $email === "" || $phone === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Name, email and phone are required."
    ]);
    exit();
}

if (
    strlen($full_name) > 100 ||
    strlen($email) > 150 ||
    strlen($phone) > 20 ||
    strlen($education) > 150 ||
    strlen($experience) > 100 ||
    strlen($skills) > 5000 ||
    strlen($bio) > 5000
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "One or more fields exceed the allowed length."
    ]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);
    exit();
}

/* Start transaction */

mysqli_begin_transaction($conn);

/* Update users table */

$sql = "UPDATE users
        SET full_name = ?, email = ?, phone = ?
        WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    mysqli_rollback($conn);
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Database error."
    ]);
    mysqli_close($conn);
    exit();
}

mysqli_stmt_bind_param(
    $stmt,
    "sssi",
    $full_name,
    $email,
    $phone,
    $user_id
);

if (!mysqli_stmt_execute($stmt)) {

    $error_code = mysqli_stmt_errno($stmt);

    mysqli_stmt_close($stmt);
    mysqli_rollback($conn);

    if ($error_code == 1062) {
        http_response_code(409);
        echo json_encode([
            "success" => false,
            "message" => "This email is already registered."
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to update account information."
        ]);
    }

    mysqli_close($conn);
    exit();
}

mysqli_stmt_close($stmt);

/* Insert or update seeker_profiles table */

$sql = "INSERT INTO seeker_profiles
        (user_id, education, skills, experience, bio)
        VALUES (?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            education = VALUES(education),
            skills = VALUES(skills),
            experience = VALUES(experience),
            bio = VALUES(bio)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    mysqli_rollback($conn);
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to prepare profile update."
    ]);
    mysqli_close($conn);
    exit();
}

mysqli_stmt_bind_param(
    $stmt,
    "issss",
    $user_id,
    $education,
    $skills,
    $experience,
    $bio
);

if (!mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_rollback($conn);

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to save profile information."
    ]);

    mysqli_close($conn);
    exit();
}

mysqli_stmt_close($stmt);

/* Commit both changes */

if (!mysqli_commit($conn)) {

    mysqli_rollback($conn);

    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to complete profile update."
    ]);

    mysqli_close($conn);
    exit();
}

/* Update session information */

$_SESSION["full_name"] = $full_name;
$_SESSION["email"] = $email;

echo json_encode([
    "success" => true,
    "message" => "Profile updated successfully.",
    "full_name" => $full_name
]);

mysqli_close($conn);
?>
