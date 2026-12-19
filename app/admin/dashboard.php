<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$pageTitle = "لوحة المدير";

include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

// إحصائيات
$users = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$services = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM services"));
$orders = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));
$technicians = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='technician'"));
$messages = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM contact_messages"));
?>

<section class="dashboard">

<div class="container">

<h1>لوحة تحكم المدير</h1>

<p>مرحباً <?php echo $_SESSION['name']; ?></p>

<div class="dashboard-cards">

<div class="card">
<i class="fa-solid fa-users"></i>
<h3>المستخدمون</h3>
<h2><?php echo $users; ?></h2>
<a href="users.php" class="btn">إدارة المستخدمين</a>
</div>

<div class="card">
<i class="fa-solid fa-user-gear"></i>
<h3>الفنيون</h3>
<h2><?php echo $technicians; ?></h2>
<a href="technicians.php" class="btn">إدارة الفنيين</a>
</div>

<div class="card">
<i class="fa-solid fa-screwdriver-wrench"></i>
<h3>الخدمات</h3>
<h2><?php echo $services; ?></h2>
<a href="services.php" class="btn">إدارة الخدمات</a>
</div>

<div class="card">
<i class="fa-solid fa-file-circle-check"></i>
<h3>الطلبات</h3>
<h2><?php echo $orders; ?></h2>
<a href="orders.php" class="btn">إدارة الطلبات</a>
</div>

<!-- البطاقة الجديدة -->

<div class="card">
<i class="fa-solid fa-envelope"></i>
<h3>رسائل اتصل بنا</h3>
<h2><?php echo $messages; ?></h2>
<a href="messages.php" class="btn">عرض الرسائل</a>
</div>

</div>

<br><br>

<h2>آخر الطلبات</h2>

<table class="table">

<tr>
<th>#</th>
<th>الخدمة</th>
<th>الحالة</th>
<th>التاريخ</th>
</tr>

<?php

$query=mysqli_query($conn,"
SELECT orders.*,services.name
FROM orders
LEFT JOIN services
ON orders.service_id=services.id
ORDER BY orders.id DESC
LIMIT 5
");

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</section>

<?php
include("../includes/footer.php");
?>