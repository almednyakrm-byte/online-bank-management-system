**create_العمليات-المصرفية.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 mt-6">
    <h1 class="text-3xl font-bold text-slate-900">إضافة عمليات مصرفية جديدة</h1>
    <form id="create-form" class="bg-white p-4 rounded shadow-md">
        <div class="grid grid-cols-1 gap-4">
            <div class="col-span-2">
                <label for="date" class="block text-sm font-medium text-slate-900">تاريخ العمليات</label>
                <input type="date" id="date" name="date" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="col-span-2">
                <label for="type" class="block text-sm font-medium text-slate-900">نوع العمليات</label>
                <select id="type" name="type" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">اختر نوع العمليات</option>
                    <option value="deposit">إيداع</option>
                    <option value="withdrawal">سحب</option>
                </select>
            </div>
            <div class="col-span-2">
                <label for="amount" class="block text-sm font-medium text-slate-900">مبلغ العمليات</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="col-span-2">
                <label for="description" class="block text-sm font-medium text-slate-900">وصف العمليات</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/العمليات-المصرفية.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_العمليات-المصرفية.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**العمليات-المصرفية.php (backend)**

<?php
// Include database connection
include 'db.php';

// Check if form data is submitted
if (isset($_POST['date']) && isset($_POST['type']) && isset($_POST['amount']) && isset($_POST['description'])) {
    // Prepare SQL query
    $query = "INSERT INTO عمليات_مصرفية (date, type, amount, description) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssds", $_POST['date'], $_POST['type'], $_POST['amount'], $_POST['description']);
    // Execute query
    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error: ' . $stmt->error;
    }
    $stmt->close();
}
?>


Note: This code assumes that you have a database connection established and a table named `عمليات_مصرفية` with columns `date`, `type`, `amount`, and `description`. You should adjust the code to match your actual database schema and table names.