<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "رسائل اتصل بنا";

// حذف رسالة
if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysqli_query($conn,"DELETE FROM contact_messages WHERE id='$id'");

    header("Location: messages.php");
    exit();
}

// البحث
$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $query = mysqli_query($conn,"
    SELECT *
    FROM contact_messages
    WHERE fullname LIKE '%$search%'
       OR email LIKE '%$search%'
       OR subject LIKE '%$search%'
    ORDER BY id DESC
    ");
}else{

    $query = mysqli_query($conn,"
    SELECT *
    FROM contact_messages
    ORDER BY id DESC
    ");

}

$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM contact_messages"));

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>📨 رسائل اتصل بنا</h1>

<p>

إجمالي الرسائل :
<b><?php echo $total; ?></b>

</p>

<br>

<form method="GET">

<input
type="text"
name="search"
class="form-control"
placeholder="ابحث بالاسم أو البريد أو الموضوع"
value="<?php echo $search; ?>">

<br>

<button class="btn">

بحث

</button>

<a href="messages.php" class="btn">

عرض الكل

</a>

</form>

<br>

<table class="table">

<tr>

<th>#</th>

<th>الاسم</th>

<th>البريد</th>

<th>الموضوع</th>

<th>الرسالة</th>

<th>التاريخ</th>

<th>حذف</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($query)){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['fullname']); ?></td>

<td><?php echo htmlspecialchars($row['email']); ?></td>

<td><?php echo htmlspecialchars($row['subject']); ?></td>

<td style="max-width:300px">

<?php echo nl2br(htmlspecialchars($row['message'])); ?>

</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a
class="btn"
style="background:red;color:#fff;"
href="messages.php?delete=<?php echo $row['id'];?>"
onclick="return confirm('هل تريد حذف الرسالة؟');">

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