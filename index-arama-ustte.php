<?php
require_once __DIR__ . '/functions.php';

// simple search + advanced filters including location (Türkiye)
$search = trim($_GET['q'] ?? '');
$categoryFilter = $_GET['category'] ?? '';
$roomsFilter = trim($_GET['rooms'] ?? '');             // new rooms filter
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'created_desc';

// location filters from GET
$provinceFilter = trim($_GET['province'] ?? '');
$districtFilter = trim($_GET['district'] ?? '');
$neighborhoodFilter = trim($_GET['neighborhood'] ?? '');

$errors = []; // collect validation errors to show in the UI

// allowed categories and sort options (include rooms/area sorts)
$categories = ['Konut', 'İşyeri','Arsa'];
$roomOptions = ['1+0','1+1','2+1','3+1','4+2','5+2','6+2','7+2']; // room select options
$allowedSorts = [
    'price_asc','price_desc',
    'rooms_asc','rooms_desc',
    'area_asc','area_desc',
    'created_desc'
];

// pagination settings
$perPage = 4;
$page = max(1, (int)($_GET['page'] ?? 1));

// Load Turkey locations JSON if available for server-side validation
$locationsFile = __DIR__ . '/turkey_locations.json';
$turkeyLocations = [];
if (is_file($locationsFile)) {
    $raw = @file_get_contents($locationsFile);
    $turkeyLocations = $raw ? json_decode($raw, true) : [];
    if (!is_array($turkeyLocations)) $turkeyLocations = [];
}

// Normalize and validate price inputs
$minPriceVal = null;
$maxPriceVal = null;

if ($minPrice !== '') {
    $minClean = str_replace([',', '$', ' '], '', $minPrice);
    if (!is_numeric($minClean)) {
        $errors[] = 'Minimum fiyat geçerli bir rakam olmalıdır.';
    } else {
        $minPriceVal = (float)$minClean;
    }
}

if ($maxPrice !== '') {
    $maxClean = str_replace([',', '$', ' '], '', $maxPrice);
    if (!is_numeric($maxClean)) {
        $errors[] = 'Maksimum fiyat geçerli bir sayı olmalıdır.';
    } else {
        $maxPriceVal = (float)$maxClean;
    }
}

if ($minPriceVal !== null && $maxPriceVal !== null && $minPriceVal > $maxPriceVal) {
    $errors[] = 'Minimum fiyat, maksimum fiyattan büyük olamaz.';
}

// Validate rooms filter
if ($roomsFilter !== '' && !in_array($roomsFilter, $roomOptions, true)) {
    // ignore invalid rooms filter (could also add an error)
    $roomsFilter = '';
}

// Validate location filters against JSON (if present). If invalid, ignore them.
$validProvince = false;
$validDistrict = false;
$validNeighborhood = false;

if ($provinceFilter !== '') {
    if (isset($turkeyLocations[$provinceFilter])) {
        $validProvince = true;
    } else {
        $provinceFilter = '';
    }
}

if ($districtFilter !== '' && $validProvince) {
    if (isset($turkeyLocations[$provinceFilter][$districtFilter])) {
        $validDistrict = true;
    } else {
        $districtFilter = '';
    }
}

if ($neighborhoodFilter !== '' && $validProvince && $validDistrict) {
    if (in_array($neighborhoodFilter, $turkeyLocations[$provinceFilter][$districtFilter], true)) {
        $validNeighborhood = true;
    } else {
        $neighborhoodFilter = '';
    }
}

// build base query parts and params
$whereParts = [];
$params = [];

if ($search !== '') {
    $whereParts[] = "(p.title LIKE :q OR p.address LIKE :q)";
    $params[':q'] = "%$search%";
}

if ($categoryFilter !== '' && in_array($categoryFilter, $categories, true)) {
    $whereParts[] = "p.category = :category";
    $params[':category'] = $categoryFilter;
}

