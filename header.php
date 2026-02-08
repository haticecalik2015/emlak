<?php
require_once __DIR__ . '/functions.php';
$user = get_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= h(APP_NAME) ?></title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="boots.css">  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  
  	<link href="https://fonts.googleapis.com/css2?family=SN+Pro:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="container">
      <h1><a href="index.php"><?= h(APP_NAME) ?></a></h1>
      <nav>
        <a href="index.php">Anasayfa</a>	  
		<a href="hakkimizda.php">Hakkımızda</a>
        <a href="emlak-listesi.php">Tüm İlanlar</a>
		<a href="satilik.php">Satılık </a>
		<a href="kiralik.php">Kiralık</a>
		<a href="arsa.php">Arsa</a>		
        <a href="agents.php">Acentalar</a>
		<a href="iletisim.php">İletişim</a>		
        <?php if ($user): ?>
        <a href="property_create.php">İlan Ekle</a>		
          <span class="muted">Merhaba, <?= h($user['username']) ?></span>
          <a href="logout.php">Çıkış</a>
        <?php else: ?>
          <a href="login.php">Giriş</a>
          <a href="register.php">Kayıt Ol</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="container">
    <?php if ($msg = flash_get('success')): ?>
      <div class="flash success"><?= h($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash_get('error')): ?>
      <div class="flash error"><?= h($msg) ?></div>
    <?php endif; ?>