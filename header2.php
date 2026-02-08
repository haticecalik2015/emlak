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
  
  
  
	<!-- Add jQuery lightBox plugin stylesheet in the <head>. This styles the lightbox itself, not your gallery thumbnails. -->
	<link rel="stylesheet" type="text/css" href="css/jquery.lightbox.css" media="screen" />




	<style type="text/css">
		/* jQuery lightBox plugin - Gallery thumbnails styles */
		* {
			-webkit-box-sizing: border-box;
			-moz-box-sizing: border-box;
			box-sizing: border-box;
			border-radius: 0px;
		}
		#lightbox-container-image-data-box,
		.gallery img {
			/* Revert to default box-sizing for the data-box and the images */
			-webkit-box-sizing: content-box;
			-moz-box-sizing: content-box;
			box-sizing: content-box;
			 border: 1px solid #ddd;
  border-radius: 0px;
  padding: 5px;
  box-shadow: 0 0 2px 1px rgba(196, 196, 196, 0.5);
		}
		.gallery {
			background-color: transparent;
			padding: 10px;
			width: 100%;
		}
		.gallery ul {
		    list-style: none;
			padding: 0;
			margin: 0;
		}
		.gallery ul li { display: inline; }
		.gallery ul img {
			border-style: solid;
			border-color: #444;
			border-width: 5px 5px 20px;
		}
		.gallery ul a {
			text-decoration: none;
		}
		.gallery ul a:hover img {
			border-color: #fff;
			color: #fff;
		}
		.gallery ul a:hover { color: #fff; }
		.columns:before,
		.columns:after {
			content: " ";
			display: table;
		}
		.columns:after {
			clear: both;
		}
		.columns {
			*zoom: 1;
			margin-left: -25px;
			margin-right: -25px;
		}
		
	</style>
	
	
	
	
</head>
<body>
  <header>
    <div class="container">
      <h1><a href="index.php"><?= h(APP_NAME) ?></a></h1>
      <nav>
	    <a href="index.php">Anasayfa</a>
		<a href="hakkimizda.php">Hakkımızda</a>		
        <a href="emlak-listesi.php">Tüm İlanlar</a>
		<a href="satilik.php">Satılık</a>
		<a href="kiralik.php">Kiralık</a>
		<a href="arsa.php">Arsa</a>		
        <a href="agents.php">Acentalar</a>
		<a href="iletisim.php">İletişim</a>	
		<a href="property_create.php">İlan Ekle</a>
        <?php if ($user): ?>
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