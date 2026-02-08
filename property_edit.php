<?php
require_once __DIR__ . '/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: index.php'); exit; }
$prop = find_property($pdo, $id);
if (!$prop) { flash_set('error','İlan bulunamadı.'); header('Location: index.php'); exit; }

$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();
$existingImages = get_property_images($pdo, $id);
$categories = ['Konut', 'İşyeri','Arsa'];
$types = ['Satılık', 'Kiralık'];
$roomOptions = ['1+0','1+1','2+1','3+1','4+2','5+2','6+2','7+2'];
$slides = ['Evet', 'Hayır'];
$firsatlar = ['Evet', 'Hayır'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deleteIds = $_POST['delete_image_ids'] ?? [];
    if (!empty($deleteIds) && is_array($deleteIds)) {
        foreach ($deleteIds as $imgId) delete_property_image($pdo, (int)$imgId);
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    $rooms = $_POST['rooms'] ?? null;
    if ($rooms === '') $rooms = null;
    if ($rooms !== null && !in_array($rooms, $roomOptions, true)) {
        $errors[] = 'Geçersiz oda seçimi.';
    }
    $area = $_POST['area'] ?? null;
    if ($area !== null && $area !== '') {
        $areaClean = str_replace([',',' '], '', $area);
        if (!is_numeric($areaClean)) {
            $errors[] = 'Alan (m²) bir rakam olmalı.';
        } else {
            $area = number_format((float)$areaClean, 2, '.', '');
        }
    } else {
        $area = null;
    }

    $address = trim($_POST['address'] ?? '');
    $type = $_POST['type'] ?? 'Satılık';
    $status = $_POST['status'] ?? 'aktif';
    $agent_id = $_POST['agent_id'] ?: null;
    $category = $_POST['category'] ?? null;
    $slide = $_POST['slide'] ?? 'Hayır';
	$firsat = $_POST['firsat'] ?? 'Hayır';

    // location fields
    $province = trim($_POST['province'] ?? '') ?: null;
    $district = trim($_POST['district'] ?? '') ?: null;
    $neighborhood = trim($_POST['neighborhood'] ?? '') ?: null;

    if ($title === '') $errors[] = 'Başlık gerekli.';
    if (!is_numeric(str_replace([',','$',' '], '', $price))) $errors[] = 'Price must be a number.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE properties SET
            title = :title,
            description = :description,
            price = :price,
            address = :address,
            province = :province,
            district = :district,
            neighborhood = :neighborhood,
            category = :category,
            type = :type,
            status = :status,
            agent_id = :agent_id,
            rooms = :rooms,
            area = :area,
			slide = :slide,
			firsat=:firsat
			
            WHERE id = :id");
        $stmt->execute([
            ':title'=>$title, ':description'=>$description, ':price'=>$price,
            ':address'=>$address, ':province'=>$province, ':district'=>$district,
            ':neighborhood'=>$neighborhood, ':category'=>$category, ':type'=>$type,
            ':status'=>$status, ':agent_id'=>$agent_id, ':rooms'=>$rooms, ':area'=>$area,':slide'=>$slide,':firsat'=>$firsat,':id'=>$id
        ]);

        if (!empty($_FILES['images'])) handle_property_images_upload($pdo, $id, $_FILES['images'], 12); /* kaç adet resim yüklenecek */

        flash_set('success','Property updated.');
        header('Location: view_property2.php?id=' . $id);
        exit;
    }
} else {
    // populate form values from DB
    $_POST = $prop;
    $existingImages = get_property_images($pdo, $id);
}

include 'header.php';
?>

<h2>İlan Düzenle</h2>

