<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include '../db.php';

try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY id DESC");
    $events = $stmt->fetchAll();
} catch (PDOException $e) {
    die("حدث خطأ أثناء جلب الفعاليات للوحة التحكم: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../assets/img/dashboard-logo.png" type="image/png">

    <link href="../assets/css/main.css" rel="stylesheet">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
    <title>لوحة تحكم المشرف - دليل SVU</title>
</head>
<body>

    <!-- شريط التنقل الخاص بلوحة التحكم -->
    <nav class="navbar navbar-expand-lg p-3 navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold text-info" href="dashboard.php">لوحة تحكم المشرف 🛠️</a>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm px-3 text-dark bg-white fw-bold me-2" href="../index.php" target="_blank">👁️ عرض الموقع الرئيسي</a>
                    </li>
                    <li class="nav-item">
                        <button class="btn btn-sm btn-warning fw-bold me-2" id="theme-toggle-btn" onclick="toggleTheme()">وضع الليل 🌙</button>
                    </li>
                    <li class="nav-item">
                        <!-- زر تسجيل الخروج المرتبط بملف logout.php الذي برمجناه في اليوم السادس -->
                        <a class="btn btn-danger btn-sm fw-bold px-3" href="logout.php">تسجيل الخروج 🚪</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي للوحة التحكم -->
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-body mb-1">إدارة فعاليات الجامعة</h2>
                <p class="text-muted small mb-0">مرحباً بك يا مشرف النظام، يمكنك هنا إضافة، تعديل، أو حذف الفعاليات [0.1.4، 0.1.5].</p>
            </div>
            <!-- زر الانتقال لصفحة إضافة فعالية جديدة (سنبرمجها في اليوم الثامن) -->
            <a href="add_event.php" class="btn btn-success fw-bold px-4">➕ إضافة فعالية جديدة</a>
        </div>

        <!-- جدول عرض الفعاليات -->
        <div class="card shadow-sm border-secondary-subtle">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" style="width: 80px;">المعرف</th>
                                <th scope="col">العنوان</th>
                                <th scope="col">التصنيف</th>
                                <th scope="col">المكان/الرابط</th>
                                <th scope="col" style="width: 130px;">التاريخ</th>
                                <th scope="col" class="text-center" style="width: 200px;">العمليات الإدارية</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($events)): ?>
                                <!-- يظهر هذا السطر إذا كان جدول الفعاليات فارغاً -->
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        لا توجد أي فعاليات مضافة حالياً في قاعدة البيانات. اضغط على زر "إضافة فعالية جديدة" للبدء [0.1.3، 0.1.5]!
                                    </td>
                                </tr>
                            <?php else: ?>
                                <!-- حلقة تكرارية لعرض الفعاليات المخزنة في قاعدة البيانات بشكل جدول منظم -->
                                <?php foreach ($events as $event): ?>
                                    <tr>
                                        <td class="fw-bold text-secondary">#<?php echo $event['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($event['title']); ?></td>
                                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($event['category']); ?></span></td>
                                        <td><small class="text-muted"><?php echo htmlspecialchars($event['location']); ?></small></td>
                                        <td><small>📅 <?php echo $event['event_date']; ?></small></td>
                                        <td class="text-center">
                                            <!-- أزرار التعديل والحذف المرتبطة بالـ ID الديناميكي للفعالية (سنبرمجها في اليوم التاسع) -->
                                            <a href="edit_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary fw-bold me-1">تعديل ✏️</a>
                                            <a href="delete_event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-danger fw-bold" onclick="return confirm('هل أنت متأكد من رغبتك في حذف هذه الفعالية نهائياً؟');">حذف 🗑️</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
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

?>
