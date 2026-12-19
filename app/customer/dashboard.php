<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'customer'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "لوحة تحكم العميل";

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>مرحباً <?php echo $_SESSION['name']; ?></h1>

<p>مرحباً بك في لوحة تحكم العميل.</p>

<div class="dashboard-cards">

<div class="card">
<h3>طلب صيانة</h3>
<p>إرسال طلب صيانة جديد.</p>
<a href="request_service.php" class="btn">طلب خدمة</a>
</div>

<div class="card">
<h3>طلباتي</h3>
<p>عرض جميع طلبات الصيانة.</p>
<a href="my_orders.php" class="btn">عرض الطلبات</a>
</div>

<div class="card">
<h3>الملف الشخصي</h3>
<p>تعديل بيانات الحساب.</p>
<a href="profile.php" class="btn">الملف الشخصي</a>
</div>

</div>

</div>

</section>

<?php
include("../includes/footer.php");
?>