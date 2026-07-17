<?php

include "iraq.php";

if(isset($_POST['send'])){

$name = mysqli_real_escape_string($connect,$_POST['name']);

$email = mysqli_real_escape_string($connect,$_POST['email']);

$phone = mysqli_real_escape_string($connect,$_POST['phone']);

$subject = mysqli_real_escape_string($connect,$_POST['subject']);

$message = mysqli_real_escape_string($connect,$_POST['message']);

$insert = "INSERT INTO contact_messages
(name,email,phone,subject,message)

VALUES

('$name','$email','$phone','$subject','$message')";

if(mysqli_query($connect,$insert)){

echo "<script>
alert('تم إرسال رسالتك بنجاح.');
window.location='contact.php';
</script>";
exit;
}else{

echo "<script>alert('حدث خطأ أثناء الإرسال.');</script>";

}

}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جامعة الابتكار الأهلية - عن الجامعة</title>

    <link rel="stylesheet" href="dos.css?v=20">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <header class="main-header">
        <div class="logo">
            <img src="img/logo.png" alt="شعار جامعة الابتكار">
            <div class="logo-text">
                <h2>جامعة الابتكار</h2>
                <span>AL-IBTIKAR UNIVERSITY</span>
            </div>
        </div>
      <button class="menu-btn">
    <i class="fa-solid fa-bars"></i>
</button>
        <nav class="nav-menu">
            <a href="#" class="search-btn">
                <i class="fa-solid fa-magnifying-glass"></i>
            </a>

        <a href="index.php" class="nav-item ">
                <i class="fa-solid fa-house"></i>
                الرئيسية
            </a>

            <a href="about.php" class="nav-item ">
                <i class="fa-solid fa-building-columns"></i>
                عن الجامعة
            </a>
            <a href="colleges.php" class="nav-item">
                <i class="fa-solid fa-book-open"></i>
                الكليات والأقسام
            </a>

            <a href="admission.php" class="nav-item">
                <i class="fa-solid fa-user-graduate"></i>
                القبول والتسجيل
            </a>

            <a href="news.php" class="nav-item">
                <i class="fa-solid fa-newspaper"></i>
                أخبار الجامعة
            </a>

            <a href="contact.php" class="nav-item active">
                <i class="fa-solid fa-phone"></i>
                اتصل بنا
            </a>
        </nav>
    </header>
   <section class="contact-hero">

<h1>اتصل بنا</h1>

<p>
يسعدنا استقبال استفساراتكم وملاحظاتكم، وسيقوم فريق الجامعة بالرد عليكم في أقرب وقت ممكن.
</p>

</section>

<section class="contact-info">

<div class="info-card">
<i class="fa-solid fa-location-dot"></i>
<h3>العنوان</h3>
<p>العراق - بغداد</p>
</div>

<div class="info-card">
<i class="fa-solid fa-phone"></i>
<h3>الهاتف</h3>
<p>07702240000</p>
</div>

<div class="info-card">
<i class="fa-solid fa-envelope"></i>
<h3>البريد الإلكتروني</h3>
<p>info@university.edu</p>
</div>

</section>
    <section class="contact-form">

<h2>أرسل رسالة</h2>

<form method="POST">

<input type="text" name="name" placeholder="الاسم الكامل" required>

<input type="email" name="email" placeholder="البريد الإلكتروني" required>

<input type="text" name="phone" placeholder="رقم الهاتف" required>

<input type="text" name="subject" placeholder="الموضوع" required>

<textarea name="message" rows="7" placeholder="اكتب رسالتك هنا..." required></textarea>

<button type="submit" name="send">

إرسال الرسالة

</button>

</form>

</section>
<section class="map">

<h2>موقع الجامعة</h2>

<iframe
src="https://www.google.com/maps?q=Baghdad,Iraq&output=embed"
width="100%"
height="400"
style="border:0;"
loading="lazy">
</iframe>

</section>  
<footer class="footer">

    <div class="footer-container">

        <div class="footer-box">
            <img src="img/logo.png" class="footer-logo">

            <h2>جامعة الابتكار</h2>

            <p>
                جامعة أهلية تهدف إلى إعداد كوادر علمية متميزة
                ومواكبة التطور في مختلف المجالات.
            </p>
        </div>

        <div class="footer-box">
            <h3>روابط سريعة</h3>

            <a href="index.php">الرئيسية</a>
            <a href="about.php">عن الجامعة</a>
            <a href="colleges.php">الكليات</a>
            <a href="admission.php">القبول والتسجيل</a>
            <a href="news.php">الأخبار</a>
            <a href="contact.php">اتصل بنا</a>
        </div>

        <div class="footer-box">
            <h3>معلومات التواصل</h3>

            <p><i class="fa-solid fa-location-dot"></i> العراق - بغداد</p>
            <p><i class="fa-solid fa-phone"></i> 07702240000</p>
            <p><i class="fa-solid fa-envelope"></i> info@university.edu</p>

            <div class="social">

                <a href="#"><i class="fab fa-facebook-f"></i></a>

                <a href="#"><i class="fab fa-instagram"></i></a>

                <a href="#"><i class="fab fa-youtube"></i></a>

                <a href="#"><i class="fab fa-telegram"></i></a>

            </div>

        </div>

    </div>

    <div class="copyright">
        © 2026 جامعة الابتكار الأهلية | جميع الحقوق محفوظة
    </div>

</footer>

    <script src="slider.js"></script>
<script src="menu.js"></script>
</body>
</html>