<?php
if (!isset($pageTitle)) {
    $pageTitle = "Home Maintenance";
}

// تحديد المسار الصحيح للملفات
$basePath = "";

$currentFolder = basename(dirname($_SERVER['PHP_SELF']));

if (
    $currentFolder == "admin" ||
    $currentFolder == "customer" ||
    $currentFolder == "technician"
) {
    $basePath = "../";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta http-equiv="X-UA-Compatible" content="IE=edge">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo $pageTitle; ?></title>

<link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/style.css">

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>