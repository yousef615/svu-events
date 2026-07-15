<?php
// 1. بدء الجلسة وكود الحماية الصارم
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// استدعاء ملف قاعدة البيانات
include '../db.php';

// التحقق من وجود المعرف (ID) في الرابط
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$event_id = intval($_GET['id']);
$success_message = "";
$error_message = "";

// 2. جلب بيانات الفعالية الحالية لعرضها داخل الحقول أولاً
try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();

    if (!$event) {
        die("❌ الفعالية المطلوبة غير موجودة.");
    }
} catch (PDOException $e) {
    die("خطأ في السيرفر: " . $e->getMessage());
}

// 3. معالجة البيانات المحدثة عند الضغط على زر الحفظ والتعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = trim($_POST['category']);
    $location = trim($_POST['location']);
    $event_date = trim($_POST['event_date']);
    
    // جلب معلومات الصورة الجديدة إن وجدت
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    if (empty($title) || empty($description) || empty($category) || empty($location) || empty($event_date)) {
        $error_message = "⚠️ يرجى ملء جميع الحقول النصية المطلوبة.";
    } else {
        $final_image_name = $event['image']; // افتراضياً نحتفظ بالصورة القديمة

        // إذا قام المشرف برفع صورة جديدة لتغيير الصورة القديمة
        if (!empty($image_name)) {
            $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
            $final_image_name = time() . '_' . rand(1000, 9999) . '.' . $image_ext;
            $upload_path = '../assets/img/' . $final_image_name;
            
            // رفع الصورة الجديدة للسيرفر
            move_uploaded_file($image_tmp, $upload_path);
        }

        try {
            // استعلام SQL لتحديث الفعالية الحالية ببياناتها الجديدة
            $sql = "UPDATE events SET title = ?, description = ?, category = ?, location = ?, event_date = ?, image = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$title, $description, $category, $location, $event_date, $final_image_name, $event_id]);
            
            $success_message = "✅ تم تحديث وتعديل بيانات الفعالية بنجاح!";
            
            // إعادة جلب البيانات المحدثة لكي تظهر في الحقول فوراً على الشاشة
            $event['title'] = $title;
            $event['description'] = $description;
            $event['category'] = $category;
            $event['location'] = $location;
            $event['event_date'] = $event_date;
            $event['image'] = $final_image_name;

        } catch (PDOException $e) {
            $error_message = "❌ حدث خطأ أثناء التحديث في قاعدة البيانات: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الفعالية - لوحة التحكم</title>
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
                    <h3 class="fw-bold text-body mb-3 text-center">تعديل بيانات الفعالية رقم #<?php echo $event['id']; ?></h3>
                    <hr>

                    <!-- عرض تنبيهات النجاح أو الفشل -->
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success text-center small py-2" role="alert"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger text-center small py-2" role="alert"><?php echo $error_message; ?></div>
                    <?php endif; ?>

                    <form action="edit_event.php?id=<?php echo $event['id']; ?>" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label for="title" class="form-label fw-semibold text-body">عنوان الفعالية:</label>
                            <input type="text" name="title" id="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-semibold text-body">التصنيف (Category):</label>
                            <input type="text" name="category" id="category" class="form-control" value="<?php echo htmlspecialchars($event['category']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label fw-semibold text-body">المكان أو رابط البث (Location):</label>
                            <input type="text" name="location" id="location" class="form-control" value="<?php echo htmlspecialchars($event['location']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="event_date" class="form-label fw-semibold text-body">تاريخ إقامة الفعالية:</label>
                            <input type="date" name="event_date" id="event_date" class="form-control" value="<?php echo $event['event_date']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label fw-semibold text-body">تغيير صورة الفعالية (اختياري):</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <div class="form-text small text-muted">اترك هذا الحقل فارغاً إذا كنت تريد الاحتفاظ بالصورة الحالية للموقع [0.1.3، 0.1.5].</div>
                            <div class="mt-2">
                                <small class="text-secondary d-block">الصورة الحالية المستخدمة:</small>
                                <img src="../assets/img/<?php echo $event['image']; ?>" class="img-thumbnail mt-1" style="max-height: 100px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-semibold text-body">تفاصيل ووصف الفعالية الكامل:</label>
                            <textarea name="description" id="description" class="form-control" rows="5" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mt-3">💾 حفظ التحديثات والتعديلات الآن</button>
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
