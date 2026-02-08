<?php
require_once __DIR__ . '/functions.php';
$agents = $pdo->query("SELECT * FROM agents ORDER BY name")->fetchAll();
include 'header.php';
?>

<h2>Acentalar</h2>

<p><a href="agent_create.php">Yeni Acenta Ekle</a></p>

<?php if (empty($agents)): ?>
  <p>Hiç acenta bulunamadı.</p>
<?php else: ?>
  <table class="list">
    <thead><tr><th>Acenta Adı</th><th>Email</th><th>Phone</th><?php if ($user): ?><th>İşlemler</th><?php endif; ?>	</tr></thead>
    <tbody>
      <?php foreach ($agents as $a): ?>
        <tr>
          <td><?= h($a['name']) ?></td>
          <td><?= h($a['email']) ?></td>
          <td><?= h($a['phone']) ?></td>
		  
		  <?php if ($user): ?>
          <td>
            <a href="agent_edit.php?id=<?= $a['id'] ?>">Düzenle</a> |
            <a href="agent_delete.php?id=<?= $a['id'] ?>" onclick="return confirm('Delete agent?')">Sil</a>
          </td>
		  <?php endif; ?>	
		  
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

<?php include 'footer.php'; ?>