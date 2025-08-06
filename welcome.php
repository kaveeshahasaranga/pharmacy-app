<?php
require_once 'header.php'; // Includes session_start() and the new design

// Check if the user is logged in, if not then redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}
?>

<div class="container mt-5">
    <div class="text-center p-5 mb-4 bg-light rounded-3">
        <h1 class="display-5 fw-bold">Hi, <b><?php echo htmlspecialchars($_SESSION["name"]); ?></b>!</h1>
        <p class="fs-4">Welcome to your dashboard. Select an option below to get started.</p>
    </div>

    <div class="row justify-content-center g-4">
        
        <?php if ($_SESSION["user_type"] == 'user') : ?>
            <div class="col-md-6 col-lg-5">
                <div class="card h-100 text-center shadow-sm">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h2 class="display-4">📤</h2>
                        <h5 class="card-title">Upload Prescription</h5>
                        <p class="card-text">Submit a new prescription by uploading its images and delivery details.</p>
                        <a href="upload_prescription.php" class="btn btn-primary mt-auto">Upload Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-5">
                 <div class="card h-100 text-center shadow-sm">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h2 class="display-4">🧾</h2>
                        <h5 class="card-title">View My Quotations</h5>
                        <p class="card-text">Check the status of your submitted prescriptions and respond to quotations.</p>
                        <a href="my_quotations.php" class="btn btn-secondary mt-auto">View Quotations</a>
                    </div>
                </div>
            </div>

        <?php elseif ($_SESSION["user_type"] == 'pharmacy') : ?>
            <div class="col-md-6 col-lg-5">
                <div class="card h-100 text-center shadow-sm">
                    <div class="card-body d-flex flex-column justify-content-center">
                        <h2 class="display-4">📋</h2>
                        <h5 class="card-title">Manage Prescriptions</h5>
                        <p class="card-text">View pending prescriptions from users and check the status of recent quotations.</p>
                        <a href="view_prescriptions.php" class="btn btn-primary mt-auto">View Prescriptions</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?php require_once 'footer.php'; ?>