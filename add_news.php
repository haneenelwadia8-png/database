<?php
session_start();
include 'content.php'; 
include 'header.php';  


$result = $connection->query("SELECT * FROM categories");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id']; 

    $image = null;
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) mkdir($uploadDir,0777,true);

        $image = $uploadDir . time() . "_" . basename($_FILES['image']['name']);
        if(!move_uploaded_file($_FILES['image']['tmp_name'],$image)){
            echo "<p style='color:red;'>فشل رفع الصورة.</p>";
            $image = null;
        }
    }

    $stmt = $connection->prepare("INSERT INTO news (title,category_id,details,image,user_id) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sissi",$title,$category_id,$details,$image,$user_id);

    if($stmt->execute()) {
        echo "<p style='color:green;'>تم إضافة الخبر بنجاح!</p>";
    } else {
        echo "<p style='color:red;'>حدث خطأ: ". $stmt->error. "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة خبر جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <center>
    <h2 class="mb-4 text-center"> إضافة خبر جديد</h2>

    <form method="POST" enctype="multipart/form-data" class="p-4 border rounded shadow-sm bg-light">
        <div class="mb-3">
            <label class="form-label">العنوان:</label>
            <input type="text" name="title" class="form-control" placeholder="أدخل عنوان الخبر" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">الفئة:</label>
            <select name="category_id" class="form-select" required>
                <option value="">اختر الفئة</option>
                <?php while($cat = $result->fetch_assoc()){ ?>
                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">التفاصيل:</label>
            <textarea name="details" class="form-control" rows="5" placeholder="اكتب تفاصيل الخبر..." required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">الصورة:</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary w-100">إضافة الخبر</button>
    </form>
    </center>
</body>
</html>
