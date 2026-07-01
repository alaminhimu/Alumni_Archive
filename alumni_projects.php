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

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_project'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $project_link = trim($_POST['project_link']);

    if ($title === "") {
        $error = "Project title is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO projects (alumni_id, title, description, project_link) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $alumni_id, $title, $description, $project_link);
        $stmt->execute();
        $success = "Project added.";
    }
}

if (isset($_GET['delete'])) {
    $project_id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ? AND alumni_id = ?");
    $stmt->bind_param("ii", $project_id, $alumni_id);
    $stmt->execute();
    header("Location: alumni_projects.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM projects WHERE alumni_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$projects = $stmt->get_result();

$pageTitle = "My Projects";
$pageSubtitle = "Showcase your work and thesis papers";
include 'header.php';
?>


<?php if ($error): ?><p class="alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if ($success): ?><p class="alert-success"><?= htmlspecialchars($success) ?></p><?php endif; ?>

<h3>Add a Project</h3>
<form method="POST" action="alumni_projects.php">
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Description:</label>
    <textarea name="description" rows="3"></textarea>

    <label>Link (GitHub repo, paper, etc.):</label>
    <input type="url" name="project_link">

    <button type="submit" name="add_project">Add Project</button>
</form>

<h3>Your Projects</h3>
<?php while ($p = $projects->fetch_assoc()): ?>
    <div class="card">
        <strong><?= htmlspecialchars($p['title']) ?></strong><br>
        <?= htmlspecialchars($p['description']) ?><br>
        <?php if ($p['project_link']): ?><a href="<?= htmlspecialchars($p['project_link']) ?>" target="_blank">View</a><br><?php endif; ?>
        <a href="alumni_projects.php?delete=<?= $p['id'] ?>" onclick="return confirm('Delete this project?')">Delete</a>
    </div>
<?php endwhile; ?>

<?php include 'footer.php'; ?>
