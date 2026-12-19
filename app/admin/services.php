<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "إدارة الخدمات";

// إضافة خدمة
if(isset($_POST['add'])){

    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $price = $_POST['price'];

    mysqli_query($conn,"
    INSERT INTO services(name,description,price)
    VALUES('$name','$description','$price')
    ");

    header("Location: services.php");
    exit();
}

// حذف خدمة
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM services WHERE id=$id");

    header("Location: services.php");
    exit();
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>إدارة الخدمات</h1>

<form method="POST">

<div class="form-group">
<label>اسم الخدمة</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
<label>الوصف</label>
<textarea name="description" class="form-control" rows="4"></textarea>
</div>

<div class="form-group">
<label>السعر</label>
<input type="number" name="price" class="form-control" required>
</div>

<button class="btn" name="add">
إضافة خدمة
</button>

</form>

<br><br>

<table class="table">

<tr>

<th>ID</th>

<th>اسم الخدمة</th>

<th>الوصف</th>

<th>السعر</th>

<th>الإجراء</th>

</tr>

<?php

$query=mysqli_query($conn,"SELECT * FROM services ORDER BY id DESC");

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['description']); ?></td>

<td><?php echo $row['price']; ?></td>

<td>

<a class="btn"
href="?delete=<?php echo $row['id'];?>"
onclick="return confirm('هل تريد حذف الخدمة؟')">

حذف

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</section>

<?php
include("../includes/footer.php");
?>