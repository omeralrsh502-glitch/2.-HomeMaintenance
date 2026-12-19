<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle="التقارير";

include("../includes/header.php");
include("../includes/navbar.php");

$totalUsers=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$totalCustomers=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='customer'"));
$totalTechnicians=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE role='technician'"));
$totalServices=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM services"));
$totalOrders=mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));
?>

<section class="dashboard">

<div class="container">

<h1>التقارير والإحصائيات</h1>

<div class="dashboard-cards">

<div class="card">
<h3>إجمالي المستخدمين</h3>
<h2><?php echo $totalUsers; ?></h2>
</div>

<div class="card">
<h3>عدد العملاء</h3>
<h2><?php echo $totalCustomers; ?></h2>
</div>

<div class="card">
<h3>عدد الفنيين</h3>
<h2><?php echo $totalTechnicians; ?></h2>
</div>

<div class="card">
<h3>عدد الخدمات</h3>
<h2><?php echo $totalServices; ?></h2>
</div>

<div class="card">
<h3>عدد الطلبات</h3>
<h2><?php echo $totalOrders; ?></h2>
</div>

</div>

</div>

</section>

<?php
include("../includes/footer.php");
?>