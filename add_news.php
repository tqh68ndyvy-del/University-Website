<?php
include "iraq.php";

if(isset($_POST['add'])){

    $title = $_POST['title'];
    $description = $_POST['description'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"uploads/".$image);

    $insert = "INSERT INTO news(title,description,image)
    VALUES('$title','$description','$image')";

    mysqli_query($connect,$insert);

    echo "<script>alert('تم إضافة الخبر بنجاح');
    </script>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>إضافة خبر</title>

<link rel="stylesheet" href="dos.css">

</head>

<body>

<div class="add-news">

<h1>إضافة خبر جديد</h1>

<form method="POST" enctype="multipart/form-data">

<label>عنوان الخبر</label>

<input type="text" name="title" required>

<label>وصف الخبر</label>

<textarea name="description" rows="8" required></textarea>

<label>صورة الخبر</label>

<input type="file" name="image" required>

<button type="submit" name="add">

إضافة الخبر

</button>

</form>

</div>

</body>

</html>