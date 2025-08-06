<?php
require_once 'header.php'; // Includes the new design
require_once 'config/db.php'; // Includes database connection

// Check if the user is a logged-in pharmacy, otherwise redirect to login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] != 'pharmacy') {
    header("location: login.php");
    exit;
}

// Check if prescription ID is provided
if (!isset($_GET['id']) || empty(trim($_GET['id']))) {
    echo "Invalid Prescription ID.";
    exit;
}

$prescription_id = trim($_GET['id']);
$pharmacy_id = $_SESSION['id'];

// --- Handle form submission for creating the quotation ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $total_amount = $_POST['total_amount'];
    
    // Begin transaction
    $conn->begin_transaction();

    try {
        // 1. Insert into quotations table
        $sql_quotation = "INSERT INTO quotations (prescription_id, pharmacy_id, total_amount, status) VALUES (?, ?, ?, 'Pending')";
        $stmt_quotation = $conn->prepare($sql_quotation);
        $stmt_quotation->bind_param("iid", $prescription_id, $pharmacy_id, $total_amount);
        $stmt_quotation->execute();
        $quotation_id = $stmt_quotation->insert_id;
        $stmt_quotation->close();

        // 2. Insert each item into quotation_items table
        $sql_items = "INSERT INTO quotation_items (quotation_id, drug_name, quantity, amount) VALUES (?, ?, ?, ?)";
        $stmt_items = $conn->prepare($sql_items);
        foreach ($_POST['items'] as $item) {
            $stmt_items->bind_param("issd", $quotation_id, $item['drug'], $item['quantity'], $item['amount']);
            $stmt_items->execute();
        }
        $stmt_items->close();
        
        // 3. Update the prescription status
        $sql_update_prescription = "UPDATE prescriptions SET status = 'Quotation Sent' WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update_prescription);
        $stmt_update->bind_param("i", $prescription_id);
        $stmt_update->execute();
        $stmt_update->close();

        // If everything is fine, commit the transaction
        $conn->commit();
        $success_message = "Quotation sent successfully!";

    } catch (mysqli_sql_exception $exception) {
        // If anything fails, roll back the changes
        $conn->rollback();
        $error_message = "Error sending quotation: " . $exception->getMessage();
    }
}


// --- Fetch prescription details to display on the page ---
$sql = "SELECT p.*, u.name AS user_name, u.address AS user_address 
        FROM prescriptions p
        JOIN users u ON p.user_id = u.id
        WHERE p.id = ?";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $prescription_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $prescription = $result->fetch_assoc();
    } else {
        echo "Prescription not found.";
        exit;
    }
    $stmt->close();
}

// Fetch prescription images
$sql_images = "SELECT image_path FROM prescription_images WHERE prescription_id = ?";
$images = [];
if ($stmt_images = $conn->prepare($sql_images)) {
    $stmt_images->bind_param("i", $prescription_id);
    $stmt_images->execute();
    $result_images = $stmt_images->get_result();
    while ($row = $result_images->fetch_assoc()) {
        $images[] = $row;
    }
    $stmt_images->close();
}

