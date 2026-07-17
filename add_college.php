<?php

include "iraq.php";

if(isset($_POST['save'])){

    $name = $_POST['name'];
    $description = $_POST['description'];

    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($imageTmp, "uploads/".$imageName);

    $insert = "INSERT INTO colleges(name,description,image)
               VALUES('$name','$description','$imageName')";

    if(mysqli_query($connect,$insert)){
        header("Location: colleges.php");
        exit();
    }else{
        echo "حدث خطأ أثناء الإضافة";
    }

}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إضافة كلية</title>
    <link rel="stylesheet" href="dos.css?v=4">
</head>

<body>

<div class="add-college">

    <h1>إضافة كلية جديدة</h1>

    <form action="" method="POST" enctype="multipart/form-data">

        <label>اسم الكلية</label>
        <input type="text" name="name" required>

        <label>وصف الكلية</label>
        <textarea name="description" rows="6" required></textarea>

        <label>صورة الكلية</label>
        <input type="file" name="image" required>

        <button type="submit" name="save">إضافة الكلية</button>

    </form>

</div>

</body>
</html>