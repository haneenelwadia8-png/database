<?php
session_start();
include 'content.php';
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>view categories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <center>
        <h2>view categories</h2>
        <table border="1">
        <tr><th>الرقم</th><th>اسم الفئة</th><th>خيارات</th></tr>
        <?php
        $result = $connection->query("SELECT * FROM categories");
        while($row = $result->fetch_assoc()){
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>
                    <a href='edit_category.php?id={$row['id']}'>edit/a>
                </td>
            </tr>";
        }
        ?>
        </table>
  </center>
</body>
</html>
