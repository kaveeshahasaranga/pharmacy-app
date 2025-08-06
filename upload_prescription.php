<?php
// Initialize the session
session_start();

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] != 'user') {
    header("location: login.php");
    exit;
}

// Include database connection
require_once 'config/db.php';

$message = "";
$message_type = ""; // To hold 'success' or 'danger' for alert styling

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if files were uploaded
    if (isset($_FILES['prescription_images']) && !empty(array_filter($_FILES['prescription_images']['name']))) {
        
        $delivery_address = trim($_POST['delivery_address']);
        $delivery_time = trim($_POST['delivery_time']);
        $note = trim($_POST['note']);
        $user_id = $_SESSION['id'];

        // --- First, insert the main prescription record ---
        $sql = "INSERT INTO prescriptions (user_id, delivery_address, delivery_time, note) VALUES (?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("isss", $user_id, $delivery_address, $delivery_time, $note);
            
            if ($stmt->execute()) {
                // Get the ID of the prescription we just inserted
                $prescription_id = $stmt->insert_id;

                // --- Now, handle the multiple image uploads ---
                $total_files = count($_FILES['prescription_images']['name']);
                
                // Loop through each file
                for ($i = 0; $i < $total_files; $i++) {
                    $file_name = basename($_FILES['prescription_images']['name'][$i]);
                    $unique_file_name = uniqid() . '-' . $file_name;
                    $target_file_path = "uploads/" . $unique_file_name;
                    
                    if (move_uploaded_file($_FILES['prescription_images']['tmp_name'][$i], $target_file_path)) {
                        // Insert the image path into the prescription_images table
                        $sql_image = "INSERT INTO prescription_images (prescription_id, image_path) VALUES (?, ?)";
                        if ($stmt_image = $conn->prepare($sql_image)) {
                            $stmt_image->bind_param("is", $prescription_id, $target_file_path);
                            $stmt_image->execute();
                            $stmt_image->close();
                        }
                    }
                }
                $message = "Your prescription was uploaded successfully!";
                $message_type = "success";
            } else {
                $message = "Error: Could not save prescription details.";
                $message_type = "danger";
            }
            $stmt->close();
        }
    } else {
        $message = "Error: You must upload at least one prescription image.";
        $message_type = "danger";
    }
    $conn->close();
}

// Include the header AFTER all PHP logic
require_once 'header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                <div class="card-header"><h3 class="text-center font-weight-light my-4">Upload New Prescription</h3></div>
                <div class="card-body">
                    
                    <?php if(!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form action="upload_prescription.php" method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="prescriptionImages" class="form-label">Prescription Images (Max 5)</label>
                            <input class="form-control" type="file" id="prescriptionImages" name="prescription_images[]" multiple required>
                            <div class="form-text">You can select multiple images at once.</div>
                        </div>
                        <div class="mb-3">
                            <label for="deliveryAddress" class="form-label">Delivery Address</label>
                            <textarea class="form-control" id="deliveryAddress" name="delivery_address" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="deliveryTime" class="form-label">Preferred Delivery Time</label>
                            <select class="form-select" id="deliveryTime" name="delivery_time" required>
                                <option value="" selected disabled>-- Select a 2-hour time slot --</option>
                                <option value="08:00 - 10:00">08:00 AM - 10:00 AM</option>
                                <option value="10:00 - 12:00">10:00 AM - 12:00 PM</option>
                                <option value="12:00 - 14:00">12:00 PM - 02:00 PM</option>
                                <option value="14:00 - 16:00">02:00 PM - 04:00 PM</option>
                                <option value="16:00 - 18:00">04:00 PM - 06:00 PM</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Note <span class="text-muted">(Optional)</span></label>
                            <textarea class="form-control" id="note" name="note" rows="4"></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Upload Prescription</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="welcome.php">← Back to Dashboard</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>