// rooms filter
if ($roomsFilter !== '') {
    $whereParts[] = "p.rooms = :rooms";
    $params[':rooms'] = $roomsFilter;
}

// price filters
if ($minPriceVal !== null) {
    $whereParts[] = "p.price >= :min_price";
    $params[':min_price'] = $minPriceVal;
}
if ($maxPriceVal !== null) {
    $whereParts[] = "p.price <= :max_price";
    $params[':max_price'] = $maxPriceVal;
}

// location filters (use COLLATE to avoid collation mix issues; preferred to fix DB collation permanently)
if ($provinceFilter !== '') {
    $whereParts[] = "p.province COLLATE utf8mb4_general_ci = :province";
    $params[':province'] = $provinceFilter;
}
if ($districtFilter !== '') {
    $whereParts[] = "p.district COLLATE utf8mb4_general_ci = :district";
    $params[':district'] = $districtFilter;
}
if ($neighborhoodFilter !== '') {
    $whereParts[] = "p.neighborhood COLLATE utf8mb4_general_ci = :neighborhood";
    $params[':neighborhood'] = $neighborhoodFilter;
}

$where = '';
if (!empty($whereParts)) {
    $where = 'WHERE ' . implode(' AND ', $whereParts);
}

// Determine ORDER BY (rooms uses CASE to enforce option order)
$sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_desc';

$roomsOrderCase = "CASE p.rooms
    WHEN '1+0' THEN 1
    WHEN '1+1' THEN 2
    WHEN '2+1' THEN 3
    WHEN '3+1' THEN 4
    WHEN '4+2' THEN 5
    WHEN '5+2' THEN 6
    WHEN '6+2' THEN 7
    WHEN '7+2' THEN 8
    ELSE 999 END";

switch ($sort) {
    case 'price_asc':
        $orderBy = 'p.price ASC';
        break;
    case 'price_desc':
        $orderBy = 'p.price DESC';
        break;
    case 'rooms_asc':
        $orderBy = $roomsOrderCase . ' ASC';
        break;
    case 'rooms_desc':
        $orderBy = $roomsOrderCase . ' DESC';
        break;
    case 'area_asc':
        $orderBy = 'p.area ASC';
        break;
    case 'area_desc':
        $orderBy = 'p.area DESC';
        break;
    default:
        $orderBy = 'p.created_at DESC';
        break;
}

// count total rows
$countSql = "SELECT COUNT(*) AS c FROM properties p $where";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalRow = $stmt->fetch();
$total = $totalRow ? (int)$totalRow['c'] : 0;

$totalPages = $total > 0 ? (int)ceil($total / $perPage) : 1;
if ($page > $totalPages) $page = $totalPages;

$offset = ($page - 1) * $perPage;

// fetch page rows with join and ordering
$sql = "SELECT p.*, a.name AS agent_name
        FROM properties p
        LEFT JOIN agents a ON p.agent_id = a.id
        $where
        ORDER BY $orderBy
        LIMIT :offset, :limit";
$stmt = $pdo->prepare($sql);

// bind params
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v, PDO::PARAM_STR);
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->execute();

$properties = $stmt->fetchAll();

include 'header.php';

// helper to build page URL preserving query, filters, sort and location (added $rooms)
function page_url($pageNum, $search, $category, $minPrice, $maxPrice, $sort, $rooms, $province, $district, $neighborhood) {
    $qs = [];
    if ($search !== '') $qs['q'] = $search;
    if ($category !== '') $qs['category'] = $category;
    if ($minPrice !== '') $qs['min_price'] = $minPrice;
    if ($maxPrice !== '') $qs['max_price'] = $maxPrice;
    if ($sort !== '') $qs['sort'] = $sort;
    if ($rooms !== '') $qs['rooms'] = $rooms;
    if ($province !== '') $qs['province'] = $province;
    if ($district !== '') $qs['district'] = $district;
    if ($neighborhood !== '') $qs['neighborhood'] = $neighborhood;
    $qs['page'] = $pageNum;
    return 'index.php?' . http_build_query($qs);
}
?>


