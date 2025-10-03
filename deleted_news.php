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
    <title>deleted news</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-4">
        <h2 class="text-center mb-4">الأخبار المحذوفة</h2>
        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>العنوان</th>
                    <th>الفئة</th>
                    <th>التفاصيل</th>
                    <th>الصورة</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = $connection->query("
                    SELECT news.*, categories.name AS category_name 
                    FROM news 
                    INNER JOIN categories ON news.category_id = categories.id 
                    WHERE deleted = 1
                ");

                while ($row = $res->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['title']}</td>
                        <td>{$row['category_name']}</td>
                        <td>{$row['details']}</td>
                        <td>";
                    if ($row['image']) {
                        echo "<img src='../{$row['image']}' width='100'>";
                    }
                    echo "</td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>


