<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$pageTitle="الملف الشخصي";

include("../includes/header.php");
include("../includes/navbar.php");
?>

<div class="container">

<h2>الملف الشخصي</h2>

<p>سيتم تطوير هذه الصفحة لاحقًا.</p>

</div>

<?php
include("../includes/footer.php");
?>