$conn->close();
?>

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Prepare Quotation for Prescription #<?php echo $prescription_id; ?></h2>
        <a href="view_prescriptions.php" class="btn btn-secondary">← Back to List</a>
    </div>

    <?php if(!empty($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <?php if(!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Prescription Details</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>Patient Name:</strong> <?php echo htmlspecialchars($prescription['user_name']); ?></li>
                        <li class="list-group-item"><strong>Delivery Address:</strong> <?php echo htmlspecialchars($prescription['delivery_address']); ?></li>
                        <li class="list-group-item"><strong>Requested Time:</strong> <?php echo htmlspecialchars($prescription['delivery_time']); ?></li>
                        <li class="list-group-item"><strong>Note:</strong> <?php echo nl2br(htmlspecialchars($prescription['note'])); ?></li>
                    </ul>
                    <hr>
                    <h6>Prescription Images</h6>
                    <div class="d-flex flex-wrap">
                        <?php foreach($images as $image): ?>
                            <a href="<?php echo $image['image_path']; ?>" target="_blank" class="me-2 mb-2">
                                <img src="<?php echo $image['image_path']; ?>" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <form action="create_quotation.php?id=<?php echo $prescription_id; ?>" method="post" id="quotation-form">
                <div class="card h-100">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Quotation Builder</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm" id="quotation-items-table">
                                <thead>
                                    <tr>
                                        <th>Drug</th>
                                        <th>Quantity</th>
                                        <th class="text-end">Amount</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    </tbody>
                            </table>
                        </div>
                        <div class="border-top p-3">
                             <h6>Add New Drug</h6>
                            <div class="row g-2 align-items-center">
                                <div class="col-sm-5"><label for="drug-name" class="visually-hidden">Drug Name</label><input type="text" id="drug-name" class="form-control" placeholder="Drug Name & Strength"></div>
                                <div class="col-sm-3"><label for="drug-quantity" class="visually-hidden">Quantity</label><input type="text" id="drug-quantity" class="form-control" placeholder="e.g. 2 x 10"></div>
                                <div class="col-sm-3">
                                     <label for="drug-amount" class="visually-hidden">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" id="drug-amount" class="form-control" placeholder="Amount">
                                    </div>
                                </div>
                                <div class="col-sm-1"><button type="button" class="btn btn-primary w-100" onclick="addItem()">Add</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Total: $<span id="total-amount">0.00</span></h3>
                        <div>
                            <input type="hidden" name="total_amount" id="total-amount-input" value="0">
                            <div id="items-hidden-inputs"></div>
                            <button type="submit" class="btn btn-success btn-lg">Send Quotation</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let items = [];
    let itemIndex = 0;

    function addItem() {
        const drugName = document.getElementById('drug-name').value;
        const quantity = document.getElementById('drug-quantity').value;
        const amount = parseFloat(document.getElementById('drug-amount').value);

        if (drugName && quantity && !isNaN(amount) && amount > 0) {
            const tableBody = document.getElementById('quotation-items-table').getElementsByTagName('tbody')[0];
            const newRow = tableBody.insertRow();
            newRow.id = `item-row-${itemIndex}`; // Add ID to the row

            newRow.innerHTML = `
                <td>${drugName}</td>
                <td>${quantity}</td>
                <td class="text-end">${amount.toFixed(2)}</td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="removeItem(${itemIndex}, ${amount})">×</button></td>
            `;

            // Add hidden inputs for form submission
            const hiddenInputsContainer = document.getElementById('items-hidden-inputs');
            const itemInputGroup = document.createElement('div');
            itemInputGroup.id = `hidden-item-${itemIndex}`;
            itemInputGroup.innerHTML = `
                <input type="hidden" name="items[${itemIndex}][drug]" value="${drugName}">
                <input type="hidden" name="items[${itemIndex}][quantity]" value="${quantity}">
                <input type="hidden" name="items[${itemIndex}][amount]" value="${amount.toFixed(2)}">
            `;
            hiddenInputsContainer.appendChild(itemInputGroup);
            itemIndex++;

            updateTotal(amount);

            // Clear input fields
            document.getElementById('drug-name').value = '';
            document.getElementById('drug-quantity').value = '';
            document.getElementById('drug-amount').value = '';
        } else {
            alert('Please fill in all drug fields with a valid amount.');
        }
    }

    function removeItem(index, amount) {
        // Remove the visual row from the table
        const row = document.getElementById(`item-row-${index}`);
        if(row) row.remove();

        // Remove the hidden inputs from the form
        const hiddenItem = document.getElementById(`hidden-item-${index}`);
        if(hiddenItem) hiddenItem.remove();

        updateTotal(-amount);
    }

    function updateTotal(amount) {
        const totalAmountElement = document.getElementById('total-amount');
        const totalAmountInput = document.getElementById('total-amount-input');
        let currentTotal = parseFloat(totalAmountElement.textContent);
        currentTotal += amount;
        totalAmountElement.textContent = currentTotal.toFixed(2);
        totalAmountInput.value = currentTotal.toFixed(2);
    }
</script>

<?php require_once 'footer.php'; ?>