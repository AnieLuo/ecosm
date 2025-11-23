<?php
require_once __DIR__ . '/database.php';
include __DIR__ . '/includes/header.php';

$premios = Database::getPremios();
?>
<section>
  <h2>Premios y descuentos por reciclar</h2>
  <p>Supermercados locales que ofrecen incentivos por reciclar.</p>
  <?php if (count($premios) === 0): ?>
    <p>No hay promociones registradas.</p>
  <?php else: ?>
    <ul class="premios-list">
      <?php foreach ($premios as $p): ?>
        <li>
          <h4><?= htmlspecialchars($p['nombre_supermercado']) ?></h4>
          <p><?= nl2br(htmlspecialchars($p['descripcion'])) ?></p>
          <p>Oferta: <?= htmlspecialchars($p['oferta']) ?> — Contacto: <?= htmlspecialchars($p['contacto']) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
