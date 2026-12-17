
<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../pages/login.html");
    exit();
}

$userName = $_SESSION["full_name"];

?>

<script>
    sessionStorage.setItem("userName", <?php echo json_encode($userName); ?>);
    window.location.href = "../pages/dashboard.html";
</script>
