<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "تقييم الفني";

$customer = $_SESSION['id'];

if(!isset($_GET['order'])){
    header("Location: my_orders.php");
    exit();
}

$order = intval($_GET['order']);

// التأكد أن الطلب يخص العميل
$query = mysqli_query($conn,"
SELECT *
FROM orders
WHERE id='$order'
AND customer_id='$customer'
AND status='Completed'
");

if(mysqli_num_rows($query)==0){
    die("الطلب غير موجود.");
}

$data = mysqli_fetch_assoc($query);

// منع التقييم أكثر من مرة
$check = mysqli_query($conn,"
SELECT *
FROM ratings
WHERE order_id='$order'
");

if(mysqli_num_rows($check)>0){

    echo "<script>
    alert('لقد قمت بتقييم هذا الطلب مسبقاً');
    window.location='my_orders.php';
    </script>";

    exit();

}

if(isset($_POST['save'])){

    $rating = intval($_POST['rating']);

    $comment = mysqli_real_escape_string($conn,$_POST['comment']);

    mysqli_query($conn,"
    INSERT INTO ratings
    (
        order_id,
        customer_id,
        technician_id,
        rating,
        comment
    )
    VALUES
    (
        '$order',
        '$customer',
        '".$data['technician_id']."',
        '$rating',
        '$comment'
    )
    ");

    echo "<script>
    alert('شكراً لتقييمك');
    window.location='my_orders.php';
    </script>";

    exit();

}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>تقييم الفني</h1>

<form method="POST">

<div class="form-group">

<label>التقييم</label>

<select
name="rating"
class="form-control"
required>

<option value="">اختر التقييم</option>

<option value="5">⭐⭐⭐⭐⭐ ممتاز</option>

<option value="4">⭐⭐⭐⭐ جيد جداً</option>

<option value="3">⭐⭐⭐ جيد</option>

<option value="2">⭐⭐ مقبول</option>

<option value="1">⭐ ضعيف</option>

</select>

</div>

<div class="form-group">

<label>تعليق</label>

<textarea
name="comment"
rows="5"
class="form-control"
placeholder="اكتب رأيك في الخدمة"></textarea>

</div>

<button
type="submit"
name="save"
class="btn">

إرسال التقييم

</button>

<a
href="my_orders.php"
class="btn">

رجوع

</a>

</form>

</div>

</section>

<?php
include("../includes/footer.php");
?>