<?php
require_once __DIR__ . '/functions.php';
require_login();

$agents = $pdo->query("SELECT id, name FROM agents ORDER BY name")->fetchAll();
$categories = ['Konut', 'İşyeri','Arsa'];
$types = ['Satılık', 'Kiralık'];
$roomOptions = ['1+0','1+1','2+1','3+1','4+2','5+2','6+2','7+2'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
	$ada = $_POST['ada'] ?? 0;
	$parsel = $_POST['parsel'] ?? 0;	
    $address = trim($_POST['address'] ?? '');
    $type = $_POST['type'] ?? 'sale';
    $status = $_POST['status'] ?? 'aktif';
    $agent_id = $_POST['agent_id'] ?: null;
    $category = $_POST['category'] ?? null;

    // rooms and area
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

    if ($title === '') $errors[] = 'Başlık gerekli.';
    if (!is_numeric(str_replace([',','$',' '], '', $price))) $errors[] = 'Fiyat bir sayı olmalıdır.';
	if (!is_numeric(str_replace([',','$',' '], '', $ada))) $errors[] = 'Ada bir sayı olmalıdır.';
	if (!is_numeric(str_replace([',','$',' '], '', $parsel))) $errors[] = 'Parsel bir sayı olmalıdır.';	
	

    // location fields
    $province = trim($_POST['province'] ?? '') ?: null;
    $district = trim($_POST['district'] ?? '') ?: null;
    $neighborhood = trim($_POST['neighborhood'] ?? '') ?: null;

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO properties
            (title, description, price, ada, parsel, address, province, district, neighborhood, category, type, status, agent_id, rooms, area)
            VALUES (:title, :description, :price, :ada,:parsel,:address, :province, :district, :neighborhood, :category, :type, :status, :agent_id, :rooms, :area)");
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,
            ':ada' => $ada,
			':parsel' => $parsel,
            ':address' => $address,
            ':province' => $province,
            ':district' => $district,
            ':neighborhood' => $neighborhood,
            ':category' => $category,
            ':type' => $type,
            ':status' => $status,
            ':agent_id' => $agent_id,
            ':rooms' => $rooms,
            ':area' => $area,
        ]);
        $propertyId = $pdo->lastInsertId();

        if (!empty($_FILES['images'])) {
            handle_property_images_upload($pdo, $propertyId, $_FILES['images'], 12); /* kaç adet resim yüklenecek */
        }

        flash_set('success', 'İlan eklendi.');
        header('Location: index.php');
        exit;
    }
}

include 'header.php';
?>

<h2>İlan Ekle</h2>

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
      <?php foreach ($roomOptions as $opt): ?>
        <option value="<?= h($opt) ?>" <?= (($_POST['rooms'] ?? '') === $opt) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Alan (m²)
    <input type="text" name="area" value="<?= h($_POST['area'] ?? '') ?>" placeholder="örnek: 120.50">
  </label>

  <label>Addes
    <input type="text" name="address" value="<?= h($_POST['address'] ?? '') ?>">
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


  <label>Ada
    <input type="text" name="ada" value="<?= h($_POST['ada'] ?? '') ?>">
  </label>
  
    <label>Parsel
    <input type="text" name="parsel" value="<?= h($_POST['parsel'] ?? '') ?>">
  </label>
  
  <label>Kategori
    <select name="category">
      <option value="">— Yok —</option>
      <?php foreach ($categories as $c): ?>
        <option value="<?= h($c) ?>" <?= (($_POST['category'] ?? '') === $c) ? 'selected' : '' ?>><?= h($c) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Tip
    <select name="type">
      <option value="">— Yok —</option>
      <?php foreach ($types as $t): ?>
        <option value="<?= h($t) ?>" <?= (($_POST['type'] ?? '') === $t) ? 'selected' : '' ?>><?= h($t) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

  <label>Durum
    <select name="status">
      <option value="available" <?= (($_POST['status'] ?? '') === 'aktif') ? 'selected' : '' ?>>Aktif</option>
      <option value="sold" <?= (($_POST['status'] ?? '') === 'satildi') ? 'selected' : '' ?>>Satıldı</option>
      <option value="rented" <?= (($_POST['status'] ?? '') === 'kiralandi') ? 'selected' : '' ?>>Kiralandı</option>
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

  <label>Resimler (jpg, png, gif; en fazla 12 resim, her resim max 5MB)
    <input type="file" name="images[]" accept="image/*" multiple>
  </label>

  <button type="submit">İlan Ekle</button>
  <a href="index.php">İptal</a>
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

    var selProvince = <?= json_encode($_POST['province'] ?? '') ?>;
    var selDistrict = <?= json_encode($_POST['district'] ?? '') ?>;
    var selNeighborhood = <?= json_encode($_POST['neighborhood'] ?? '') ?>;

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