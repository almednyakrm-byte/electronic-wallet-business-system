<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Define module slug
$mod_slug = 'payments';

// Define form fields
$form_fields = [
    'payment_method' => '',
    'payment_date' => '',
    'amount' => '',
    'description' => '',
];

// Define errors
$errors = [];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form fields
    foreach ($form_fields as $field => $value) {
        if (empty($_POST[$field])) {
            $errors[$field] = 'This field is required';
        }
    }

    // Check if there are no errors
    if (empty($errors)) {
        // Create new payment record
        $query = "INSERT INTO payments (payment_method, payment_date, amount, description) VALUES (:payment_method, :payment_date, :amount, :description)";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':payment_method', $_POST['payment_method']);
        $stmt->bindParam(':payment_date', $_POST['payment_date']);
        $stmt->bindParam(':amount', $_POST['amount']);
        $stmt->bindParam(':description', $_POST['description']);
        $stmt->execute();

        // Redirect to list page
        header('Location: list_' . $mod_slug . '.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto p-4 mt-10 bg-slate-100 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-indigo-500 mb-4">Create Payment</h2>
        <form id="create-payment-form">
            <div class="mb-4">
                <label for="payment_method" class="block text-sm font-medium text-slate-900">Payment Method</label>
                <select id="payment_method" name="payment_method" class="block w-full p-2 pl-10 text-sm text-slate-500 border border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Select payment method</option>
                    <option value="cash">Cash</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
                <?php if (isset($errors['payment_method'])) : ?>
                    <p class="mt-2 text-sm text-red-500"><?php echo $errors['payment_method']; ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="payment_date" class="block text-sm font-medium text-slate-900">Payment Date</label>
                <input type="date" id="payment_date" name="payment_date" class="block w-full p-2 pl-10 text-sm text-slate-500 border border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                <?php if (isset($errors['payment_date'])) : ?>
                    <p class="mt-2 text-sm text-red-500"><?php echo $errors['payment_date']; ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="amount" class="block text-sm font-medium text-slate-900">Amount</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-slate-500 border border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                <?php if (isset($errors['amount'])) : ?>
                    <p class="mt-2 text-sm text-red-500"><?php echo $errors['amount']; ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-slate-900">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-500 border border-slate-200 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                <?php if (isset($errors['description'])) : ?>
                    <p class="mt-2 text-sm text-red-500"><?php echo $errors['description']; ?></p>
                <?php endif; ?>
            </div>
            <button type="submit" class="w-full p-2 text-sm font-medium text-white bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:ring-indigo-500 focus:border-indigo-500">Create Payment</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('create-payment-form');

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(form);

            fetch('../backend/payments.php', {
                method: 'POST',
                body: formData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch((error) => {
                console.error(error);
            });
        });
    </script>
</body>
</html>