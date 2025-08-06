<?php
require_once 'header.php';

// Check if the user is a logged-in pharmacy
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] != 'pharmacy') {
    header("location: login.php");
    exit;
}

require_once 'config/db.php';

// Fetch pending prescriptions
$sql_pending = "SELECT p.id, p.uploaded_at, u.name AS user_name 
                FROM prescriptions p
                JOIN users u ON p.user_id = u.id
                WHERE p.status = 'Pending' ORDER BY p.uploaded_at DESC";
$pending_prescriptions = $conn->query($sql_pending);
$pending_count = $pending_prescriptions->num_rows;

// Fetch recently responded quotations
$sql_responded = "SELECT q.id, q.status, q.updated_at, p.id AS prescription_id, u.name AS user_name
                  FROM quotations q
                  JOIN prescriptions p ON q.prescription_id = p.id
                  JOIN users u ON p.user_id = u.id
                  WHERE q.status IN ('Accepted', 'Rejected')
                  ORDER BY q.updated_at DESC LIMIT 10";
$responded_quotations = $conn->query($sql_responded);
$responded_count = $responded_quotations->num_rows;

$conn->close();
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header">
            <h2 class="mb-0">Pharmacy Dashboard</h2>
        </div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-tab-pane" type="button" role="tab" aria-controls="pending-tab-pane" aria-selected="true">
                        Pending Prescriptions <span class="badge bg-primary ms-1"><?php echo $pending_count; ?></span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="responded-tab" data-bs-toggle="tab" data-bs-target="#responded-tab-pane" type="button" role="tab" aria-controls="responded-tab-pane" aria-selected="false">
                        Recent Responses <span class="badge bg-secondary ms-1"><?php echo $responded_count; ?></span>
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active p-3" id="pending-tab-pane" role="tabpanel" aria-labelledby="pending-tab" tabindex="0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Prescription ID</th>
                                    <th>Uploaded By</th>
                                    <th>Date Uploaded</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($pending_prescriptions->num_rows > 0):
                                    mysqli_data_seek($pending_prescriptions, 0); // Reset pointer
                                    while($row = $pending_prescriptions->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                        <td><?php echo date("M j, Y, g:i a", strtotime($row['uploaded_at'])); ?></td>
                                        <td class="text-center"><a href="create_quotation.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Prepare Quotation</a></td>
                                    </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="4" class="text-center p-4">No pending prescriptions.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tab-pane fade p-3" id="responded-tab-pane" role="tabpanel" aria-labelledby="responded-tab" tabindex="0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Quotation ID</th>
                                    <th>For Prescription</th>
                                    <th>User</th>
                                    <th class="text-center">Response</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($responded_quotations->num_rows > 0):
                                    mysqli_data_seek($responded_quotations, 0); // Reset pointer
                                    while($row = $responded_quotations->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td>#<?php echo $row['prescription_id']; ?></td>
                                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                                        <td class="text-center">
                                            <span class="badge <?php echo $row['status'] == 'Accepted' ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date("M j, Y, g:i a", strtotime($row['updated_at'])); ?></td>
                                    </tr>
                                <?php endwhile; else: ?>
                                    <tr><td colspan="5" class="text-center p-4">No recent responses from users.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <p class="text-center mt-4"><a href="welcome.php">← Back to Main Welcome Page</a></p>
</div>

<?php require_once 'footer.php'; ?>