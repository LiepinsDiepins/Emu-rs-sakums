<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=  $pageTitle ?? "Emuārs" ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
<link rel="stylesheet" href="/css/header.css">
    <?php if (isset($customStyles)) { ?>
        <link rel="stylesheet" href="/css/<?= $customStyles ?>">
    <?php } ?>

</head>
<body>
<header class="site-header">
    <div class="header-logo">
        <img src="https://graphicsfamily.com/wp-content/uploads/edd/2021/11/Simple-Letter-E-Logo-Design-1180x664.jpg" alt="Logo">
    </div>
    <h1><?= $pageTitle ?? "Emuārs" ?></h1>
</header>