<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get company ID from URL
$companyId = $_GET['id'];

// Include database connection
require_once '../backend/db.php';

// Fetch company details
$query = "SELECT * FROM companies WHERE id = '$companyId'";
$result = mysqli_query($conn, $query);
$company = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Company</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-md mx-auto mt-10 bg-slate-900 p-8 rounded-lg shadow-lg">
        <h2 class="text-3xl text-indigo-500 font-bold mb-4">Edit Company</h2>
        <form id="edit-company-form">
            <div class="mb-4">
                <label for="name" class="block text-indigo-500 text-sm font-bold mb-2">Name</label>
                <input type="text" id="name" name="name" value="<?php echo $company['name']; ?>" class="block w-full p-2 text-slate-900 bg-slate-100 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-indigo-500 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" name="email" value="<?php echo $company['email']; ?>" class="block w-full p-2 text-slate-900 bg-slate-100 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-indigo-500 text-sm font-bold mb-2">Phone</label>
                <input type="text" id="phone" name="phone" value="<?php echo $company['phone']; ?>" class="block w-full p-2 text-slate-900 bg-slate-100 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-slate-100 font-bold py-2 px-4 rounded-lg">Update Company</button>
        </form>
    </div>

    <script>
        const form = document.getElementById('edit-company-form');

        form.addEventListener('submit', (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            fetch('../backend/companies.php', {
                method: 'PUT',
                body: formData
            })
            .then((response) => response.json())
            .then((data) => {
                if (data.success) {
                    window.location.href = 'list_companies.php';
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