<div style="color:#AF1315;font-size:24px;margin:5px 0;"> Vitrin (Öne Çıkanlar) </div>
<?php /* include "slide/index.html"; */ ?>
<iframe src="slide.php" width="100%" scrolling="no" height="400" frameborder="0"></iframe>
<br><br>

<!-- <h2>Özellikler</h2> -->

<?php if (!empty($errors)): ?>
  <div class="flash error">
    <ul>
      <?php foreach ($errors as $e): ?>
        <li><?= h($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="get" class="search" id="searchForm" action="arama-sonuc.php">

<label style="display:inline-block; margin-left:8px;">
  <input type="text" name="q" placeholder="Başlık veya adres ara" value="<?= h($search) ?>">
</label>
	<label style="display:inline-block; margin-left:8px;">
Kategori
  <select name="category"> 
    <option value="">Hepsi</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= h($c) ?>" <?= ($c === $categoryFilter) ? 'selected' : '' ?>><?= h($c) ?></option>
    <?php endforeach; ?>
  </select>
</label>

  <!-- Rooms filter -->
  <label style="display:inline-block; margin-left:8px;">
    Oda Sayısı
    <select name="rooms">
      <option value="">Hepsi</option>
      <?php foreach ($roomOptions as $opt): ?>
        <option value="<?= h($opt) ?>" <?= ($opt === $roomsFilter) ? 'selected' : '' ?>><?= h($opt) ?></option>
      <?php endforeach; ?>
    </select>
  </label>

 

  <!-- Location selects (province -> district -> neighborhood) -->
  <label style="display:inline-block; margin-left:8px;">
    Şehir
    <select name="province" id="provinceFilter">
      <option value="">Tüm şehirler</option>
    </select>
  </label>

  <label style="display:inline-block; margin-left:8px;">
    İlçe
    <select name="district" id="districtFilter" disabled>
      <option value="">Tüm ilçeler</option>
    </select>
  </label>

  <label style="display:inline-block; margin-left:8px;">
    Mahalle
    <select name="neighborhood" id="neighborhoodFilter" disabled>
      <option value="">Tüm mahalleler</option>
    </select>
  </label>
  

  
   <label style="display:inline-block; margin-left:8px;">
    En düşük fiyat
    <input type="text" name="min_price" placeholder="0" value="<?= h($minPrice) ?>" style="width:110px;">
  </label>

  <label style="display:inline-block; margin-left:8px;">
    En yüksek fiyat
    <input type="text" name="max_price" placeholder="Hepsi" value="<?= h($maxPrice) ?>" style="width:110px;">
  </label>

  <button type="submit" style="margin-left:8px;">Arama</button>
  <?php if ($search || $categoryFilter || $roomsFilter || $minPrice !== '' || $maxPrice !== '' || $provinceFilter || $districtFilter || $neighborhoodFilter): ?>
    <a href="index.php" style="margin-left:8px;">Temizle</a>
  <?php endif; ?>
</form>


<br><br>

<?php
// compute toggle sorts and indicators for price, rooms and area
$priceToggle = ($sort === 'price_asc') ? 'price_desc' : 'price_asc';
$roomsToggle = ($sort === 'rooms_asc') ? 'rooms_desc' : 'rooms_asc';
$areaToggle  = ($sort === 'area_asc')  ? 'area_desc'  : 'area_asc';

$priceIndicator = $sort === 'price_asc' ? ' ↑' : ($sort === 'price_desc' ? ' ↓' : '');
$roomsIndicator = $sort === 'rooms_asc' ? ' ↑' : ($sort === 'rooms_desc' ? ' ↓' : '');
$areaIndicator  = $sort === 'area_asc'  ? ' ↑' : ($sort === 'area_desc'  ? ' ↓' : '');
?>

<?php if (empty($properties)): ?>
  <p>Hiçbir emlak bulunamadı.</p>
<?php else: ?>

<!--
  <table class="list">
    <thead>
      <tr>
	  <th>Id</th>
        <th>Başlık</th>
        <th>Kategori</th>
        <th>Tip</th>
        <th>
          <a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $roomsToggle, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">Oda Sayısı<?= $roomsIndicator ?></a>
        </th>
        <th>
          <a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $priceToggle, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">Fiyat<?= $priceIndicator ?></a>
        </th>
        <th>
          <a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $areaToggle, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">Alan (m²)<?= $areaIndicator ?></a>
        </th>
        <th>Acenta</th>
		<th>Şehir</th>
		<th>İlçe</th>
		<th>Mahalle</th>
		<th>Durum</th>
		<th>Oluşturuldu</th>
		<th>Değiştirildi</th>		
		
        <th>Eylemler</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($properties as $p): ?>
        <tr>
		 <td><a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['id']) ?></a></td>
          <td><a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['title']) ?></a></td>
          <td><?= h($p['category'] ?? '—') ?></td>
          <td><?= h($p['type']) ?></td>
          <td><?= h($p['rooms'] ?? '—') ?></td>
          <td>$<?= number_format($p['price'], 0) ?></td>
          <td><?= $p['area'] !== null ? number_format($p['area'], 0) . ' m²' : '—' ?></td>
          <td><?= h($p['agent_name'] ?: '—') ?></td>
		  <td><?= h($p['province'] ?: '—') ?></td>
		  <td><?= h($p['district'] ?: '—') ?></td>
		  <td><?= h($p['neighborhood'] ?: '—') ?></td>
		  <td><?= h($p['status'] ?: '—') ?></td>
		  <td><?= h($p['created_at'] ?: '—') ?></td>
		  <td><?= h($p['updated_at'] ?: '—') ?></td>
          <td>
            <a href="property_edit.php?id=<?= $p['id'] ?>">Düzenle</a> |
            <a href="property_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete property?')">Sil</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  -->
  
  
  
  
  <div style="color:#AF1315;font-size:20px;margin:5px 0;text-align:center;margin-bottom:30px;">  Aktif İlanlar </div>
  
  
     
  <div class="row">

 <?php foreach ($properties as $p): ?>
