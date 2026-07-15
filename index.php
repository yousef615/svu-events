<?php 
include 'db.php'; 

try {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY id DESC");
    $events = $stmt->fetchAll();

} catch (PDOException $e) {
    die("حدث خطأ أثناء جلب الفعاليات من قاعدة البيانات: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href= "assets/css/main.css" rel="stylesheet">
    <!-- import Bootstrap link -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet"> 
    <title> موقع فعاليات الجامعة الافتراضيةالسورية</title>
</head>
<body class= "big-light">

<button id="scrollToTopBtn" class="btn btn-primary rounded-circle shadow-sm" title="Go to top"> <div class=>🔺</div>  
</button> 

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

    <div class="bg-primary text-white text-center py-5 mb-5 shadow-sm">
        <div class="container">
            <h1 class="display-5 fw-bold">موقع فعاليات الجامعة الافتراضية</h1>
            <p class="lead text-white-50">بوابتكم الأكاديمية لمتابعة كافة الأنشطة والمؤتمرات والندوات.</p>
        </div>
    </div>

<div class=" team container my-5">
    <h4 class="text-center mb-4 fw-bold text-secondary">فريق عمل المشروع</h4>
    <div class="row g-3 justify-content-center">
        
        <div class="col-md-2 col-sm-6">
            <div class="card p-3 shadow-sm text-center border-secondary-subtle">
                <h6 class="fw-bold mb-1 text-primary">Yousef</h6>
                <small class="text-muted">ID: 329439</small>
                <img src="assets/img/yousef.jpg" alt="">
            </div>
        </div>
        
        <div class="col-md-2 col-sm-6">
            <div class="card p-3 shadow-sm text-center border-secondary-subtle">
                <h6 class="fw-bold mb-1 text-primary">Rafah</h6>
                <small class="text-muted">ID: 393293</small>
                <img src="assets/img/rafah.jpg" alt="">
            </div>
        </div>
        
        <div class="col-md-2 col-sm-6">
            <div class="card p-3 shadow-sm text-center border-secondary-subtle">
                <h6 class="fw-bold mb-1 text-primary">Alaa</h6>
                <small class="text-muted">ID: 388745</small>
                <img src="assets/img/hiba.jpg" alt="">
            </div>
        </div>
        
        <div class="col-md-2 col-sm-6">
            <div class="card p-3 shadow-sm text-center border-secondary-subtle">
                <h6 class="fw-bold mb-1 text-primary">Shaza</h6>
                <small class="text-muted">ID: 329707</small>
                <img src="assets/img/shaza.jpg" alt="Shaza" class="rounded-circle mx-auto my-3" 
                style="width: 80px; height: 80px; object-fit: cover;">
                      </div>
        </div>

        <div class="col-md-2 col-sm-6">
            <div class="card p-3 shadow-sm text-center border-secondary-subtle">
                <h6 class="fw-bold mb-1 text-primary">Hiba</h6>
                <small class="text-muted">ID: 395886</small>
            </div>
        </div>

    </div>
</div>

<div class="container my-5">
    <h3 class="fw-bold mb-4 text-body">أحدث الفعاليات</h3>
    
    <div class="row g-4">
        <?php  if (empty($events)): ?>
        
            <div class="col-12">
                <div class="alert alert-info text-center py-4 shadow-sm" role="alert">
                    <h5 class="fw-bold mb-1">لا توجد فعاليات مضافة حالياً في الدليل</h5>
                    <p class="mb-0 text-muted small">سيتم عرض الفعاليات هنا تلقائياً فور إضافتها من قبل لوحة تحكم المشرف.</p>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($events as $event): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-secondary-subtle overflow-hidden">
                        <img src="assets/img/<?php echo htmlspecialchars($event['image']); ?>" class="card-img-top" alt="صورة الفعالية" style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-secondary"><?php echo htmlspecialchars($event['category']); ?></span>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($event['location']); ?></span>
                            </div>
                            <h5 class="card-title fw-bold text-dark mt-1"><?php echo htmlspecialchars($event['title']); ?></h5>
                            <p class="card-text text-muted flex-grow-1 small">
                                <?php echo htmlspecialchars(mb_strimwidth($event['description'], 0, 90, "...")); ?>
                            </p>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <small class="text-secondary">📅 <?php echo $event['event_date']; ?></small>
                                <a href="event.php?id=<?php echo $event['id']; ?>" class="btn btn-sm btn-outline-primary px-3">تفاصيل</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3 mt-5 border-top border-secondary">
    <p class="mb-0 small">&copy; 2026 دليل فعاليات الجامعة الافتراضية - جميع الحقوق محفوظة.</p>
</footer>




     
    <script src="assets/js/bootstrap.bundle.min.js"> </script>
    <script src="assets/js/main.js"></script>
</body>
</html>