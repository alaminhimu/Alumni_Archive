<?php
include 'config.php';
session_start();
include 'db_connect.php';

if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] === 'alumni' ? "alumni_dashboard.php" : "student_dashboard.php"));
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "An account with this email already exists.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);

        if ($stmt->execute()) {
            $new_user_id = $stmt->insert_id;

            if ($role === 'alumni') {
                $profile_stmt = $conn->prepare("INSERT INTO alumni_profiles (user_id) VALUES (?)");
                $profile_stmt->bind_param("i", $new_user_id);
                $profile_stmt->execute();
            }

            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['role'] = $role;
            header("Location: " . ($role === 'alumni' ? "alumni_profile_edit.php" : "student_dashboard.php"));
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}

$pageTitle = "Create an Account";
include 'header.php';
?>


<?php if ($error): ?>
    <p class="alert-error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" action="register.php">
    <label>Full Name:</label>
    <input type="text" name="full_name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Password:</label>
    <input type="password" name="password" required minlength="6">

    <label>I am a:</label>
    <input type="radio" name="role" value="student" checked> Student
    <input type="radio" name="role" value="alumni"> Alumni

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a></p>

<?php include 'footer.php'; ?>
