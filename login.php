<?php
session_start();
include 'content.php';

if ($connection->connect_error) {
    die("فشل الاتصال: " . $connection->connect_error);
}

if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // نجيب المستخدم من قاعدة البيانات
    $stmt = $connection->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // تحقق من كلمة المرور (لو مخزنة بالـ password_hash)
        if (password_verify($password, $user["password"])) {
            $_SESSION["email"] = $user["email"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "كلمة المرور غير صحيحة";
        }
    } else {
        $error = "البريد الإلكتروني غير موجود";
    }
}
?>





<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <h2 class="text-center mb-4">تسجيل الدخول</h2>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" class="border rounded p-4 shadow-sm bg-light">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control form-control-sm" placeholder="البريد الإلكتروني" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control form-control-sm" placeholder="كلمة المرور" required autocomplete="off">
                    </div>
                    <button type="submit" name="login" class="btn btn-primary btn-sm w-100">تسجيل الدخول</button>
                </form>

                <p class="text-center mt-3">
                    <a href="register.php">إنشاء حساب جديد</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>

