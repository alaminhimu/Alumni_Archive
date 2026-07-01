<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];

$query = "SELECT b.id AS booking_id, b.status, s.slot_date, s.start_time, s.end_time, u.full_name AS alumni_name
          FROM bookings b
          JOIN availability_slots s ON b.slot_id = s.id
          JOIN users u ON s.alumni_id = u.id
          WHERE b.student_id = ?
          ORDER BY s.slot_date ASC, s.start_time ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$bookings = $stmt->get_result();

$pageTitle = "My Bookings";
$pageSubtitle = "Your upcoming consultancy sessions";
include 'header.php';
?>


<?php if ($bookings->num_rows === 0): ?>
    <p>You haven't booked any appointments yet.</p>
<?php endif; ?>

<?php while ($b = $bookings->fetch_assoc()): ?>
    <div class="card">
        With <strong><?= htmlspecialchars($b['alumni_name']) ?></strong><br>
        <?= htmlspecialchars($b['slot_date']) ?>, <?= htmlspecialchars($b['start_time']) ?> - <?= htmlspecialchars($b['end_time']) ?><br>
        Status: <?= htmlspecialchars($b['status']) ?>
    </div>
<?php endwhile; ?>

<?php include 'footer.php'; ?>
