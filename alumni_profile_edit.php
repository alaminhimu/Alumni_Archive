<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'alumni') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

$stmt = $conn->prepare("SELECT * FROM alumni_profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $phone = trim($_POST['phone']);
    $linkedin_url = trim($_POST['linkedin_url']);
    $github_url = trim($_POST['github_url']);
    $graduation_year = $_POST['graduation_year'];
    $field_of_study = trim($_POST['field_of_study']);
    $current_activity = trim($_POST['current_activity']);
    $current_location = trim($_POST['current_location']);
    $is_abroad = isset($_POST['is_abroad']) ? 1 : 0;
    $bio = trim($_POST['bio']);

    $profile_picture = $profile['profile_picture'];

    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $allowed_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $file_size = $_FILES['profile_picture']['size'];
        $tmp_path = $_FILES['profile_picture']['tmp_name'];

        // Check the file's REAL content type, not the browser-supplied claim (which can be faked)
        $real_type = mime_content_type($tmp_path);

        if (!array_key_exists($real_type, $allowed_types)) {
            $error = "Only JPG, PNG, or WEBP images are allowed.";
        } elseif ($file_size > 2 * 1024 * 1024) {
            $error = "Image must be smaller than 2MB.";
        } elseif (!getimagesize($tmp_path)) {
            // getimagesize fails on files that aren't actually valid images, even if mime type was spoofed well
            $error = "That file doesn't appear to be a valid image.";
        } else {
            $ext = $allowed_types[$real_type];
            $new_filename = "user_" . $user_id . "_" . time() . "." . $ext;
            $upload_path = "uploads/" . $new_filename;

            if (move_uploaded_file($tmp_path, $upload_path)) {
                $profile_picture = $upload_path;
            } else {
                $error = "Failed to upload image. Try again.";
            }
        }
    }

    if (!$error) {
        $update = $conn->prepare("UPDATE alumni_profiles SET phone=?, linkedin_url=?, github_url=?, profile_picture=?, graduation_year=?, field_of_study=?, current_activity=?, current_location=?, is_abroad=?, bio=? WHERE user_id=?");
        $update->bind_param(
            "ssssissssii",
            $phone, $linkedin_url, $github_url, $profile_picture,
            $graduation_year, $field_of_study, $current_activity,
            $current_location, $is_abroad, $bio, $user_id
        );

        if ($update->execute()) {
            $success = "Profile updated successfully!";
            $stmt = $conn->prepare("SELECT * FROM alumni_profiles WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $profile = $stmt->get_result()->fetch_assoc();
        } else {
            $error = "Something went wrong saving your profile.";
        }
    }
}

$pageTitle = "Edit Your Profile";
$pageSubtitle = "Keep your info up to date so students can find and book you";
include 'header.php';
?>


<?php if ($error): ?>
    <p class="alert-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>
<?php if ($success): ?>
    <p class="alert-success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

<?php if (!empty($profile['profile_picture'])): ?>
    <img class="profile-pic" src="<?= htmlspecialchars($profile['profile_picture']) ?>" alt="Profile Picture" width="120" height="120"><br><br>
<?php endif; ?>

<form method="POST" action="alumni_profile_edit.php" enctype="multipart/form-data">
    <label>Profile Picture:</label>
    <input type="file" name="profile_picture" accept="image/jpeg,image/png,image/webp">

    <label>Phone Number:</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">

    <label>LinkedIn URL:</label>
    <input type="url" name="linkedin_url" value="<?= htmlspecialchars($profile['linkedin_url'] ?? '') ?>">

    <label>GitHub URL:</label>
    <input type="url" name="github_url" value="<?= htmlspecialchars($profile['github_url'] ?? '') ?>">

    <label>Graduation Year:</label>
    <input type="number" name="graduation_year" min="1980" max="2030" value="<?= htmlspecialchars($profile['graduation_year'] ?? '') ?>">

    <label>Field of Study:</label>
    <input type="text" name="field_of_study" placeholder="e.g. Computer Science" value="<?= htmlspecialchars($profile['field_of_study'] ?? '') ?>">

    <label>What are you doing now?</label>
    <input type="text" name="current_activity" placeholder="e.g. MS in CS at XYZ University" value="<?= htmlspecialchars($profile['current_activity'] ?? '') ?>">

    <label>Current Location:</label>
    <input type="text" name="current_location" placeholder="e.g. Toronto, Canada" value="<?= htmlspecialchars($profile['current_location'] ?? '') ?>">

    <label>
        <input type="checkbox" name="is_abroad" style="width:auto;display:inline;" <?= !empty($profile['is_abroad']) ? 'checked' : '' ?>>
        I currently live abroad and am open to consulting students about going abroad
    </label>

    <label>Short Bio:</label>
    <textarea name="bio" rows="4"><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>

    <button type="submit">Save Profile</button>
</form>

<?php include 'footer.php'; ?>
