<?php
require_once __DIR__ . '/database.php';
include __DIR__ . '/includes/header.php';

$query = $_GET['q'] ?? '';
$results = [];
if ($query !== '') {
    $results = Database::buscarWiki($query);
}
?>
<section>
  <h2>EcoWiki</h2>
  <p>Busca objetos y aprende cómo clasificarlos para reciclarlos correctamente.</p>

  <form method="get" action="wiki.php" class="search-form">
    <input type="text" name="q" placeholder="Buscar (ej. botella, papel...)" value="<?= htmlspecialchars($query) ?>">
    <button type="submit">Buscar</button>
  </form>

  <?php if ($query === ''): ?>
    <p>Escribe un artículo o vea la lista de items más comunes.</p>
  <?php else: ?>
    <h3>Resultados para "<?= htmlspecialchars($query) ?>"</h3>
    <?php if (count($results) === 0): ?>
      <p>No se encontraron artículos.</p>
    <?php else: ?>
      <ul class="wiki-list">
        <?php foreach ($results as $r): ?>
          <li>
            <strong><?= htmlspecialchars($r['nombre']) ?> (<?= htmlspecialchars($r['categoria']) ?>)</strong>
            <p><?= nl2br(htmlspecialchars($r['descripcion'])) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
