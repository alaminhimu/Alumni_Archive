<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

// Read filter inputs (all optional)
$search = trim($_GET['search'] ?? '');
$field = trim($_GET['field'] ?? '');
$year = trim($_GET['year'] ?? '');
$abroad_only = isset($_GET['abroad_only']) ? 1 : 0;

// Build query dynamically but safely (still using prepared statements)
$sql = "SELECT u.id, u.full_name, ap.profile_picture, ap.field_of_study, ap.graduation_year, ap.current_location, ap.is_abroad
        FROM users u
        JOIN alumni_profiles ap ON u.id = ap.user_id
        WHERE u.role = 'alumni'";
$params = [];
$types = "";

if ($search !== '') {
    $sql .= " AND (u.full_name LIKE ? OR ap.current_location LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $types .= "ss";
}
if ($field !== '') {
    $sql .= " AND ap.field_of_study LIKE ?";
    $params[] = "%$field%";
    $types .= "s";
}
if ($year !== '') {
    $sql .= " AND ap.graduation_year = ?";
    $params[] = $year;
    $types .= "i";
}
if ($abroad_only) {
    $sql .= " AND ap.is_abroad = 1";
}

$sql .= " ORDER BY u.full_name ASC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// For the "Field of Study" dropdown, get distinct values already in use
$fieldOptions = $conn->query("SELECT DISTINCT field_of_study FROM alumni_profiles WHERE field_of_study IS NOT NULL AND field_of_study != '' ORDER BY field_of_study ASC");

$pageTitle = "Browse Alumni";
$pageSubtitle = "Find a mentor by name, field of study, or location";
include 'header.php';
?>


<form method="GET" action="browse_alumni.php" class="card">
    <label>Search by name or location:</label>
    <input type="text" name="search" placeholder="e.g. Karim or Toronto" value="<?= htmlspecialchars($search) ?>">

    <label>Field of Study:</label>
    <select name="field">
        <option value="">All fields</option>
        <?php while ($f = $fieldOptions->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($f['field_of_study']) ?>" <?= $field === $f['field_of_study'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($f['field_of_study']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Graduation Year:</label>
    <input type="number" name="year" min="1980" max="2030" placeholder="e.g. 2022" value="<?= htmlspecialchars($year) ?>">

    <label style="display:flex; align-items:center; gap:8px;">
        <input type="checkbox" name="abroad_only" style="width:auto;" <?= $abroad_only ? 'checked' : '' ?>>
        Only show alumni available for abroad consultancy
    </label>

    <button type="submit">Apply Filters</button>
    <a href="browse_alumni.php" style="margin-left:10px;">Clear Filters</a>
</form>

<?php if ($result->num_rows === 0): ?>
    <p>No alumni match your search. Try adjusting the filters.</p>
<?php endif; ?>

<?php while ($alum = $result->fetch_assoc()): ?>
    <div class="card">
        <?php if (!empty($alum['profile_picture'])): ?>
            <img class="profile-pic" src="<?= htmlspecialchars($alum['profile_picture']) ?>" width="60" height="60"><br>
        <?php endif; ?>
        <strong><?= htmlspecialchars($alum['full_name']) ?></strong><br>
        Field: <?= htmlspecialchars($alum['field_of_study'] ?? 'Not specified') ?><br>
        Graduated: <?= htmlspecialchars($alum['graduation_year'] ?? 'N/A') ?><br>
        Location: <?= htmlspecialchars($alum['current_location'] ?? 'Not specified') ?>
        <?php if ($alum['is_abroad']): ?> 🌍 (Available for abroad consultancy)<?php endif; ?><br>
        <a href="alumni_profile_view.php?id=<?= $alum['id'] ?>">View Profile & Book</a>
    </div>
<?php endwhile; ?>

<?php include 'footer.php'; ?>
