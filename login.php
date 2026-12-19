<?php
session_start();
include("config/db.php");

// ======================
// إنشاء حساب جديد
// ======================
if(isset($_POST['register'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email    = mysqli_real_escape_string($conn,$_POST['email']);
    $phone    = mysqli_real_escape_string($conn,$_POST['phone']);
    $role     = mysqli_real_escape_string($conn,$_POST['role']);

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check)>0){

        echo "<script>alert('البريد الإلكتروني مستخدم من قبل');</script>";

    }else{

        mysqli_query($conn,"INSERT INTO users(fullname,email,phone,password,role)
        VALUES('$fullname','$email','$phone','$password','$role')");

        echo "<script>alert('تم إنشاء الحساب بنجاح');</script>";

    }
}

// ======================
// تسجيل الدخول
// ======================

if(isset($_POST['login'])){

    $email=$_POST['email'];

    $password=$_POST['password'];

    $query=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($query)>0){

        $user=mysqli_fetch_assoc($query);

        if(password_verify($password,$user['password'])){

            $_SESSION['id']=$user['id'];

            $_SESSION['name']=$user['fullname'];

            $_SESSION['role']=$user['role'];

            if($user['role']=="admin"){

                header("Location: admin/dashboard.php");

            }elseif($user['role']=="technician"){

                header("Location: technician/dashboard.php");

            }else{

                header("Location: customer/dashboard.php");

            }

            exit();

        }else{

            echo "<script>alert('كلمة المرور غير صحيحة');</script>";

        }

    }else{

        echo "<script>alert('البريد الإلكتروني غير موجود');</script>";

    }

}

$pageTitle="تسجيل الدخول";

include("includes/header.php");
include("includes/navbar.php");
?>

<div class="login-page">

<div class="container">

<div class="login-container">

<div class="login-image">

<img src="assets/images/hero.png" alt="Hero">

<div class="overlay">

<h2>صيانة بيتك</h2>

<p>خدمات الصيانة المنزلية</p>

</div>

</div>

<div class="login-form">

<div class="tabs">

<button type="button" class="tab-btn active" onclick="showLogin()">

تسجيل الدخول

</button>

<button type="button" class="tab-btn" onclick="showRegister()">

إنشاء حساب

</button>

</div>

<!-- LOGIN -->

<div id="loginBox">

<form action="" method="POST">

<div class="form-group">

<label>البريد الإلكتروني</label>

<input
type="email"
name="email"
class="form-control"
placeholder="أدخل بريدك الإلكتروني"
required>

</div>

<div class="form-group">

<label>كلمة المرور</label>

<input
type="password"
name="password"
class="form-control"
placeholder="أدخل كلمة المرور"
required>

</div>

<div class="remember">

<label>

<input type="checkbox">

تذكرني

</label>

</div>

<button
type="submit"
name="login"
class="btn btn-full">

تسجيل الدخول

</button>

<p class="switch-text">

ليس لديك حساب؟

<a href="#" onclick="showRegister();return false;">

إنشاء حساب

</a>

</p>

</form>

</div>
<!-- REGISTER -->

<div id="registerBox" style="display:none;">

<form action="" method="POST">

<div class="form-group">

<label>الاسم الكامل</label>

<input
type="text"
name="fullname"
class="form-control"
placeholder="أدخل الاسم الكامل"
required>

</div>

<div class="form-group">

<label>البريد الإلكتروني</label>

<input
type="email"
name="email"
class="form-control"
placeholder="أدخل البريد الإلكتروني"
required>

</div>

<div class="form-group">

<label>رقم الهاتف</label>

<input
type="text"
name="phone"
class="form-control"
placeholder="أدخل رقم الهاتف"
required>

</div>

<div class="form-group">

<label>كلمة المرور</label>

<input
type="password"
name="password"
class="form-control"
placeholder="أدخل كلمة المرور"
required>

</div>

<div class="form-group">

<label>نوع الحساب</label>

<select
name="role"
class="form-control"
required>

<option value="">اختر نوع الحساب</option>

<option value="customer">عميل</option>

<option value="technician">فني</option>

</select>

</div>

<button
type="submit"
name="register"
class="btn btn-full">

إنشاء الحساب

</button>

<p class="switch-text">

لديك حساب بالفعل؟

<a href="#" onclick="showLogin();return false;">

تسجيل الدخول

</a>

</p>

</form>

</div>

</div>

</div>

</div>

</div>

<?php
include("includes/footer.php");
?>