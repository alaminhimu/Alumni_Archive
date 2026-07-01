<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}
$pageTitle = "Student Dashboard";
$pageSubtitle = "Find and book time with alumni mentors";
include 'header.php';
?>


<p style="font-size:1.1rem;">Welcome back, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>!</p>

<div class="card">
    <p><a href="browse_alumni.php">Browse Alumni</a></p>
    <p><a href="my_bookings.php">My Bookings</a></p>
</div>

<?php include 'footer.php'; ?>
