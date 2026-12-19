<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

include("../config/db.php");

$pageTitle = "طلب خدمة";

if(isset($_POST['send'])){

    $customer = $_SESSION['id'];
    $service  = $_POST['service'];
    $address  = $_POST['address'];
    $phone    = $_POST['phone'];
    $details  = $_POST['details'];

    // رفع الصورة
    $image = "";

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $allowed = ["jpg","jpeg","png","gif","webp"];

        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)){

            $image = time() . "_" . basename($_FILES["image"]["name"]);

            move_uploaded_file(
                $_FILES["image"]["tmp_name"],
                "../uploads/" . $image
            );

        }else{

            echo "<script>alert('يسمح فقط برفع صور بصيغة JPG أو PNG أو GIF أو WEBP');</script>";

        }

    }

    mysqli_query($conn,"
        INSERT INTO orders
        (customer_id,service_id,address,phone,details,image)
        VALUES
        ('$customer','$service','$address','$phone','$details','$image')
    ");

    echo "<script>
        alert('تم إرسال طلب الصيانة بنجاح');
        window.location='my_orders.php';
    </script>";
}

include("../includes/header.php");
include("../includes/navbar.php");
?>

<section class="dashboard">

<div class="container">

<h1>طلب صيانة</h1>

<form method="POST" enctype="multipart/form-data">

<div class="form-group">

<label>اختر الخدمة</label>

<select name="service" class="form-control" required>

<option value="">اختر الخدمة</option>

<?php

$query = mysqli_query($conn,"SELECT * FROM services");

while($row = mysqli_fetch_assoc($query)){
?>

<option value="<?php echo $row['id']; ?>">

<?php echo $row['name']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>العنوان</label>

<input
type="text"
name="address"
class="form-control"
required>

</div>

<div class="form-group">

<label>رقم الهاتف</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="form-group">

<label>وصف المشكلة</label>

<textarea
name="details"
class="form-control"
rows="5"
required></textarea>

</div>

<div class="form-group">

<label>صورة العطل (اختياري)</label>

<input
type="file"
name="image"
class="form-control"
accept=".jpg,.jpeg,.png,.gif,.webp">

</div>

<button
class="btn"
type="submit"
name="send">

إرسال الطلب

</button>

</form>

</div>

</section>

<?php
include("../includes/footer.php");
?>