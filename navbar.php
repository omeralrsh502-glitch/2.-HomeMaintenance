<header>

<div class="container">

<div class="header-top">

<div class="logo">

<img src="<?php echo $basePath; ?>assets/images/logo.png" alt="Logo">

<div>

<h2>صيانة بيتك</h2>

<span>Home Maintenance</span>

</div>

</div>

<nav>

<ul>

<li>
<a href="<?php echo $basePath; ?>index.php">
الرئيسية
</a>
</li>

<li>
<a href="<?php echo $basePath; ?>index.php#services">
الخدمات
</a>
</li>

<li>
<a href="<?php echo $basePath; ?>index.php#about">
من نحن
</a>
</li>

<li>
<a href="<?php echo $basePath; ?>index.php#contact">
اتصل بنا
</a>
</li>

<?php if(isset($_SESSION['id'])){ ?>

<li>

<a class="btn-login" href="<?php echo $basePath; ?>logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

تسجيل الخروج

</a>

</li>

<?php }else{ ?>

<li>

<a class="btn-login" href="<?php echo $basePath; ?>login.php">

<i class="fa-solid fa-user"></i>

تسجيل الدخول

</a>

</li>

<?php } ?>

</ul>

</nav>

</div>

</div>

</header>