<?php if (!empty($errors)): ?>
  <div class="flash error"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Başlık
    <input type="text" name="title" value="<?= h($_POST['title'] ?? '') ?>">
  </label>

  <label>Açıklama
    <textarea name="description"><?= h($_POST['description'] ?? '') ?></textarea>
  </label>

  <label>Fiyat
    <input type="text" name="price" value="<?= h($_POST['price'] ?? '') ?>">
  </label>

  <label>Oda Sayısı
    <select name="rooms">
      <option value="">— Seçiniz —</option>
      <?php
        $selVal = $_POST['rooms'] ?? $prop['rooms'] ?? '';
        foreach ($roomOptions as $opt):
      ?>
        <option value="<?= h($opt) ?>" <?= ($selVal === $opt) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Alan (m²)
    <input type="text" name="area" value="<?= h($_POST['area'] ?? $prop['area'] ?? '') ?>" placeholder="e.g. 120.50">
  </label>

  <label>Adres
    <input type="text" name="address" value="<?= h($_POST['address'] ?? $prop['address'] ?? '') ?>">
  </label>

  <label>Şehir
    <select name="province" id="provinceSelect"><option value="">— Şehir Seçiniz —</option></select>
  </label>

  <label>İlçe
    <select name="district" id="districtSelect" disabled><option value="">— İlçe Seçiniz —</option></select>
  </label>

  <label>Mahalle
    <select name="neighborhood" id="neighborhoodSelect" disabled><option value="">— Mahalle Seçiniz —</option></select>
  </label>


  <label>Tip
    <select name="type">
      <option value="">— Yok —</option>
      <?php foreach ($types as $t): ?>
        <option value="<?= h($t) ?>" <?= (($_POST['type'] ?? '') === $t) ? 'selected' : '' ?>><?= h($t) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  
    <label>Kategori
    <select name="category">
      <option value="">— Yok —</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= h($c) ?>" <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  
    <label>Acenta
    <select name="agent_id">
      <option value="">— Yok —</option>
      <?php foreach ($agents as $a): ?>
        <option value="<?= $a['id'] ?>" <?= (($_POST['agent_id'] ?? '') == $a['id']) ? 'selected' : '' ?>><?= h($a['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  <label>Vitrin (Öne Çıkanlar):
    <select name="slide">
      <option value="">— Yok —</option>
      <?php foreach ($slides as $sl): ?>
        <option value="<?= h($sl) ?>" <?= (($_POST['slide'] ?? '') === $sl) ? 'selected' : '' ?>><?= h($sl) ?></option>
      <?php endforeach; ?>
    </select>
  </label>
  
  <label>Fırsat:
    <select name="firsat">
      <option value="">— Yok —</option>
      <?php foreach ($firsatlar as $firsat): ?>
        <option value="<?= h($firsat) ?>" <?= (($_POST['firsat'] ?? '') === $firsat) ? 'selected' : '' ?>><?= h($firsat) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  
  
  <?php if (!empty($existingImages)): ?>
    <fieldset>
      <legend>Mevcut Resimler (silmek için işaretle)</legend>
      <div class="image-list">
        <?php foreach ($existingImages as $img):
            $thumbFile = 'uploads/thumb_' . $img['filename'];
            $fullFile = 'uploads/' . $img['filename'];
            $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
            $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
        ?>
          <label class="image-item">
          <input type="checkbox" name="delete_image_ids[]" value="<?= $img['id'] ?>">
            <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb">
            <div class="img-name"><?= h($img['original_name']) ?></div>
          </label>
        <?php endforeach; ?>
      </div>
    </fieldset>
  <?php endif; ?>

  <label>Resimler Ekle (jpg, png, gif; en fazla 12 resim, her resim max 5MB)
    <input type="file" name="images[]" accept="image/*" multiple>
  </label>

  <button type="submit">Kaydet</button>
  <a href="view_property2.php?id=<?= $id ?>">İptal</a>
</form>

<script>
(function(){
  fetch('turkey_locations.json').then(function(r){ return r.json(); }).then(function(data){
    var provinceSelect = document.getElementById('provinceSelect');
    var districtSelect = document.getElementById('districtSelect');
    var neighborhoodSelect = document.getElementById('neighborhoodSelect');

    Object.keys(data).forEach(function(prov){
      var opt = document.createElement('option');
      opt.value = prov; opt.textContent = prov;
      provinceSelect.appendChild(opt);
    });

    var selProvince = <?= json_encode($_POST['province'] ?? $prop['province'] ?? '') ?>;
    var selDistrict = <?= json_encode($_POST['district'] ?? $prop['district'] ?? '') ?>;
    var selNeighborhood = <?= json_encode($_POST['neighborhood'] ?? $prop['neighborhood'] ?? '') ?>;

    function populateDistricts(prov) {
      districtSelect.innerHTML = '<option value="">— Select district —</option>';
      neighborhoodSelect.innerHTML = '<option value="">— Select neighborhood —</option>';
      neighborhoodSelect.disabled = true;
      if (!prov || !data[prov]) { districtSelect.disabled = true; return; }
      Object.keys(data[prov]).forEach(function(d){
        var o = document.createElement('option'); o.value = d; o.textContent = d;
        districtSelect.appendChild(o);
      });
      districtSelect.disabled = false;
    }

    function populateNeighborhoods(prov, dist) {
      neighborhoodSelect.innerHTML = '<option value="">— Select neighborhood —</option>';
      if (!prov || !dist || !data[prov] || !data[prov][dist]) { neighborhoodSelect.disabled = true; return; }
      data[prov][dist].forEach(function(n){
        var o = document.createElement('option'); o.value = n; o.textContent = n;
        neighborhoodSelect.appendChild(o);
      });
      neighborhoodSelect.disabled = false;
    }

    provinceSelect.addEventListener('change', function(){ populateDistricts(this.value); });
    districtSelect.addEventListener('change', function(){ populateNeighborhoods(provinceSelect.value, this.value); });

    if (selProvince) {
      provinceSelect.value = selProvince; populateDistricts(selProvince);
      if (selDistrict) { districtSelect.value = selDistrict; populateNeighborhoods(selProvince, selDistrict); if (selNeighborhood) neighborhoodSelect.value = selNeighborhood; }
    }
  }).catch(function(err){ console.error('Failed to load turkey_locations.json', err); });
})();
</script>

<?php include 'footer.php'; ?>