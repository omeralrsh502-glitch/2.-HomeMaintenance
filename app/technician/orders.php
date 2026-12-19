<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle="طلبات الصيانة";

// تحديث حالة الطلب
if(isset($_POST['update'])){

    $id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    mysqli_query($conn,"
    UPDATE orders
    SET status='$status'
    WHERE id='$id'
    ");

    header("Location: orders.php");
    exit();
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>طلبات الصيانة</h1>

<table class="table">

<tr>

<th>رقم الطلب</th>
<th>العميل</th>
<th>الخدمة</th>
<th>العنوان</th>
<th>الهاتف</th>
<th>الوصف</th>
<th>الحالة</th>
<th>تحديث</th>

</tr>

<?php

$sql = "
SELECT
orders.*,
users.fullname,
services.name

FROM orders

LEFT JOIN users
ON users.id = orders.customer_id

LEFT JOIN services
ON services.id = orders.service_id

ORDER BY orders.id DESC
";

$query=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['details']; ?></td>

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

<option value="Pending"
<?php if($row['status']=="Pending") echo "selected"; ?>>
قيد الانتظار
</option>

<option value="Accepted"
<?php if($row['status']=="Accepted") echo "selected"; ?>>
تم القبول
</option>

<option value="In Progress"
<?php if($row['status']=="In Progress") echo "selected"; ?>>
قيد التنفيذ
</option>

<option value="Completed"
<?php if($row['status']=="Completed") echo "selected"; ?>>
تم الإنجاز
</option>

<option value="Cancelled"
<?php if($row['status']=="Cancelled") echo "selected"; ?>>
مرفوض
</option>

</select>

<br>

<button
type="submit"
name="update"
class="btn">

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