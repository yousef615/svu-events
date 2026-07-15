<?php
// 1. بدء نظام الجلسات (Sessions) لكي يتذكر السيرفر أن المشرف قام بتسجيل الدخول
session_start();

// إذا كان المشرف قد سجل دخوله سابقاً، ننقله مباشرة إلى لوحة التحكم دون الحاجة لطلب الدخول مجدداً
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

// استدعاء ملف قاعدة البيانات (خرجنا خطوة للخلف بـ ../ لوجود الملف في المجلد الرئيسي)
include '../db.php';

$error_message = "";

// 2. التحقق مما إذا قام المستخدم بالضغط على زر تسجيل الدخول (إرسال النموذج)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error_message = "⚠️ يرجى ملء جميع الحقول المعتمدة.";
    } else {
        try {
            // استعلام للبحث عن المستخدم في قاعدة البيانات المطابقة لشروطك
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
            $stmt->execute([$username, $password]);
            $user = $stmt->fetch();

            if ($user) {
                // إذا كانت البيانات صحيحة، ننشئ الجلسة البرمجية الآمنة للمشرف
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['username'];
                
                // نقله فوراً إلى لوحة التحكم بسلام
                header("Location: dashboard.php");
                exit;
            } else {
                $error_message = "❌ اسم المستخدم أو كلمة المرور غير صحيحة!";
            }
        } catch (PDOException $e) {
            $error_message = "حدث خطأ في السيرفر: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول المشرف - دليل فعاليات SVU</title>
    <!-- استدعاء البوتستراب المحلي (خرجنا خطوة للخلف للوصول للمجلد) -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { max-width: 400px; width: 100%; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 15px; }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="card login-card p-4 border-secondary-subtle">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-primary mb-1">بوابة المشرف</h4>
                <p class="text-muted small">الرجاء إدخال بيانات الاعتماد المحددة من الدكتور</p>
            </div>

            <!-- عرض رسالة الخطأ في حال وجودها -->
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger text-center small py-2" role="alert">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- نموذج تسجيل الدخول باستخدام طريقة POST لضمان سرية كلمة المرور -->
            <form action="login.php" method="POST">
                
                <!-- حقل اسم المستخدم -->
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">اسم المشرف:</label>
                    <input type="text" name="username" id="username" class="form-control" placeholder="مثال: admin" required>
                </div>

                <!-- حقل كلمة المرور -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">كلمة المرور:</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>

                <!-- زر الإرسال -->
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 my-2">تسجيل الدخول 🚀</button>
                
                <div class="text-center mt-3">
                    <a href="../index.php" class="small text-secondary text-decoration-none">⬅️ العودة للموقع الرئيسي</a>
                </div>
            </form>

        </div>
    </div>

    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
