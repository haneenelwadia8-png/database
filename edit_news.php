<?php
session_start();
include 'content.php';
include 'header.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) die("معرف الخبر غير صحيح!");


$res = $connection->query("SELECT * FROM news WHERE id=$id");
if (!$res || $res->num_rows == 0) die("الخبر غير موجود!");
$news = $res->fetch_assoc();


$cats = $connection->query("SELECT * FROM categories");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category_id = (int) $_POST['category_id'];
    $details = $_POST['details'];

    $image = $news['image'];
    if (!empty($_FILES['image']['name'])) {
        $image = 'uploads/' . time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../$image");
    }

    $stmt = $connection->prepare("UPDATE news SET title=?, category_id=?, details=?, image=? WHERE id=?");
    $stmt->bind_param("sissi", $title, $category_id, $details, $image, $id);

    echo $stmt->execute()
        ? "<div class='alert alert-success'>تم التعديل بنجاح!</div>"
        : "<div class='alert alert-danger'>فشل التعديل</div>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>تعديل الخبر</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="card p-4">
    <h4 class="mb-3">تعديل الخبر</h4>
    <form method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">العنوان</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($news['title']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">الفئة</label>
        <select name="category_id" class="form-select" required>
          <?php while($cat=$cats->fetch_assoc()){ ?>
            <option value="<?= $cat['id'] ?>" <?= $cat['id']==$news['category_id']?'selected':'' ?>>
              <?= htmlspecialchars($cat['name']) ?>
            </option>
          <?php } ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">التفاصيل</label>
        <textarea name="details" class="form-control" rows="5" required><?= htmlspecialchars($news['details']) ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">الصورة الحالية</label><br>
        <?php if ($news['image']): ?>
          <img src="../<?= htmlspecialchars($news['image']) ?>" width="120" class="mb-2">
        <?php else: ?>
          <span class="text-muted">لا توجد صورة</span>
        <?php endif; ?>
        <input type="file" name="image" class="form-control mt-2">
      </div>
      <button type="submit" class="btn btn-primary">حفظ</button>
      <a href="index.php" class="btn btn-secondary">إلغاء</a>
    </form>
  </div>
</div>
</body>
</html>


