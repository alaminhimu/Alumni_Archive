<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'alumni') {
    header("Location: login.php");
    exit();
}

$alumni_id = $_SESSION['user_id'];

$query = "SELECT s.slot_date, s.start_time, s.end_time, u.full_name AS student_name, u.email AS student_email
          FROM bookings b
          JOIN availability_slots s ON b.slot_id = s.id
          JOIN users u ON b.student_id = u.id
          WHERE s.alumni_id = ? AND b.status = 'confirmed'
          ORDER BY s.slot_date ASC, s.start_time ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$bookings = $stmt->get_result();

$pageTitle = "Your Bookings";
$pageSubtitle = "Students who've booked a session with you";
include 'header.php';
?>


<?php if ($bookings->num_rows === 0): ?>
    <p>No bookings yet.</p>
<?php endif; ?>

<?php while ($b = $bookings->fetch_assoc()): ?>
    <div class="card">
        <strong><?= htmlspecialchars($b['student_name']) ?></strong> (<?= htmlspecialchars($b['student_email']) ?>)<br>
        <?= htmlspecialchars($b['slot_date']) ?>, <?= htmlspecialchars($b['start_time']) ?> - <?= htmlspecialchars($b['end_time']) ?>
    </div>
<?php endwhile; ?>

<?php include 'footer.php'; ?>
