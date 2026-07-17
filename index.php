<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جامعة الابتكار الأهلية - الرئيسية</title>

    <link rel="stylesheet" href="dos.css?v=2">
    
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

            <a href="index.php" class="nav-item active">
                <i class="fa-solid fa-house"></i>
                الرئيسية
            </a>

            <a href="about.php" class="nav-item">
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

            <a href="contact.php" class="nav-item">
                <i class="fa-solid fa-phone"></i>
                اتصل بنا
            </a>
        </nav>
    </header>

  <section class="hero">

    <div class="slider">

        <img class="slide active" src="img/photo1.jpg">
        <img class="slide" src="img/photo2.jpg">
        <img class="slide" src="img/photo3.jpg">
        <img class="slide" src="img/photo4.jpg">

        <div class="overlay"></div>

        <div class="hero-content">

            <h1>
                جامعة الابتكار الأهلية<br>
                بوابتك لمستقبل مشرق
            </h1>

            <p>
                تخصصات طبية، هندسية، وتقنية متطورة، وتعليم متميز.
            </p>

            <div class="buttons">

                <a href="#" class="btn gold" onclick=" return noAdmission();">
                    استمارة التقديم الإلكتروني
                </a>

                <a href="fees.php" class="btn blue">
                    تعرف على الأقسام
                </a>

            </div>

        </div>

        <button class="prev">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <button class="next">
            <i class="fa-solid fa-chevron-right"></i>
        </button>

        <div class="dots">

            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>

        </div>

    </div>

</section>
  <div class="cont">
    <h1>أبرز الكليات</h1>
</div>

<div class="conty">

    <div class="card">
        <div class="icon">⚖️</div>
        <h3>كلية القانون والعلوم السياسية</h3>
        <p>قانون دولي، علوم سياسية، علاقات دولية</p>
    </div>

    <div class="card">
        <div class="icon">⚕️</div>
        <h3>كلية التقنيات الطبية والصحية</h3>
        <p>تحاليل مرضية، تقنيات أشعة، تغذية</p>
    </div>

    <div class="card">
        <div class="icon">💻</div>
        <h3>كلية هندسة البرمجيات والنظم الذكية</h3>
        <p>برمجة، ذكاء اصطناعي، أمن سيبراني</p>
    </div>

</div>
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
<script>
function noAdmission() {
    alert("عذرًا، لا يوجد تقديم إلكتروني متاح حاليًا.");
    return false;
}
</script>
</body>
</html>