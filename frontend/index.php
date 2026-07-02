<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تطبيق محفظة إلكترونية للأعمال</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">مرحبا، <?php echo $_SESSION['username']; ?></h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي الفواتير</h2>
                <p id="total-invoices" class="text-2xl font-bold"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي المدفوعات</h2>
                <p id="total-payments" class="text-2xl font-bold"></p>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4 glassmorphism-card">
                <h2 class="text-lg font-bold">إجمالي الشركات</h2>
                <p id="total-companies" class="text-2xl font-bold"></p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
            <a href="invoices.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الفواتير</a>
            <a href="payments.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة المدفوعات</a>
            <a href="companies.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إدارة الشركات</a>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('total-invoices').innerText = data.total_invoices;
                document.getElementById('total-payments').innerText = data.total_payments;
                document.getElementById('total-companies').innerText = data.total_companies;
            });

        // Logout function
        function logout() {
            fetch('api/logout.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = 'login.php';
                    }
                });
        }
    </script>

    <style>
        .glassmorphism-card {
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 1px rgba(0, 0, 0, 0.1), 0 0 10px rgba(0, 0, 0, 0.1), 0 0 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
    </style>
</body>
</html>