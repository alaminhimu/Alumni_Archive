<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'alumni') {
    header("Location: login.php");
    exit();
}

$alumni_id = $_SESSION['user_id'];
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_slot'])) {
    $slot_date = $_POST['slot_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    if ($end_time <= $start_time) {
        $error = "End time must be after start time.";
    } else {
        $stmt = $conn->prepare("INSERT INTO availability_slots (alumni_id, slot_date, start_time, end_time) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $alumni_id, $slot_date, $start_time, $end_time);
        if ($stmt->execute()) {
            $success = "Slot added successfully.";
        } else {
            $error = "Failed to add slot.";
        }
    }
}

if (isset($_GET['delete'])) {
    $slot_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM availability_slots WHERE id = ? AND alumni_id = ? AND is_booked = 0");
    $stmt->bind_param("ii", $slot_id, $alumni_id);
    $stmt->execute();
    header("Location: alumni_availability.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM availability_slots WHERE alumni_id = ? ORDER BY slot_date ASC, start_time ASC");
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$slots = $stmt->get_result();

$pageTitle = "Manage Availability";
$pageSubtitle = "Set the time slots students can book with you";
include 'header.php';
?>


<?php if ($error): ?><p class="alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<h3>Add a New Slot</h3>
<form method="POST" action="alumni_availability.php">
    <label>Date:</label>
    <input type="date" name="slot_date" required>

    <label>Start Time:</label>
    <input type="time" name="start_time" required>

    <label>End Time:</label>
    <input type="time" name="end_time" required>

    <button type="submit" name="add_slot">Add Slot</button>
</form>

<h3>Your Slots</h3>
<table>
    <tr>
        <th>Date</th><th>Start</th><th>End</th><th>Status</th><th>Action</th>
    </tr>
    <?php while ($slot = $slots->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($slot['slot_date']) ?></td>
        <td><?= htmlspecialchars($slot['start_time']) ?></td>
        <td><?= htmlspecialchars($slot['end_time']) ?></td>
        <td><?= $slot['is_booked'] ? 'Booked' : 'Open' ?></td>
        <td>
            <?php if (!$slot['is_booked']): ?>
                <a href="alumni_availability.php?delete=<?= $slot['id'] ?>" onclick="return confirm('Delete this slot?')">Delete</a>
            <?php else: ?>
                &mdash;
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>
