<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get invoice ID from URL
$invoice_id = $_GET['id'];

// Include database connection
require_once '../backend/db.php';

// Check if invoice exists
$query = "SELECT * FROM invoices WHERE id = '$invoice_id'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header('Location: list_invoices.php');
    exit;
}

// Fetch invoice details
$invoice = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Invoice</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 p-4 bg-slate-900 rounded-md shadow-md">
        <h2 class="text-2xl text-indigo-500 font-bold mb-4">Edit Invoice</h2>
        <form id="edit-invoice-form">
            <div class="mb-4">
                <label for="invoice_number" class="block text-sm text-indigo-500">Invoice Number</label>
                <input type="text" id="invoice_number" name="invoice_number" value="<?php echo $invoice['invoice_number']; ?>" class="block w-full p-2 text-sm text-gray-200 bg-slate-800 border border-gray-600 rounded-md">
            </div>
            <div class="mb-4">
                <label for="client_name" class="block text-sm text-indigo-500">Client Name</label>
                <input type="text" id="client_name" name="client_name" value="<?php echo $invoice['client_name']; ?>" class="block w-full p-2 text-sm text-gray-200 bg-slate-800 border border-gray-600 rounded-md">
            </div>
            <div class="mb-4">
                <label for="invoice_date" class="block text-sm text-indigo-500">Invoice Date</label>
                <input type="date" id="invoice_date" name="invoice_date" value="<?php echo $invoice['invoice_date']; ?>" class="block w-full p-2 text-sm text-gray-200 bg-slate-800 border border-gray-600 rounded-md">
            </div>
            <div class="mb-4">
                <label for="total_amount" class="block text-sm text-indigo-500">Total Amount</label>
                <input type="number" id="total_amount" name="total_amount" value="<?php echo $invoice['total_amount']; ?>" class="block w-full p-2 text-sm text-gray-200 bg-slate-800 border border-gray-600 rounded-md">
            </div>
            <button type="submit" class="w-full p-2 text-sm text-indigo-500 bg-slate-800 border border-indigo-500 rounded-md hover:bg-indigo-500 hover:text-slate-900">Update Invoice</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('edit-invoice-form');

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('id', '<?php echo $invoice_id; ?>');

            fetch('../backend/invoices.php', {
                method: 'PUT',
                body: formData,
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    window.location.href = 'list_invoices.php';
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