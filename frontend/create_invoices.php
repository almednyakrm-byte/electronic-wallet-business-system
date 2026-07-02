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
$mod_slug = 'invoices';

// Define page title
$page_title = 'Create Invoice';

// Include header
require_once 'header.php';
?>

<main class="h-screen bg-slate-100">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h1 class="text-3xl text-indigo-500 font-bold mb-4">Create Invoice</h1>
        <form id="create-invoice-form">
            <div class="mb-4">
                <label for="invoice_number" class="block text-sm font-medium text-slate-900">Invoice Number</label>
                <input type="text" id="invoice_number" name="invoice_number" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="invoice_date" class="block text-sm font-medium text-slate-900">Invoice Date</label>
                <input type="date" id="invoice_date" name="invoice_date" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="client_name" class="block text-sm font-medium text-slate-900">Client Name</label>
                <input type="text" id="client_name" name="client_name" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="total_amount" class="block text-sm font-medium text-slate-900">Total Amount</label>
                <input type="number" id="total_amount" name="total_amount" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="payment_status" class="block text-sm font-medium text-slate-900">Payment Status</label>
                <select id="payment_status" name="payment_status" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                </select>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create Invoice</button>
        </form>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-invoice-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/invoices.php',
                data: $(this).serialize(),
                success: function(data) {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>