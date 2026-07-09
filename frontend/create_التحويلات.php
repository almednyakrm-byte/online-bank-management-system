**create_التحويلات.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
require_once 'header.php';
?>

<div class="container mx-auto p-4 pt-6">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">إضافة تحويل</h1>

    <form id="create-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900">اسم التحويل</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">وصف التحويل</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-slate-900">تاريخ التحويل</label>
                <input type="date" id="date" name="date" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-slate-900">مبلغ التحويل</label>
                <input type="number" id="amount" name="amount" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-slate-100 rounded-lg border border-slate-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/التحويلات.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_التحويلات.php';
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
require_once 'footer.php';
?>


**backend/التحويلات.php**

<?php
// Check if form data is sent
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Extract form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $amount = $_POST['amount'];

    // Insert data into database
    $query = "INSERT INTO التحويلات (name, description, date, amount) VALUES ('$name', '$description', '$date', '$amount')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }
}
?>