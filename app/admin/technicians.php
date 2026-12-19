<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "إدارة الفنيين";

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>إدارة الفنيين</h1>

<br>

<table class="table">

<tr>

<th>ID</th>
<th>الاسم</th>
<th>البريد الإلكتروني</th>
<th>الهاتف</th>
<th>تاريخ التسجيل</th>

</tr>

<?php

$query=mysqli_query($conn,"
SELECT *
FROM users
WHERE role='technician'
ORDER BY id DESC
");

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</section>

<?php
include("../includes/footer.php");
?>