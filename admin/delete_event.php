<?php
// delete_event.php - ملف حذف الفعالية نهائياً

// 1. بدء الجلسة وكود الحماية الصارم
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 2. التحقق من وجود المعرف (ID) في الرابط
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // استدعاء ملف قاعدة البيانات
    include '../db.php';
    
    $event_id = intval($_GET['id']); // تحويل القيمة لرقم صحيح للأمان

    try {
        // استعلام SQL لحذف الفعالية المحددة بدقة من قاعدة البيانات
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$event_id]);
        
        // بعد الحذف بنجاح، نعيده فوراً إلى لوحة التحكم لتحديث الجدول تلقائياً
        header("Location: dashboard.php");
        exit;
        
    } catch (PDOException $e) {
        die("❌ حدث خطأ أثناء محاولة حذف الفعالية: " . $e->getMessage());
    }
    
} else {
    // إذا دخل أحد الصفحة بدون تحديد ID، نعيده تلقائياً للوحة التحكم
    header("Location: dashboard.php");
    exit;
}
?>
