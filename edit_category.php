<?php
session_start();
include 'content.php';
include 'header.php';

$id = $_GET['id'];
$res = $connection->query("SELECT * FROM categories WHERE id=$id");
$category = $res->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $connection->query("UPDATE categories SET name='$name' WHERE id=$id");
    echo "<p>تم التعديل بنجاح!</p>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <center>
    <h2>Edit category</h2>
        <form method="POST">
            اسم الفئة: <input type="text" name="name" value="<?= $category['name'] ?>" required><br>
            <button type="submit">تعديل</button>
        </form>
    </center>
</body>
</html>
