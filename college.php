<?php
include "iraq.php";

$id = $_GET['id'];

$get = "SELECT * FROM colleges WHERE id='$id'";
$run = mysqli_query($connect,$get);
$row = mysqli_fetch_assoc($run);

if(!$row){
    die("الكلية غير موجودة");
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $row['name']; ?></title>

<link rel="stylesheet" href="dos.css?v=6">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<header class="main-header">

<div class="logo">

<img src="img/logo.png">

<div class="logo-text">
<h2>جامعة الابتكار</h2>
<span>AL-IBTIKAR UNIVERSITY</span>
</div>

</div>

<nav class="nav-menu">

<a href="index.php" class="nav-item">الرئيسية</a>

<a href="about.php" class="nav-item">عن الجامعة</a>

<a href="colleges.php" class="nav-item active">الكليات والأقسام</a>

<a href="admission.php" class="nav-item">القبول والتسجيل</a>

<a href="news.php" class="nav-item">الأخبار</a>

<a href="contact.php" class="nav-item">اتصل بنا</a>

</nav>

</header>

<section class="college-details">

<div class="college-photo">

<img src="uploads/<?php echo $row['image']; ?>">

</div>

<div class="college-info">

<h1><?php echo $row['name']; ?></h1>

<p><?php echo $row['description']; ?></p>

<hr>

<h2>الأقسام</h2>

<ul>

<?php

switch($row['name']){

case "كلية القانون":

echo "
<li>القانون العام</li>
<li>القانون الخاص</li>
<li>القانون الدولي</li>
";

break;

case "كلية التقنيات الطبية والصحية":

echo "
<li>تقنيات المختبرات الطبية</li>
<li>تقنيات الأشعة</li>
<li>التخدير</li>
";

break;

case "كلية الهندسة":

echo "
<li>الهندسة المدنية</li>
<li>هندسة البرمجيات</li>
<li>الهندسة الكهربائية</li>
";

break;

case "كلية الإدارة والاقتصاد":

echo "
<li>المحاسبة</li>
<li>إدارة الأعمال</li>
<li>الاقتصاد</li>
";

break;

case "كلية التربية البدنية وعلوم الرياضة":

echo "
<li>التدريب الرياضي</li>
<li>علوم الحركة</li>
<li>الإدارة الرياضية</li>
";

break;

case "كلية طب الأسنان":

echo "
<li>جراحة الفم</li>
<li>تقويم الأسنان</li>
<li>علاج الأسنان</li>
";

break;

}

?>

</ul>

<hr>

<h2>مدة الدراسة</h2>

<p>4 سنوات.</p>

<h2>الشهادة</h2>

<p>بكالوريوس.</p>

<h2>مجالات العمل</h2>

<p>

القطاع الحكومي، الشركات، المؤسسات الخاصة، المراكز البحثية، والمنظمات المختلفة حسب تخصص الكلية.

</p>

</div>

</section>

<footer class="footer">

<div class="footer-container">

<div class="footer-box">

<img src="img/logo.png" class="footer-logo">

<h2>جامعة الابتكار</h2>

<p>

جامعة أهلية تهدف إلى إعداد كوادر علمية متميزة ومواكبة التطور في مختلف المجالات.

</p>

</div>

<div class="footer-box">

<h3>روابط سريعة</h3>

<a href="index.php">الرئيسية</a>

<a href="about.php">عن الجامعة</a>

<a href="colleges.php">الكليات</a>

<a href="contact.php">اتصل بنا</a>

</div>

<div class="footer-box">

<h3>معلومات التواصل</h3>

<p>📍 العراق - بغداد</p>

<p>📞 07702240000</p>

<p>✉ info@university.edu</p>

</div>

</div>

<div class="copyright">

© 2026 جامعة الابتكار الأهلية | جميع الحقوق محفوظة

</div>

</footer>

</body>

</html>