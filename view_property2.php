<?php
require_once __DIR__ . '/functions.php';
$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$prop = find_property($pdo, $id);
if (!$prop) { flash_set('error','Property not found.'); header('Location: index.php'); exit; }
$images = get_property_images($pdo, $id);
include 'header2.php';
?>

<h2><?= h($prop['title']) ?></h2>


<div class="row">
<div class="col-md-7">


 <center>
<div class="column galleries-set1">
<div id="gallery2" class="gallery">	


<?php if (!empty($images)): ?>
  <div class="gallery">
    <?php foreach ($images as $img):
        $thumbFile = 'uploads/thumb_' . $img['filename'];
        $fullFile = 'uploads/' . $img['filename'];
        $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
        $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
    ?>
      <a href="<?= h($fullFile) ?>" rel='lightbox[gallery2]' title='<?= h($prop['title']) ?>'>
        <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb">
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if ($prop['province'] || $prop['district'] || $prop['neighborhood']): ?>
  <p><strong>Lokasyon:</strong>
    <?= h($prop['neighborhood'] ?: '') ?><?= ($prop['neighborhood'] && ($prop['district']||$prop['province'])) ? ', ' : '' ?>
    <?= h($prop['district'] ?: '') ?><?= ($prop['district'] && $prop['province']) ? ', ' : '' ?>
    <?= h($prop['province'] ?: '') ?>
  </p>




</div><!-- /gallery2 -->
</div><!--  /columns -->
</center>
<?php endif; ?>



<script type="text/javascript" src="js/jquery.1.2.3.js"></script>
<script type="text/javascript">jQuery.noConflict();</script> 
<!-- Add jQuery lightBox plugin script to the end of the DOM -->
<!-- Make sure there is a jQuery framework, loaded, before the plugin script loads -->
<script type="text/javascript" src="js/jquery.lightbox.min.js"></script>
<!-- Activate the jQuery lightBox plugin -->
<script type="text/javascript">
var $cakisma =  jQuery.noConflict();

$cakisma(function() {
	// When DOM is ready, attach the lightBox to the proper elements

	// Left column
	$cakisma('.galleries-set1 .gallery a').lightBox();

	// Right column
	$cakisma('#gallery4 a').lightBox();
	$cakisma('#gallery5 a').lightBox();
	$cakisma('#gallery6 a').lightBox();
});
</script>



</div>
<div class="col-md-5">

<br>
<p>
  <a href="property_edit.php?id=<?= $prop['id'] ?>"><span style="color:green;font-size:18px;font-weight:400;">Düzenle</span></a>
  <a href="property_delete.php?id=<?= $prop['id'] ?>" onclick="return confirm('Delete property?')"><span style="color:red;font-size:18px;font-weight:400;">Sil</span></a>
  <a href="index.php"><span style="color:#1E88E5;font-size:18px;font-weight:400;">Listeye Dön</span></a>
</p>


<p><strong>Id:</strong> <?= h($prop['id'] ?? '—') ?></p>
<p><strong>Başlık:</strong> <?= h($prop['title'] ?? '—') ?></p>


<p><strong>Kategori:</strong> <?= h($prop['category'] ?? '—') ?></p>
<p><strong>Oda Sayısı:</strong> <?= h($prop['rooms'] ?? '—') ?></p>
<p><strong>Metrekare (m2) :</strong> <?= $prop['area'] !== null ? number_format($prop['area'], 2) . ' m²' : '—' ?></p>
<p><strong>Fiyat:</strong> $<?= number_format($prop['price'], 2) ?></p>
<p><strong>Tip:</strong> <?= h($prop['type']) ?></p>
<p><strong>Durumu:</strong> <?= h($prop['status']) ?></p>
<p><strong>Adres:</strong> <?= h($prop['address']) ?></p>
<p><strong>Acenta:</strong> <?= h($prop['agent_name'] ?: '—') ?></p>
<p><strong>Ekleme Tarihi:</strong> <?= h($prop['created_at'] ?? '—') ?></p>
<p><strong>Güncelleme Tarihi:</strong> <?= h($prop['updated_at'] ?? '—') ?></p>
<p><strong>Vitrin (Öne Çıkanlar):</strong> <?= h($prop['slide']) ?></p>
<p><strong>Fırsat:</strong> <?= h($prop['firsat']) ?></p>
<hr>
<p><?= nl2br(h($prop['description'])) ?></p>


</div>
</div>


<br>

<p>
  <a href="property_edit.php?id=<?= $prop['id'] ?>"><span style="color:green;font-size:18px;font-weight:400;">Düzenle</span></a>
  <a href="property_delete.php?id=<?= $prop['id'] ?>" onclick="return confirm('Delete property?')"><span style="color:red;font-size:18px;font-weight:400;">Sil</span></a>
  <a href="index.php"><span style="color:#1E88E5;font-size:18px;font-weight:400;">Listeye Dön</span></a>
</p>


<?php include 'footer.php'; ?>





