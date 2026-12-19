<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$pageTitle="لوحة الفني";

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>مرحباً <?php echo $_SESSION['name']; ?></h1>

<p>لوحة تحكم الفني</p>

<div class="dashboard-cards">

<div class="card">

<i class="fa-solid fa-list"></i>

<h3>الطلبات</h3>

<p>عرض جميع طلبات الصيانة.</p>

<a href="orders.php" class="btn">دخول</a>

</div>

<div class="card">

<i class="fa-solid fa-user"></i>

<h3>الملف الشخصي</h3>

<p>تعديل البيانات الشخصية.</p>

<a href="profile.php" class="btn">دخول</a>

</div>

<div class="card">

<i class="fa-solid fa-right-from-bracket"></i>

<h3>تسجيل الخروج</h3>

<p>الخروج من النظام.</p>

<a href="../logout.php" class="btn">خروج</a>

</div>

</div>

</div>

</section>

<?php
include("../includes/footer.php");
?>