<?php
include 'config.php';
session_start();
$pageTitle = "Page Not Found";
include 'header.php';
?>
<div style="text-align:center; padding:20px 0;">
    <p>The page you're looking for doesn't exist.</p>
    <p><a href="<?= isset($_SESSION['user_id']) ? (($_SESSION['role'] === 'alumni') ? 'alumni_dashboard.php' : 'student_dashboard.php') : 'login.php' ?>">Go back to safety</a></p>
</div>
<?php include 'footer.php'; ?>