<div class="col-md-3">




<!-- İPTAL Tüm resimler gerekirse kullan başla
  <?php 
  $id = h($p['id']);
  $images = get_property_images($pdo, $id);
  
  if (!empty($images)): ?>
  <div class="gallery">
    <?php foreach ($images as $img):
        $thumbFile = 'uploads/thumb_' . $img['filename'];
        $fullFile = 'uploads/' . $img['filename'];
        $thumbExists = is_file(__DIR__ . '/' . $thumbFile);
        $thumbSrc = $thumbExists ? $thumbFile : $fullFile;
    ?>
      <a href="<?= h($fullFile) ?>" target="_blank">
        <img src="<?= h($thumbSrc) ?>" alt="<?= h($img['original_name']) ?>" class="thumb2">
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?> İPTAL Tüm resimler gerekirse kullan son -->





<?php
/* $dbh2 = new PDO("mysql:host=$hostname;dbname=$db; charset=utf8", $username, $password); */
$dbh2sorgu=$pdo->query("SELECT * FROM property_images where property_id=$id order by id desc limit 1");

if (is_array($dbh2sorgu) || is_object($dbh2sorgu))
{
    
foreach($dbh2sorgu as $row3) {
    ?>
	
	<a href="view_property2.php?id=<?= $p['id'] ?>"><img src=uploads/<?php echo $row3['filename']; ?> width="90%" style="object-fit:cover;height:250px;"></a>
	
<?php } } ?>



</div>
 <div class="col-md-3"> 
<table>



