<?php
$pageTitle = "الرئيسية";

include("config/db.php");
include("includes/header.php");
include("includes/navbar.php");

// إرسال رسالة اتصل بنا
if(isset($_POST['send_message'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email    = mysqli_real_escape_string($conn,$_POST['email']);
    $subject  = mysqli_real_escape_string($conn,$_POST['subject']);
    $message  = mysqli_real_escape_string($conn,$_POST['message']);

    mysqli_query($conn,"
        INSERT INTO contact_messages(fullname,email,subject,message)
        VALUES('$fullname','$email','$subject','$message')
    ");

    echo "<script>alert('تم إرسال رسالتك بنجاح');</script>";
}
?>

<!-- Hero Section -->
<section class="hero">

<div class="container hero-content">

<div class="hero-text">

<h1>شامل الصيانة </h1>

<p>

نوفر لك أفضل الفنيين في الكهرباء والسباكة
والتكييف والنجارة والدهانات والصيانة العامة.

احجز الخدمة بسهولة في دقائق.

</p>

<a href="login.php" class="btn">

اطلب خدمة الآن

</a>

</div>

<div class="hero-image">

<img src="assets/images/hero.png" alt="Hero">

</div>

</div>

</section>

<!-- Services -->

<section id="services" class="services">

<div class="container">

<h2 class="section-title">

خدماتنا

</h2>

<div class="cards">

<div class="card">
<i class="fa-solid fa-bolt"></i>
<h3>الكهرباء</h3>
<p>صيانة وتمديدات الكهرباء المنزلية.</p>
</div>

<div class="card">
<i class="fa-solid fa-faucet"></i>
<h3>السباكة</h3>
<p>إصلاح التسربات وتركيب الأدوات الصحية.</p>
</div>

<div class="card">
<i class="fa-solid fa-snowflake"></i>
<h3>التكييف</h3>
<p>تركيب وصيانة جميع أنواع المكيفات.</p>
</div>

<div class="card">
<i class="fa-solid fa-hammer"></i>
<h3>النجارة</h3>
<p>إصلاح الأثاث والأبواب والشبابيك.</p>
</div>

<div class="card">
<i class="fa-solid fa-paint-roller"></i>
<h3>الدهانات</h3>
<p>دهانات داخلية وخارجية.</p>
</div>

<div class="card">
<i class="fa-solid fa-screwdriver-wrench"></i>
<h3>الصيانة العامة</h3>
<p>جميع أعمال الصيانة المنزلية.</p>
</div>

</div>

</div>

</section>

<!-- About -->

<section id="about" class="about">

<div class="container">

<h2 class="section-title">

لماذا نحن؟

</h2>

<div class="cards">

<div class="card">
<i class="fa-solid fa-user-check"></i>
<h3>فنيون محترفون</h3>
<p>جميع الفنيين ذوو خبرة وكفاءة عالية.</p>
</div>

<div class="card">
<i class="fa-solid fa-clock"></i>
<h3>استجابة سريعة</h3>
<p>نصل إليك في أسرع وقت ممكن.</p>
</div>

<div class="card">
<i class="fa-solid fa-shield"></i>
<h3>ضمان الجودة</h3>
<p>نضمن جودة جميع الخدمات.</p>
</div>

</div>

</div>

</section>

<!-- Statistics -->

<section class="statistics">

<div class="container">

<div class="dashboard-cards">

<div class="dashboard-card">
<h2>500+</h2>
<p>عميل</p>
</div>

<div class="dashboard-card">
<h2>1200+</h2>
<p>طلب صيانة</p>
</div>

<div class="dashboard-card">
<h2>80+</h2>
<p>فني</p>
</div>

<div class="dashboard-card">
<h2>98%</h2>
<p>رضا العملاء</p>
</div>

</div>

</div>

</section>

<!-- Contact -->

<section id="contact">

<div class="container">

<div class="form-container">

<h2>اتصل بنا</h2>

<form method="POST">

<div class="form-group">

<label>الاسم</label>

<input
type="text"
name="fullname"
class="form-control"
required>

</div>

<div class="form-group">

<label>البريد الإلكتروني</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="form-group">

<label>الموضوع</label>

<input
type="text"
name="subject"
class="form-control"
required>

</div>

<div class="form-group">

<label>الرسالة</label>

<textarea
name="message"
class="form-control"
rows="5"
required></textarea>

</div>

<button
type="submit"
name="send_message"
class="btn">

إرسال

</button>

</form>

</div>

</div>

</section>

<?php
include("includes/footer.php");
?>