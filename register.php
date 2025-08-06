<?php
// Include the database connection file
require_once 'config/db.php';

// Define variables and initialize with empty values
$name = $email = $password = $address = $contact_no = $dob = "";
$message = "";
$message_type = ""; // To hold 'success' or 'danger' for alert styling

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $address = trim($_POST["address"]);
    $contact_no = trim($_POST["contact_no"]);
    $dob = trim($_POST["dob"]);

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare an insert statement
    $sql = "INSERT INTO users (name, email, password, address, contact_no, dob, user_type) VALUES (?, ?, ?, ?, ?, ?, 'user')";

    if ($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("ssssss", $name, $email, $hashed_password, $address, $contact_no, $dob);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            $message = "Registration successful! You can now login.";
            $message_type = "success";
        } else {
            $message = "Oops! Something went wrong. Please try again later.";
            $message_type = "danger";
        }

        // Close statement
        $stmt->close();
    }
    // Close connection
    $conn->close();
}

// Include the header AFTER all PHP logic
require_once 'header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-lg border-0 rounded-lg mt-5 mb-5">
                <div class="card-header"><h3 class="text-center font-weight-light my-4">Create Account</h3></div>
                <div class="card-body">
                    
                    <?php if(!empty($message)): ?>
                        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
                    <?php endif; ?>

                    <form action="register.php" method="post">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">
                                    <input class="form-control" id="inputName" name="name" type="text" placeholder="Enter your name" required>
                                    <label for="inputName">Full name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="inputEmail" name="email" type="email" placeholder="name@example.com" required>
                                    <label for="inputEmail">Email address</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="inputPassword" name="password" type="password" placeholder="Create a password" required>
                            <label for="inputPassword">Password</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input class="form-control" id="inputAddress" name="address" type="text" placeholder="Enter your address" required>
                            <label for="inputAddress">Address</label>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-floating mb-3 mb-md-0">
                                    <input class="form-control" id="inputContact" name="contact_no" type="text" placeholder="Enter your contact number" required>
                                    <label for="inputContact">Contact No</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input class="form-control" id="inputDob" name="dob" type="date" placeholder="Enter your date of birth" required>
                                    <label for="inputDob">Date of Birth</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 mb-0">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center py-3">
                    <div class="small"><a href="login.php">Have an account? Go to login</a></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>