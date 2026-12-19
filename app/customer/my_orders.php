<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle="طلباتي";

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>طلباتي</h1>

<table class="table">

<tr>

<th>رقم الطلب</th>

<th>الخدمة</th>

<th>العنوان</th>

<th>الهاتف</th>

<th>الوصف</th>

<th>الحالة</th>

<th>التقييم</th>

<th>التاريخ</th>

</tr>

<?php

$id = $_SESSION['id'];

$query = mysqli_query($conn,"
SELECT
orders.*,
services.name

FROM orders

LEFT JOIN services
ON services.id = orders.service_id

WHERE customer_id='$id'

ORDER BY orders.id DESC
");

while($row=mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['details']; ?></td>

<td>

<?php

$status = $row['status'];

if($status=="Pending"){

echo "<span style='color:orange;font-weight:bold;'>قيد الانتظار</span>";

}elseif($status=="Accepted"){

echo "<span style='color:green;font-weight:bold;'>تم القبول</span>";

}elseif($status=="In Progress"){

echo "<span style='color:blue;font-weight:bold;'>قيد التنفيذ</span>";

}elseif($status=="Completed"){

echo "<span style='color:green;font-weight:bold;'>مكتمل</span>";

}else{

echo "<span style='color:red;font-weight:bold;'>ملغي</span>";

}

?>

</td>

<td>

<?php

if($row['status']=="Completed"){

$check = mysqli_query($conn,"
SELECT *
FROM ratings
WHERE order_id='".$row['id']."'
");

if(mysqli_num_rows($check)>0){

echo "<span style='color:green;font-weight:bold;'>✔ تم التقييم</span>";

}else{

?>

<a
href="rate.php?order=<?php echo $row['id']; ?>"
class="btn">

⭐ تقييم الفني

</a>

<?php

}

}else{

echo "-";

}

?>

</td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</section>

<?php
include("../includes/footer.php");
?>