<?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'alumni') {
    header("Location: login.php");
    exit();
}
?>