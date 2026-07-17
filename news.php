<?php
include "iraq.php";

$select = "SELECT * FROM news ORDER BY created_at DESC";
$result = mysqli_query($connect, $select);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>أخبار الجامعة</title>

<link rel="stylesheet" href="dos.css?v=11">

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

            <a href="news.php" class="nav-item active">
                <i class="fa-solid fa-newspaper"></i>
                أخبار الجامعة
            </a>

            <a href="contact.php" class="nav-item">
                <i class="fa-solid fa-phone"></i>
                اتصل بنا
            </a>
        </nav>
    </header>

<section class="news-page">

<div class="news-title">

<h1>أخبار الجامعة</h1>

<p>آخر الأخبار والفعاليات والإعلانات الخاصة بجامعة الابتكار.</p>

</div>

<div class="news-container">

<?php
while($row = mysqli_fetch_assoc($result)){
?>

<div class="news-card">

<img src="uploads/<?php echo $row['image']; ?>">

<div class="news-content">

<h3><?php echo $row['title']; ?></h3>

<p>

<?php

echo mb_substr($row['description'],0,120,"UTF-8");

?>...

</p>

<a href="news_details.php?id=<?php echo $row['id']; ?>">

اقرأ المزيد

</a>

</div>

</div>

<?php } ?>

</div>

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