<tr height="50">
<td class="icerik" style="font-size:18px;color:#FB8C00;">
<!--<b> Başlık:</b> --> <a href="view_property2.php?id=<?= $p['id'] ?>"> <span style="color:#FB8C00;font-size:14px;"><?= h($p['title']) ?></span></a>
</td>
 
</tr>

<!--
<tr>
<td class="icerik">
<b> Kayıt No:</b> <a href="view_property.php?id=<?= $p['id'] ?>"><?= h($p['id']) ?></a>
</td>

</tr>-->


<tr>


<td class="icerik">
<b> Kategori: </b> <?= h($p['category'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<b> Tip: </b> <?= h($p['type']) ?>
  </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $roomsToggle, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp  <span style="color:#1E88E5;"><b> Oda Sayısı</b></span> <?= $roomsIndicator ?></a>

 <?= h($p['rooms'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $priceToggle, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5;"><b> Fiyat </b></span> <?= $priceIndicator ?></a>

 <?= number_format($p['price'], 0) ?> TL
  </td>
 
</tr>
<tr>
<td class="icerik">
<a href="<?= h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $areaToggle, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"> <img src="assets/img/az-za.png" height="15"> &nbsp <span style="color:#1E88E5;"><b> Alan (m²) </b></span> <?= $areaIndicator ?></a>

<?= $p['area'] !== null ? number_format($p['area'], 0) . ' m²' : '—' ?>
</td>

</tr><!--<tr>

<td class="icerik">
<?/* = h($p['agent_name'] ?: '—') */ ?>
</td>

</tr>--><tr>

<td class="icerik">
<b> Şehir: </b> <?= h($p['province'] ?: '—') ?>
  <br>
<b> İlçe: </b> <?= h($p['district'] ?: '—') ?>
 <br>
<b> Mahalle: </b> <?= h($p['neighborhood'] ?: '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<b> Durum: </b> <?= h($p['status'] ?: '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<b> Oluşturulma: </b> <span style="font-size:12px;font-family:calibri;">
<?php 
$oDate = new DateTime(h($p['created_at'] ?: '—'));
/* $sDate = $oDate->format("Y-m-d H:i:s"); */ 
$o2Date = $oDate->format("Y-m-d");
?>
<?/*= h($p['created_at'] ?: '—') */ ?>
<?php echo $o2Date; ?>
</span>

 </td>
 
</tr><tr>

<td class="icerik">
<b> Güncelleme: </b> <span style="font-size:12px;font-family:calibri;">
<?php 
$dDate = new DateTime(h($p['updated_at'] ?: '—'));
$d2Date = $oDate->format("Y-m-d");
?>
<?php echo $d2Date; ?>

<?/* = h($p['updated_at'] ?: '—') */ ?></span>	
  </td>
 
</tr><tr>


<td class="icerik">
<b> Vitrin (Öne Çıkanlar): </b> <?= h($p['slide'] ?? '—') ?>
 </td>
 
</tr><tr>

<td class="icerik">
<a href="property_edit.php?id=<?= $p['id'] ?>"><span style="color:green;font-size:18px;font-weight:800;"> Düzenle </span></a>  |
<a href="property_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete property?')"><span style="color:red;font-size:18px;font-weight:800;"> Sil </span></a>
<br><br>
</td></tr></table>
  
 

 </div>
     <?php endforeach; ?>
  </div>  


<div style="clear:both;"><br><br></div>




  <!-- Pagination -->
  <?php if ($totalPages > 1): ?>
    <nav class="pagination" aria-label="Property list pages">
      <?php if ($page > 1): ?>
        <a class="page-prev" href="<?= h(page_url($page - 1, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">&laquo; Önceki</a>
      <?php else: ?>
        <span class="page-disabled">&laquo; Önceki</span>
      <?php endif; ?>

      <?php
        $start = max(1, $page - 2);
        $end = min($totalPages, $page + 2);

        if ($start > 1) {
            echo '<a class="page-num" href="' . h(page_url(1, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) . '">1</a>';
            if ($start > 2) echo '<span class="page-ellipsis">…</span>';
        }

        for ($i = $start; $i <= $end; $i++):
          if ($i === $page):
      ?>
            <span class="page-current"><?= $i ?></span>
          <?php else: ?>
            <a class="page-num" href="<?= h(page_url($i, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor;

        if ($end < $totalPages) {
            if ($end < $totalPages - 1) echo '<span class="page-ellipsis">…</span>';
            echo '<a class="page-num" href="' . h(page_url($totalPages, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) . '">' . $totalPages . '</a>';
        }
      ?>

      <?php if ($page < $totalPages): ?>
        <a class="page-next" href="<?= h(page_url($page + 1, $search, $categoryFilter, $minPrice, $maxPrice, $sort, $roomsFilter, $provinceFilter, $districtFilter, $neighborhoodFilter)) ?>">Sonraki &raquo;</a>
      <?php else: ?>
        <span class="page-disabled">Sonraki &raquo;</span>
      <?php endif; ?>
    </nav>

<br><br>
    <!-- <p class="page-summary">Gösterilen sayfa:<b> <?= $page ?> </b>&nbsp&nbsp Toplam sayfa: <?= $totalPages ?> — --> Toplam kayıt: <?= $total ?>  <!-- <?= $total !== 1 ? 's' : '' ?></p>--> 
  <?php endif; ?>

<?php endif; ?>







<!-- Client-side: populate province/district/neighborhood selects from turkey_locations.json and preselect values -->
<script>
(function(){
  var provSel = document.getElementById('provinceFilter');
  var distSel = document.getElementById('districtFilter');
  var neighSel = document.getElementById('neighborhoodFilter');

  var selProvince = <?= json_encode($provinceFilter) ?>;
  var selDistrict = <?= json_encode($districtFilter) ?>;
  var selNeighborhood = <?= json_encode($neighborhoodFilter) ?>;

  fetch('turkey_locations.json')
    .then(function(r){ return r.json(); })
    .then(function(data){
      // populate provinces
      Object.keys(data).forEach(function(p){
        var o = document.createElement('option');
        o.value = p; o.textContent = p;
        provSel.appendChild(o);
      });

      function populateDistricts(p){
        distSel.innerHTML = '<option value="">Tüm İlçeler</option>';
        neighSel.innerHTML = '<option value="">Tüm mahalleler</option>';
        neighSel.disabled = true;
        if (!p || !data[p]) { distSel.disabled = true; return; }
        Object.keys(data[p]).forEach(function(d){
          var od = document.createElement('option');
          od.value = d; od.textContent = d;
          distSel.appendChild(od);
        });
        distSel.disabled = false;
      }
      function populateNeighborhoods(p,d){
        neighSel.innerHTML = '<option value="">Tüm mahalleler</option>';
        if (!p || !d || !data[p] || !data[p][d]) { neighSel.disabled = true; return; }
        data[p][d].forEach(function(n){
          var on = document.createElement('option');
          on.value = n; on.textContent = n;
          neighSel.appendChild(on);
        });
        neighSel.disabled = false;
      }

      provSel.addEventListener('change', function(){
        populateDistricts(this.value);
      });
      distSel.addEventListener('change', function(){
        populateNeighborhoods(provSel.value, this.value);
      });

      // preselect if values supplied
      if (selProvince) {
        provSel.value = selProvince;
        populateDistricts(selProvince);
        if (selDistrict) {
          distSel.value = selDistrict;
          populateNeighborhoods(selProvince, selDistrict);
          if (selNeighborhood) neighSel.value = selNeighborhood;
        }
      }
    })
    .catch(function(err){
      console.error('Failed to load turkey_locations.json', err);
    });
})();
</script>

  </main>
  
  
<div style="padding:60px 0;"><?php include __DIR__ . '/recently-added.php'; ?></div>


<?php include 'footer.php'; ?>