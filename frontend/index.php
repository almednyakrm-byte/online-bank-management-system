<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة البنوك عبر الإنترنت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة البنوك عبر الإنترنت</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism bg-slate-900 p-4 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">مرحباً <?= $_SESSION['username'] ?></h2>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">إجمالي الحسابات</h3>
                        <p id="accounts-count" class="text-2xl font-bold mb-4"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">إجمالي التحويلات</h3>
                        <p id="transfers-count" class="text-2xl font-bold mb-4"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">إجمالي العمليات المصرفية</h3>
                        <p id="operations-count" class="text-2xl font-bold mb-4"></p>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap justify-center mb-4">
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='accounts.php'">حسّاب</button>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='transfers.php'">تحويلات</button>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='operations.php'">عمليات مصرفية</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('accounts-count').innerText = data.accounts_count;
                document.getElementById('transfers-count').innerText = data.transfers_count;
                document.getElementById('operations-count').innerText = data.operations_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Note: You need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, make sure to handle errors and edge cases in your API endpoint.

Also, you need to create a `logout.php` file to handle the logout functionality.


<?php
session_start();
session_destroy();
header('Location: login.php');
exit;
?>


This is a basic example, you can customize it as per your requirements.