<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

$alumni_id = (int)($_GET['id'] ?? 0);
$student_id = $_SESSION['user_id'];
$error = "";
$success = "";

$stmt = $conn->prepare("SELECT u.full_name, ap.* FROM users u JOIN alumni_profiles ap ON u.id = ap.user_id WHERE u.id = ? AND u.role = 'alumni'");
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$alum = $stmt->get_result()->fetch_assoc();

if (!$alum) {
    die("Alumni not found.");
}

$stmt = $conn->prepare("SELECT * FROM projects WHERE alumni_id = ?");
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$projects = $stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['slot_id'])) {
    $slot_id = (int)$_POST['slot_id'];

    $check = $conn->prepare("SELECT is_booked FROM availability_slots WHERE id = ? AND alumni_id = ?");
    $check->bind_param("ii", $slot_id, $alumni_id);
    $check->execute();
    $slot_check = $check->get_result()->fetch_assoc();

    if (!$slot_check) {
        $error = "Slot not found.";
    } elseif ($slot_check['is_booked']) {
        $error = "Sorry, that slot was just booked by someone else.";
    } else {
        $conn->begin_transaction();
        try {
            $mark = $conn->prepare("UPDATE availability_slots SET is_booked = 1 WHERE id = ? AND is_booked = 0");
            $mark->bind_param("i", $slot_id);
            $mark->execute();

            if ($mark->affected_rows === 1) {
                $insert = $conn->prepare("INSERT INTO bookings (slot_id, student_id) VALUES (?, ?)");
                $insert->bind_param("ii", $slot_id, $student_id);
                $insert->execute();
                $conn->commit();
                $success = "Appointment booked successfully!";
            } else {
                $conn->rollback();
                $error = "Sorry, that slot was just booked by someone else.";
            }
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Booking failed. Please try again.";
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM availability_slots WHERE alumni_id = ? AND is_booked = 0 ORDER BY slot_date ASC, start_time ASC");
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$slots = $stmt->get_result();

$pageTitle = "Alumni Profile";
include 'header.php';
?>

<p><a href="browse_alumni.php">&larr; Back to Browse</a></p>

<?php if (!empty($alum['profile_picture'])): ?>
    <img class="profile-pic" src="<?= htmlspecialchars($alum['profile_picture']) ?>" width="120" height="120"><br>
<?php endif; ?>

<h2><?= htmlspecialchars($alum['full_name']) ?></h2>
<p><?= htmlspecialchars($alum['bio'] ?? '') ?></p>
<p>
    Field of Study: <?= htmlspecialchars($alum['field_of_study'] ?? 'N/A') ?><br>
    Graduated: <?= htmlspecialchars($alum['graduation_year'] ?? 'N/A') ?><br>
    Currently: <?= htmlspecialchars($alum['current_activity'] ?? 'N/A') ?><br>
    Location: <?= htmlspecialchars($alum['current_location'] ?? 'N/A') ?><br>
    <?php if (!empty($alum['linkedin_url'])): ?>LinkedIn: <a href="<?= htmlspecialchars($alum['linkedin_url']) ?>" target="_blank">View</a><br><?php endif; ?>
    <?php if (!empty($alum['github_url'])): ?>GitHub: <a href="<?= htmlspecialchars($alum['github_url']) ?>" target="_blank">View</a><br><?php endif; ?>
</p>

<h3>Projects</h3>
<?php if ($projects->num_rows === 0): ?>
    <p>No projects listed yet.</p>
<?php endif; ?>
<?php while ($p = $projects->fetch_assoc()): ?>
    <div class="card">
        <strong><?= htmlspecialchars($p['title']) ?></strong><br>
        <?= htmlspecialchars($p['description'] ?? '') ?><br>
        <?php if (!empty($p['project_link'])): ?><a href="<?= htmlspecialchars($p['project_link']) ?>" target="_blank">View Project</a><?php endif; ?>
    </div>
<?php endwhile; ?>

<h3>Book a Consultancy Slot</h3>
<?php if ($error): ?><p class="alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<?php if ($slots->num_rows === 0): ?>
    <p>No open slots right now. Check back later.</p>
<?php else: ?>
    <ul>
    <?php while ($slot = $slots->fetch_assoc()): ?>
        <li>
            <span><?= htmlspecialchars($slot['slot_date']) ?>, <?= htmlspecialchars($slot['start_time']) ?> - <?= htmlspecialchars($slot['end_time']) ?></span>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="slot_id" value="<?= $slot['id'] ?>">
                <button type="submit" onclick="return confirm('Book this slot?')">Book</button>
            </form>
        </li>
    <?php endwhile; ?>
    </ul>
<?php endif; ?>

<?php include 'footer.php'; ?>
