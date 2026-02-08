  <?php
// Server-side "Recently Added For Sale" and "Recently Added For Rent"
// Usage: include __DIR__ . '/recently-added.php' in your index.php
// Requires db.php (PDO $pdo)

require_once __DIR__ . '/db.php'; // adjust path if needed

// --- Configure: table and column names ---
// properties table and the columns used
$table_opr = 'properties';
$cols_opr = [
    'id' => 'id',
    'title' => 'title',
    'price' => 'price',    
    'created_at' => 'created_at', // timestamp column for ordering properties
];

// property_images table and columns (adjust if your names differ)
$imageTable_opr = 'property_images';
$imagePropertyIdCol_opr = 'property_id';
$imagePathCol_opr = 'filename';     // column that stores image URL/path
$imageCreatedCol_opr = 'created_at';  // timestamp column for ordering images

// Helper to fetch last N listings for a given Turkish type label,
// and include the most-recent image (if any) for each property.
function fetch_recent_by_typf(PDO $pdo, string $table_opr, array $cols_opr, string $type, int $limit = 3, string $imageTable_opr = '', string $imagePropertyIdCol_opr = '', string $imagePathCol_opr = '', string $imageCreatedCol_opr = '') {
    // Build SQL with correlated subquery to get latest image path per property
    $sql_opr = sprintf(
        "SELECT p.%s AS id, p.%s AS title, p.%s AS price, " .
        "(SELECT img.%s FROM %s img WHERE img.%s = p.%s ORDER BY img.%s DESC LIMIT 1) AS thumbnail " .
        "FROM %s p WHERE p.`type` = :type and firsat='Evet' ORDER BY p.%s DESC LIMIT :limit",
        $cols_opr['id'], $cols_opr['title'], $cols_opr['price'],
        $imagePathCol_opr,            // image column returned by subquery
        $imageTable_opr,             // image table used by subquery
        $imagePropertyIdCol_opr,     // image table's FK column
        $cols_opr['id'],             // properties primary key to match
        $imageCreatedCol_opr,        // order images by created timestamp desc
        $table_opr,
        $cols_opr['created_at']
    );

    $stmt_opr = $pdo->prepare($sql_opr);
    $stmt_opr->bindValue(':type', $type, PDO::PARAM_STR);
    $stmt_opr->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt_opr->execute();
    return $stmt_opr->fetchAll(PDO::FETCH_ASSOC);
}

function f($t) { return htmlspecialchars((string)$t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Fetch latest 4 for both types
$forSale_opr = fetch_recent_by_typf($pdo, $table_opr, $cols_opr, 'Satılık', 3, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
$forRent_opr = fetch_recent_by_typf($pdo, $table_opr, $cols_opr, 'Kiralık', 3, $imageTable_opr, $imagePropertyIdCol_opr, $imagePathCol_opr, $imageCreatedCol_opr);
?>
<div class="recently-added-wrapper_opt">


  <section class="recent-section_opt">
<table width="93%" style="padding:0 30px;background-color:#dadfe6;margin:auto;">
<tr><td width="50%" align="left">
   <div class="bluebaslik" style="font-size:18px;"> Fırsat Satılıklar </div>
</td><td width="50%" align="right">
   <a href="satilik-firsatlar.php"><div class="bluebaslik"> Tüm Satılık Fırsatlar </div></a>
</td></tr></table>
    <div class="recent-grid_opt">
      <?php if (empty($forSale_opr)): ?>
        <p class="no-results">No listings found.</p>
      <?php else: foreach ($forSale_opr as $row_opr): ?>
        <?php
          $id_opr = $row_opr['id'];
          $title_opr = $row_opr['title'] ?? 'Untitled';
          $price_opr = $row_opr['price'] ?? '';
          $thumb_opr = $row_opr['thumbnail'] ?? ''; // now returned by subquery        
          // URL to listing detail — adjust if you use a different route
          $url_opr = 'view_property2.php?id=' . urlencode($id_opr);
        ?>
        <a class="recent-card_opt" href="<?php echo f($url_opr); ?>">
          <div class="thumb">
            <?php if ($thumb_opr): ?>
              <img src="uploads/<?php echo f($thumb_opr); ?>" alt="<?php echo f($title_opr); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title_opr); ?></h3>
            <p class="price"><?php echo number_format(f($price_opr),0,',','.'); ?> TL </p>     
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>
  </section>

  <section class="recent-section_opt">
  
<table width="93%" style="padding:0 30px;background-color:#dadfe6;margin:auto;">
<tr><td width="50%" align="left">
   <div class="bluebaslik" style="font-size:18px;blue;"> Fırsat Kiralıklar </div>
</td><td width="50%" align="right">
   <a href="kiralik-firsatlar.php"><div class="bluebaslik"> Tüm Kiralık Fırsatlar </div></a>
</td></tr></table>

    <div class="recent-grid_opt">
      <?php if (empty($forRent_opr)): ?>
        <p class="no-results">No listings found.</p>
      <?php else: foreach ($forRent_opr as $row_opr): ?>
        <?php
          $id_opr = $row_opr['id'];
          $title_opr = $row_opr['title'] ?? 'Untitled';
          $price_opr = $row_opr['price'] ?? '';
          $thumb_opr = $row_opr['thumbnail'] ?? '';        
          $url_opr = 'view_property2.php?id=' . urlencode($id_opr);
        ?>
        <a class="recent-card_opt" href="<?php echo f($url_opr); ?>">
          <div class="thumb">
            <?php if ($thumb_opr): ?>
              <img src="uploads/<?php echo f($thumb_opr); ?>" alt="<?php echo f($title_opr); ?>">
            <?php else: ?>
              <div class="no-thumb">No image</div>
            <?php endif; ?>
          </div>
          <div class="meta">
            <h3 class="title"><?php echo f($title_opr); ?></h3>
            <p class="price"><?php echo number_format(f($price_opr),0,',','.'); ?> TL </p>           
          </div>
        </a>
      <?php endforeach; endif; ?>
    </div>

  </section>
</div>

<!-- Minimal inline styles. You can move these to your CSS file -->
<style>
.recently-added-wrapper_opt { margin: 2rem auto; max-width:1200px; padding: 0 1rem; }
.recent-section_opt { margin-bottom: 2rem;}
.recent-section_opt h2 { font-size: 1.35rem; margin: 0 0 0.75rem; }
.recent-grid_opt { display:grid; padding:0 30px;grid-template-columns: repeat(auto-fill,minmax(230px,1fr)); gap:1rem; }
.recent-card_opt { display:block; border:1px solid #e6e6e6; border-radius:6px; overflow:hidden; text-decoration:none; color:inherit; background:#fff; }
.recent-card_opt .thumb { width:100%; height:150px; background:#f5f5f5; display:flex; align-items:center; justify-content:center; overflow:hidden; }
.recent-card_opt .thumb img { width:100%; height:100%; object-fit:cover; display:block; }
.recent-card_opt .no-thumb { color:#777; padding:0.75rem; }
.recent-card_opt .meta { padding:0.6rem 0.8rem; }
.recent-card_opt .title { margin:0 0 .35rem; font-size:0.65rem; }
.recent-card_opt .price { margin:0 0 .35rem; font-weight:500;font-size:14px; }
.recent-card_opt .info { margin:0; color:#666; font-size:0.9rem; }
@media (max-width:480px) { .recent-card_opt .thumb { height:120px; } }
</style>