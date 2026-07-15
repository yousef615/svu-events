<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light" id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عن الدليل - دليل فعاليات SVU</title>
    <link href= "assets/css/main.css" rel="stylesheet">
    <!-- Import Bootstrap Link -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<button id="scrollToTopBtn" class="btn btn-primary rounded-circle shadow-sm" title="Go to top"> 🔺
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

    <div class=" container my-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="aboutsection card shadow-sm p-4 border-secondary-subtle">
                    <h2 class="fw-bold mb-4 text-body text-center">عن دليل فعاليات الجامعة الافتراضية</h2>
                    <hr>
                    <p class="lead text-body mt-3" style="line-height: 1.8;">
                        تعتبر منصة "دليل فعاليات الجامعة الافتراضية" بوابة إلكترونية متكاملة تهدف إلى جمع وتنظيم كافة الأنشطة، والندوات، والورش التدريبية والمؤتمرات العلمية التي تقيمها الجامعة . تسعى المنصة إلى تسهيل وصول الطلاب والأكاديميين إلى تفاصيل الفعاليات ومواعيدها بكل يسر وسهولة، ودعم بيئة التعلم الافتراضية التفاعلية.
                    </p>
                    
                    <h4 class="fw-bold mt-5 text-primary">رؤيتنا:</h4>
                    <p class="text-body">بناء مجتمع جامعي افتراضي متصل ومطلع على كافة الأنشطة المعرفية والثقافية التي تساهم في تطوير المهارات الأكاديمية والعملية للطلاب.</p>
                    
                    <h4 class="fw-bold mt-4 text-primary">أهداف المشروع:</h4>
                    <ul class="text-body">
                        <li>توثيق وأرشفة جميع الفعاليات الجامعية في مكان واحد.</li>
                        <li>إتاحة تصفح تفاصيل الفعاليات وتواريخها للطلاب بمرونة وسرعة.</li>
                        <li>توفير لوحة تحكم سهلة لإدارة الفعاليات وإضافتها وتعديلها .</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5 border-top border-secondary">
        <p class="mb-0 small">&copy; 2026 دليل فعاليات الجامعة الافتراضية - جميع الحقوق محفوظة.</p>
    </footer>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
