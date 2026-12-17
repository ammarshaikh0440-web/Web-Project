<?php

require_once "connection.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../pages/register.html");
    exit();
}

// Get form data

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";

// Check empty fields

if ($name == "" || $email == "" || $phone == "" ||
    $password == "" || $confirm_password == "") {

    header("Location: ../pages/register.html?status=empty");
    exit();
}

// Validate name

if (strlen($name) < 3) {
    header("Location: ../pages/register.html?status=name");
    exit();
}

// Validate email

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../pages/register.html?status=email");
    exit();
}

// Validate phone

if (!preg_match("/^[0-9+\-\s()]{7,20}$/", $phone)) {
    header("Location: ../pages/register.html?status=phone");
    exit();
}

// Validate password

if (strlen($password) < 8) {
    header("Location: ../pages/register.html?status=password");
    exit();
}

// Confirm password

if ($password !== $confirm_password) {
    header("Location: ../pages/register.html?status=mismatch");
    exit();
}

// Check existing email

$check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");

if (!$check) {
    header("Location: ../pages/register.html?status=error");
    exit();
}

mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);

if (mysqli_stmt_num_rows($check) > 0) {

    mysqli_stmt_close($check);

    header("Location: ../pages/register.html?status=exists");
    exit();
}

mysqli_stmt_close($check);

// Encrypt password

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Set default role

$role = "seeker";

// Insert user into database

$insert = mysqli_prepare(
    $conn,
    "INSERT INTO users (full_name, email, phone, password, role)
     VALUES (?, ?, ?, ?, ?)"
);

if (!$insert) {
    header("Location: ../pages/register.html?status=error");
    exit();
}

mysqli_stmt_bind_param(
    $insert,
    "sssss",
    $name,
    $email,
    $phone,
    $hashed_password,
    $role
);

if (mysqli_stmt_execute($insert)) {

    mysqli_stmt_close($insert);
    mysqli_close($conn);

    header("Location: ../pages/register.html?status=success");
    exit();

} else {

    mysqli_stmt_close($insert);
    mysqli_close($conn);

    header("Location: ../pages/register.html?status=error");
    exit();
}

?>
 code show error