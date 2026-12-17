
<?php

session_start();

require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../pages/login.html");
    exit();
}

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$job_id = filter_input(INPUT_POST, "job_id", FILTER_VALIDATE_INT);

if ($email == "" || $password == "") {
    $redirect = "../pages/login.html?status=empty";

    if ($job_id && $job_id > 0) {
        $redirect .= "&job_id=" . $job_id;
    }

    header("Location: " . $redirect);
    exit();
}

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, full_name, email, password, role
     FROM users
     WHERE email = ?"
);

if (!$stmt) {
    header("Location: ../pages/login.html?status=error");
    exit();
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {

    if (password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        if ($user["role"] == "admin") {
            header("Location: ../admin/dashboard.php");
        } elseif ($job_id && $job_id > 0) {
            header("Location: ../pages/apply-job.html?job_id=" . $job_id);
        } else {
            header("Location: ../seeker/dashboard.php");
        }

        exit();
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

$redirect = "../pages/login.html?status=invalid";

if ($job_id && $job_id > 0) {
    $redirect .= "&job_id=" . $job_id;
}

header("Location: " . $redirect);
exit();

?>
