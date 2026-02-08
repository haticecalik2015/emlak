  <div style="color:#AF1315;font-size:20px;margin:5px 0;text-align:center;margin-bottom:30px;"> Arama </div>
  
  <form method="get" class="search" id="searchForm" action="arama-sonuc.php">
Başlık veya Adres
<label style="display:inline-block; margin-left:8px;">
  <input type="text" name="q" placeholder="Başlık veya adres ara" value="<?= h($search) ?>" style="width:250px;">
</label>
<br>

	<label style="display:inline-block; margin-left:8px;">
Kategori
  <select name="category"> 
    <option value="">Hepsi</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= h($c) ?>" <?= ($c === $categoryFilter) ? 'selected' : '' ?>><?= h($c) ?></option>
    <?php endforeach; ?>
  </select>
</label>

<br>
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

 <br>

  <!-- Location selects (province -> district -> neighborhood) -->
  <label style="display:inline-block; margin-left:8px;">
    Şehir
    <select name="province" id="provinceFilter">
      <option value="">Tüm şehirler</option>
    </select>
  </label>

<br>

  <label style="display:inline-block; margin-left:8px;">
    İlçe
    <select name="district" id="districtFilter" disabled>
      <option value="">Tüm ilçeler</option>
    </select>
  </label>

<br>

  <label style="display:inline-block; margin-left:8px;">
    Mahalle
    <select name="neighborhood" id="neighborhoodFilter" disabled>
      <option value="">Tüm mahalleler</option>
    </select>
  </label>
  
<br>
  
   <label style="display:inline-block; margin-left:8px;">
    En düşük fiyat
    <input type="text" name="min_price" placeholder="0" value="<?= h($minPrice) ?>" style="width:110px;">
  </label>

<br>

  <label style="display:inline-block; margin-left:8px;">
    En yüksek fiyat
    <input type="text" name="max_price" placeholder="Hepsi" value="<?= h($maxPrice) ?>" style="width:110px;">
  </label>

<br>
  <button type="submit" style="margin-left:8px;">Arama</button>
  <?php if ($search || $categoryFilter || $roomsFilter || $minPrice !== '' || $maxPrice !== '' || $provinceFilter || $districtFilter || $neighborhoodFilter): ?>
    <a href="index.php" style="margin-left:8px;">Temizle</a>
  <?php endif; ?>
</form>