<?php
session_start();
require_once 'config/db.php';

// Check if the user is a logged-in user
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] != 'user') {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['quotation_id']) && isset($_POST['status'])) {
    
    $quotation_id = $_POST['quotation_id'];
    $status = $_POST['status'];
    $user_id = $_SESSION['id'];

    // Security check: ensure the quotation belongs to the logged-in user
    $check_sql = "SELECT p.user_id FROM quotations q JOIN prescriptions p ON q.prescription_id = p.id WHERE q.id = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("i", $quotation_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $owner = $result_check->fetch_assoc();

    if ($owner && $owner['user_id'] == $user_id) {
        // If security check passes, update the status
        // The `updated_at` field will be updated automatically by MySQL due to the "ON UPDATE CURRENT_TIMESTAMP" we set.
        $sql = "UPDATE quotations SET status = ? WHERE id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $status, $quotation_id);
            $stmt->execute();
            $stmt->close();
        }
    }
    
    $conn->close();
    header("location: my_quotations.php?status=success");
    exit;

} else {
    header("location: my_quotations.php");
    exit;
}
?>