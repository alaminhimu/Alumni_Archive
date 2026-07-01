<!DOCTYPE html>
<html>
<head>
    <title>Alumni Archive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <span class="brand">Alumni Archive</span>
    <div>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'alumni'): ?>
            <a href="alumni_dashboard.php">Dashboard</a>
            <a href="alumni_profile_edit.php">Edit Profile</a>
            <a href="alumni_availability.php">Availability</a>
            <a href="alumni_projects.php">Projects</a>
            <a href="alumni_bookings.php">Bookings</a>
            <a href="logout.php">Logout</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
            <a href="student_dashboard.php">Dashboard</a>
            <a href="browse_alumni.php">Browse Alumni</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</div>
<?php if (isset($pageTitle)): ?>
<div class="page-banner">
    <h2><?= htmlspecialchars($pageTitle) ?></h2>
    <?php if (isset($pageSubtitle)): ?><p><?= htmlspecialchars($pageSubtitle) ?></p><?php endif; ?>
</div>
<?php endif; ?>
<div class="container">
