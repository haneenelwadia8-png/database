<?php
session_start();
include 'content.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);

    $stmt = $connection->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);

    $message = '';
    if ($stmt->execute()) {
        $message = "<div class='alert alert-success'>تمت إضافة الفئة بنجاح.</div>";
    } else {
        $message = "<div class='alert alert-danger'>حدث خطأ: " . $stmt->error . "</div>";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فئة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center mb-4">إضافة فئة جديدة</h2>
                
                <?php
                if (isset($message)) {
                    echo $message;
                }
                ?>

                <form method="POST" class="border rounded p-4 bg-light shadow-sm">
                    <div class="mb-3">
                        <label class="form-label">اسم الفئة:</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">إضافة</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>


