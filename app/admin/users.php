<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "إدارة المستخدمين";

if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM users WHERE id=$id");

    header("Location: users.php");
    exit();
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>إدارة المستخدمين</h1>

<br>

<table class="table">

<tr>

<th>ID</th>

<th>الاسم</th>

<th>البريد الإلكتروني</th>

<th>الهاتف</th>

<th>نوع الحساب</th>

<th>الإجراء</th>

</tr>

<?php

$query = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");

while($row = mysqli_fetch_assoc($query))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['phone']); ?></td>

<td><?php echo $row['role']; ?></td>

<td>

<a class="btn"
href="users.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('هل تريد حذف هذا المستخدم؟');">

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