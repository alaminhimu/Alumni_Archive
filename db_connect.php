<?php
$host = "sql109.infinityfree.com";
$db_user = "if0_42310837";
$db_pass = "alaminhimu";
$db_name = "if0_42310837_alumni_archive";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
