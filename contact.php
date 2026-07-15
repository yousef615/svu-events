<!DOCTYPE html>
<html lang="en" dir="rtl", data-bs-theme="light", id="theme-html">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/contact-us.png" type="image/png">
    <link href= "assets/css/main.css" rel="stylesheet">
    <link href= "assets/css/main.css" rel="stylesheet">

    <!-- import Bootstrap link -->
    <link href="assets/css/bootstrap.min.css" rel="stylesheet"> 
    <title>تواصل معنا</title>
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

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
              <div class="contactsection card shadow-sm p-4 border-secondary-subtle">
                    <h3 class="fw-bold mb-3 text-body text-center">تواصل معنا</h3>
                    <p class="text-muted text-center small mb-4">يسعدنا استقبال استفساراتكم واقتراحاتكم حول دليل الفعاليات الجامعية.</p>
                 <hr>
                    
                    <div class="alert alert-success d-none text-center" id="success-alert" role="alert">
                        ✅ تم إرسال رسالتك بنجاح! شكراً لتواصلك معنا.
                </div>
   <form id="contactForm" onsubmit="return validateContactForm(event)">
                        
        <div class="mb-3">
          <label for="name" class="form-label text-body fw-semibold">الاسم الكامل:</label>
         <input type="text" class="form-control" id="name" placeholder="أدخل اسمك ">
         <div class="text-danger small d-none mt-1" id="name-error">⚠️ يرجى كتابة الاسم.</div>
        </div>

                        
         <div class="mb-3">
             <label for="email" class="form-label text-body fw-semibold">البريد الإلكتروني:</label>
             <input type="email" class="form-control" id="email" placeholder="name@example.com">
             <div class="text-danger small d-none mt-1" id="email-error">⚠️ يرجى إدخال بريد إلكتروني صحيح.</div>
         </div>

        <div class="mb-3">
            <label for="message" class="form-label text-body fw-semibold">نص الرسالة:</label>
            <textarea class="form-control" id="message" rows="4" placeholder="اكتب استفسارك هنا..."></textarea>
            <div class="text-danger small d-none mt-1" id="message-error">⚠️ لا يمكن إرسال رسالة فارغة.</div>
        </div>

             <button type="submit" class="btn btn-info opacity-75 w-100 fw-bold py-2 mt-2">إرسال الرسالة</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-5 border-top border-secondary">
        <p class="mb-0 small">&copy; 2026 دليل فعاليات الجامعة الافتراضية - جميع الحقوق محفوظة.</p>
    </footer>

    <script>
        function validateContactForm(event) {
            event.preventDefault(); 
            
            var name = document.getElementById('name').value.trim();
            var email = document.getElementById('email').value.trim();
            var message = document.getElementById('message').value.trim();
            
            var isValid = true;

            if (name === "") {
                document.getElementById('name-error').classList.remove('d-none');
                isValid = false;
            } else {
                document.getElementById('name-error').classList.add('d-none');
            }

            if (email === "" || !email.includes('@')) {
                document.getElementById('email-error').classList.remove('d-none');
                isValid = false;
            } else {
                document.getElementById('email-error').classList.add('d-none');
            }

            
            if (message === "") {
                document.getElementById('message-error').classList.remove('d-none');
                isValid = false;
            } else {
                document.getElementById('message-error').classList.add('d-none');
            }

            if (isValid) {
                document.getElementById('success-alert').classList.remove('d-none');
                document.getElementById('contactForm').reset(); 
            }

            return isValid;
        }


    </script>
    <script src= "assets/js/main.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
