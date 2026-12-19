<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "إدارة الطلبات";

// تحديث حالة الطلب
if(isset($_POST['update'])){

    $id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"
        UPDATE orders
        SET status='$status'
        WHERE id=$id
    ");

    header("Location: orders.php");
    exit();
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>إدارة طلبات الصيانة</h1>

<br>

<table class="table">

<tr>

<th>رقم الطلب</th>

<th>العميل</th>

<th>الخدمة</th>

<th>العنوان</th>

<th>صورة العطل</th>

<th>الحالة</th>

<th>التعديل</th>

</tr>

<?php

$query = mysqli_query($conn,"
SELECT
orders.*,
users.fullname,
services.name

FROM orders

LEFT JOIN users
ON orders.customer_id = users.id

LEFT JOIN services
ON orders.service_id = services.id

ORDER BY orders.id DESC
");

while($row = mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['address']; ?></td>

<td>

<?php if(!empty($row['image'])){ ?>

<a href="../uploads/<?php echo $row['image']; ?>" target="_blank">

<img
src="../uploads/<?php echo $row['image']; ?>"
style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">

</a>

<?php }else{ ?>

<span style="color:red;">لا توجد صورة</span>

<?php } ?>

</td>

<td><?php echo $row['status']; ?></td>

<td>

<form method="POST">

<input
type="hidden"
name="order_id"
value="<?php echo $row['id']; ?>">

<select
name="status"
class="form-control">

<option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>
Pending
</option>

<option value="Accepted" <?php if($row['status']=="Accepted") echo "selected"; ?>>
Accepted
</option>

<option value="In Progress" <?php if($row['status']=="In Progress") echo "selected"; ?>>
In Progress
</option>

<option value="Completed" <?php if($row['status']=="Completed") echo "selected"; ?>>
Completed
</option>

<option value="Cancelled" <?php if($row['status']=="Cancelled") echo "selected"; ?>>
Cancelled
</option>

</select>

<br>

<button
type="submit"
class="btn"
name="update">

حفظ

</button>

</form>

</td>

</tr>

<?php } ?>

</table>

</div>

</section>

<?php
include("../includes/footer.php");
?>