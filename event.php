<?php 
include 'db.php'; 

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$event_id = intval($_GET['id']); 

try {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch(); 
    if (!$event) {
        die("❌ الفعالية المطلوبة غير موجودة في الدليل حالياً.");
    }
} catch (PDOException $e) {
    die("حدث خطأ أثناء جلب تفاصيل الفعالية: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['title']); ?> - دليل فعاليات SVU</title>
    <link href= "assets/css/main.css">
    <!-- import bootstrap link -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <div class="logo"  href="event.php">
            <a href="index.php" ><img class="rounded" src="assets/img/logo.png" alt="no image" width="80px" height="80px"> </a>
        </div>
        <a class="navbar-brand fw-bold text-primary" href="index.php">دليل فعاليات SVU</a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
                <?php $current_page = basename($_SERVER["PHP_SELF"])?>
                <li class="nav-item">
                    <a class="nav-link  fw-semibold <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">الرئيسية</a></li>
                <li class="nav-item">
                    <a class="nav-link  fw-semibold <?php echo ($current_page == 'events.php') ? 'active' : ''; ?>" href="events.php">الفعاليات</a></li>
                <li class="nav-item">
                <a class="nav-link  fw-semibold <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>"href="about.php">عن الدليل</a></li>
                <li class="nav-item">
                <a class="nav-link  fw-semibold <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="contact.php">اتصل بنا</a></li>

                <li class="nav-item"><a class="nav-link btn btn-outline-light btn-sm px-2 m-2 text-dark bg-white fw-bold" href="admin/login.php">دخول المشرف</a></li>
                <li class="nav-item ms-2">
                    <button class="btn btn-sm m-2 btn-warning fw-bold" id="theme-toggle-btn" onclick="toggleTheme()">وضع الليل 🌙</button>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <a href="events.php" class="btn btn-sm btn-outline-secondary mb-4">⬅️ العودة إلى كافة الفعاليات</a>
                
                <div class="card shadow-sm border-secondary-subtle overflow-hidden">
                    <img src="assets/img/<?php echo htmlspecialchars($event['image']); ?>" class="img-fluid w-100" alt="صورة الفعالية" style="max-height: 400px; object-fit: cover; background-color: #e9ecef;">
                    
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="badge bg-secondary p-2 fs-6"><?php echo htmlspecialchars($event['category']); ?></span>
                            <span class="badge bg-primary p-2 fs-6 ms-2"><?php echo htmlspecialchars($event['location']); ?></span>
                        </div>
                        <h1 class="fw-bold mb-3 text-body"><?php echo htmlspecialchars($event['title']); ?></h1>
                        <p class="text-secondary mb-4"><strong>📅 تاريخ إقامة الفعالية:</strong> <?php echo $event['event_date']; ?></p>
                        <hr>
                        <h5 class="fw-bold text-dark mt-4">تفاصيل وعن الفعالية:</h5>
                        <p class="text-body mt-2 lead" style="white-space: pre-line;">
                            <?php echo htmlspecialchars($event['description']); ?>
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

   
    <footer class="bg-dark text-white text-center py-3 mt-5 border-top border-secondary">
        <p class="mb-0 small">&copy; 2026 دليل فعاليات الجامعة الافتراضية - جميع الحقوق محفوظة.</p>
    </footer>

    <script src="assets/js/main.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
