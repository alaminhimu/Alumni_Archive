<?php
include 'config.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'alumni') {
    header("Location: login.php");
    exit();
}
$pageTitle = "Alumni Dashboard";
$pageSubtitle = "Manage your profile, availability, and bookings";
include 'header.php';
?>


<p style="font-size:1.1rem;">Welcome back, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong>!</p>

<div class="card">
    <p><a href="alumni_profile_edit.php">Edit My Profile</a></p>
    <p><a href="alumni_availability.php">Manage Availability</a></p>
    <p><a href="alumni_projects.php">My Projects</a></p>
    <p><a href="alumni_bookings.php">View My Bookings</a></p>
</div>

<?php include 'footer.php'; ?>
