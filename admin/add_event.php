<?php
// 1. بدء الجلسة وكود الحماية الصارم لحظر غير المسجلين
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// استدعاء ملف قاعدة البيانات
include '../db.php';

$success_message = "";
$error_message = "";

// 2. معالجة البيانات القادمة من النموذج عند الضغط على زر الحفظ
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // جلب النصوص وتنظيفها من المسافات الزائدة
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $event_date = trim($_POST['event_date']);
    
    // جلب معلومات ملف الصورة المرفوع
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    // التحقق من الحقول المطلوبة لضمان عدم وجود قيم فارغة
    if (empty($title) || empty($description) || empty($category) || empty($location) || empty($event_date) || empty($image_name)) {
        $error_message = "⚠️ يرجى ملء جميع الحقول ورفع صورة للفعالية.";
    } else {
        // توليد اسم فريد وجديد للصورة لمنع تكرار الأسماء وتداخل الملفات
        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $new_image_name = time() . '_' . rand(1000, 9999) . '.' . $image_ext;
        
        // تحديد المسار الذي ستُحفظ فيه الصورة داخل مجلد المشروع
        $upload_dir = '../assets/img/';
        $upload_path = $upload_dir . $new_image_name;

        // محاولة نقل الصورة من ذاكرة السيرفر المؤقتة إلى مجلد المشروع
        if (move_uploaded_file($image_tmp, $upload_path)) {
            try {
                // استعلام SQL لإدخال بيانات الفعالية الجديدة في قاعدة بياناتك
                $sql = "INSERT INTO events (title, description, category, location, event_date, image) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$title, $description, $category, $location, $event_date, $new_image_name]);
                
                $success_message = "✅ تم إضافة الفعالية الجديدة بنجاح ونشرها في الدليل!";
            } catch (PDOException $e) {
                $error_message = "❌ حدث خطأ أثناء الحفظ في قاعدة البيانات: " . $e->getMessage();
            }
        } else {
            $error_message = "❌ فشل رفع الصورة إلى السيرفر، يرجى التحقق من صلاحيات المجلد.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة فعالية جديدة - لوحة التحكم</title>
    <!-- استدعاء البوتستراب المحلي -->
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- شريط القيادة العلوي المصغر -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-info" href="dashboard.php">لوحة التحكم 🛠️</a>
            <div class="navbar-nav ms-auto">
                <button class="btn btn-sm btn-warning fw-bold me-2" id="theme-toggle-btn" onclick="toggleTheme()">وضع الليل 🌙</button>
                <a class="btn btn-outline-light btn-sm fw-bold" href="dashboard.php">⬅️ العودة للوحة الإدارة</a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm p-4 border-secondary-subtle">
                    <h3 class="fw-bold text-body mb-3 text-center">إضافة فعالية أكاديمية جديدة</h3>
                    <p class="text-muted text-center small mb-4">املأ الاستمارة بدقة لرفع الفعالية وتضمينها ديناميكياً في الموقع [0.1.3، 0.1.5].</p>
                    <hr>

                    <!-- عرض تنبيهات النجاح أو الفشل -->
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success text-center small py-2" role="alert"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger text-center small py-2" role="alert"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <!-- نموذج الإضافة ويجب كتابة enctype="multipart/form-data" للسماح برفع الملفات والصور -->
                    <form action="add_event.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold text-body">عنوان الفعالية:</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="مثال: ندوة الذكاء الاصطناعي في التعليم الافتراضي" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold text-body">التصنيف (Category):</label>
                            <input type="text" name="category" id="category" class="form-control" placeholder="مثال: ورشة عمل، ندوة علمية، مؤتمر" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label fw-semibold text-body">المكان أو رابط البث (Location):</label>
                            <input type="text" name="location" id="location" class="form-control" placeholder="مثال: تطبيق MS Teams أو مدرج الجامعة الافتراضية" required>
                        </div>

                        <div class="mb-3">
                            <label for="event_date" class="form-label fw-semibold text-body">تاريخ إقامة الفعالية:</label>
                            <input type="date" name="event_date" id="event_date" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold text-body">صورة الفعالية الممثلة لها:</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                            <div class="form-text small text-muted">يُفضل رفع صور بصيغة JPG أو PNG وبحجم مناسب [0.1.3، 0.1.5].</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold text-body">تفاصيل ووصف الفعالية الكامل:</label>
                            <textarea name="description" id="description" class="form-control" rows="5" placeholder="اكتب هنا محاور الفعالية، المحاضرين، وأهم التفاصيل للطلاب..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold py-2 mt-3">💾 حفظ ونشر الفعالية الآن</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <!-- سكريبت تبديل وضع الليل والنهار الموحد -->
    <script>
        function toggleTheme() {
            var htmlTag = document.getElementById('theme-html');
            var btn = document.getElementById('theme-toggle-btn');
            if (htmlTag.getAttribute('data-bs-theme') === 'light') {
                htmlTag.setAttribute('data-bs-theme', 'dark');
                btn.innerText = "وضع النهار ☀️";
                btn.className = "btn btn-sm btn-light fw-bold me-2";
            } else {
                htmlTag.setAttribute('data-bs-theme', 'light');
                btn.innerText = "وضع الليل 🌙";
                btn.className = "btn btn-sm btn-warning fw-bold me-2";
            }
        }
    </script>
    <script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
