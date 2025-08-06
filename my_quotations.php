<?php
require_once 'header.php';
require_once 'config/db.php';

// Check if the user is a logged-in user, otherwise redirect
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] != 'user') {
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Fetch quotations for the logged-in user
$sql = "SELECT 
            q.id AS quotation_id, 
            q.total_amount, 
            q.status AS quotation_status, 
            q.created_at AS quotation_date,
            p.id AS prescription_id
        FROM quotations q
        JOIN prescriptions p ON q.prescription_id = p.id
        WHERE p.user_id = ?
        ORDER BY q.created_at DESC";

$quotations = [];
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        // For each quotation, fetch its items
        $sql_items = "SELECT drug_name, quantity, amount FROM quotation_items WHERE quotation_id = ?";
        $stmt_items = $conn->prepare($sql_items);
        $stmt_items->bind_param("i", $row['quotation_id']);
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();
        $items = [];
        while ($item_row = $result_items->fetch_assoc()) {
            $items[] = $item_row;
        }
        $row['items'] = $items;
        $quotations[] = $row;
        $stmt_items->close();
    }
    $stmt->close();
}
$conn->close();
?>

<div class="container mt-5">
    <div class="wrapper">
        <h2 class="mb-4">My Quotations</h2>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div class="alert alert-success">Quotation status updated successfully.</div>
        <?php endif; ?>

        <?php if (empty($quotations)): ?>
            <div class="text-center p-5 border rounded bg-light">
                <h4>You have no quotations yet.</h4>
                <p class="text-muted">Once a pharmacy sends a quote for your prescription, it will appear here.</p>
                <a href="upload_prescription.php" class="btn btn-primary mt-3">Upload a Prescription</a>
            </div>
        <?php else: ?>
            <div class="accordion" id="quotationsAccordion">
                <?php foreach ($quotations as $index => $quotation): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>" aria-expanded="false" aria-controls="collapse<?php echo $index; ?>">
                                <span class="fw-bold me-auto">Quotation for Prescription #<?php echo $quotation['prescription_id']; ?></span>
                                <span class="badge 
                                    <?php 
                                        if ($quotation['quotation_status'] == 'Pending') echo 'bg-warning text-dark';
                                        elseif ($quotation['quotation_status'] == 'Accepted') echo 'bg-success';
                                        elseif ($quotation['quotation_status'] == 'Rejected') echo 'bg-danger';
                                    ?>">
                                    <?php echo htmlspecialchars($quotation['quotation_status']); ?>
                                </span>
                            </button>
                        </h2>
                        <div id="collapse<?php echo $index; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#quotationsAccordion">
                            <div class="accordion-body">
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Drug</th>
                                                <th>Quantity</th>
                                                <th class="text-end">Amount ($)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($quotation['items'] as $item): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($item['drug_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($item['quantity']); ?></td>
                                                    <td class="text-end"><?php echo number_format($item['amount'], 2); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="fw-bold">
                                                <td colspan="2" class="text-end border-0">Total:</td>
                                                <td class="text-end border-0 fs-5">$<?php echo number_format($quotation['total_amount'], 2); ?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <?php if ($quotation['quotation_status'] == 'Pending'): ?>
                                    <div class="text-end mt-3 border-top pt-3">
                                        <form action="update_quotation_status.php" method="POST" class="d-inline">
                                            <input type="hidden" name="quotation_id" value="<?php echo $quotation['quotation_id']; ?>">
                                            <button type="submit" name="status" value="Rejected" class="btn btn-outline-danger">Reject</button>
                                            <button type="submit" name="status" value="Accepted" class="btn btn-success">Accept & Proceed</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <p class="mt-4"><a href="welcome.php">← Back to Dashboard</a></p>
    </div>
</div>

<?php require_once 'footer.php'; ?>