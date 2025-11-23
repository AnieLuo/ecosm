<?php
require_once __DIR__ . '/database.php';
include __DIR__ . '/includes/header.php';

$noticias = Database::getNoticias(5);
$metricas = Database::getMetricasUltimosDias(7);

// Prepara datos para gráfico simple (array)
$fechas = [];
$recolectadas = [];
$recicladas = [];
$porcentajes = [];

foreach ($metricas as $m) {
    $fechas[] = date('d M', strtotime($m['fecha']));
    $recolectadas[] = (float)$m['toneladas_recolectadas'];
    $recicladas[] = (float)$m['toneladas_recicladas'];
    $porcentaje = $m['toneladas_recolectadas'] > 0 ? 
        round(($m['toneladas_recicladas'] / $m['toneladas_recolectadas']) * 100, 1) : 0;
    $porcentajes[] = $porcentaje;
}

// Calcular métricas resumen
$total_recolectada = array_sum($recolectadas);
$total_reciclada = array_sum($recicladas);
$porcentaje_promedio = $total_recolectada > 0 ? 
    round(($total_reciclada / $total_recolectada) * 100, 1) : 0;
?>
<section>
  <h2>Bienvenido a Eco SM</h2>
  <p>
    Eco SM permite a los ciudadanos cooperar en el manejo de residuos sólidos del distrito de San Miguelito.
    La generación diaria de basura excede la capacidad de recolección: hay vertederos ilegales, poca cultura de reciclaje y problemas de salubridad.
    Con esta plataforma buscamos informar, mapear puntos limpios, incentivar premios locales y ofrecer un canal para reportar problemas.
  </p>
</section>

<!-- Métricas Resumen -->
<section>
  <h3>Métricas del Sistema</h3>
  <div class="metricas-resumen">
    <div class="metrica-card">
      <h4>Total Recolectado (7 días)</h4>
      <p class="metrica-numero"><?= number_format($total_recolectada, 1) ?> ton</p>
    </div>
    <div class="metrica-card">
      <h4>Total Reciclado (7 días)</h4>
      <p class="metrica-numero"><?= number_format($total_reciclada, 1) ?> ton</p>
    </div>
    <div class="metrica-card">
      <h4>Tasa de Reciclaje</h4>
      <p class="metrica-numero"><?= $porcentaje_promedio ?>%</p>
    </div>
    <div class="metrica-card">
      <h4>Promedio Diario</h4>
      <p class="metrica-numero"><?= number_format($total_recolectada/7, 1) ?> ton/día</p>
    </div>
  </div>
</section>

<section>
  <h3>Noticias</h3>
  <?php foreach ($noticias as $n): ?>
    <article class="noticia">
      <h4><?= htmlspecialchars($n['titulo']) ?></h4>
      <small><?= date('d M Y H:i', strtotime($n['fecha_publicacion'])) ?></small>
      <p><?= nl2br(htmlspecialchars($n['contenido'])) ?></p>
    </article>
  <?php endforeach; ?>
</section>

<section>
  <h3>Dashboard — Últimos 7 días</h3>
  <div id="dashboard">
    <canvas id="chart" width="700" height="300"></canvas>
    <p class="legend">Toneladas recolectadas vs recicladas (últimos 7 días)</p>
  </div>
</section>

<style>
.metricas-resumen {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin: 1rem 0;
}
.metrica-card {
  background: #f8f9fa;
  padding: 1rem;
  border-radius: 8px;
  border-left: 4px solid #2b8c2b;
  text-align: center;
}
.metrica-numero {
  font-size: 1.5rem;
  font-weight: bold;
  color: #2b8c2b;
  margin: 0.5rem 0;
}
</style>

<script>
// Simple chart usando canvas sin librería (gráfico básico)
const fechas = <?= json_encode($fechas) ?>;
const reco = <?= json_encode($recolectadas) ?>;
const reci = <?= json_encode($recicladas) ?>;

(function drawSimpleChart(){
  const canvas = document.getElementById('chart');
  const ctx = canvas.getContext('2d');
  ctx.clearRect(0,0,canvas.width,canvas.height);
  
  if(fechas.length === 0) {
    ctx.fillText('No hay datos de métricas', 10, 50);
    return;
  }
  
  // Escalado mejorado
  const maxVal = Math.max(...reco, ...reci) * 1.1 || 1;
  const padding = 60;
  const chartWidth = canvas.width - padding * 2;
  const chartHeight = canvas.height - padding * 2;
  
  // Ejes
  ctx.strokeStyle = '#ccc';
  ctx.lineWidth = 1;
  ctx.beginPath(); 
  ctx.moveTo(padding, padding); 
  ctx.lineTo(padding, canvas.height-padding); 
  ctx.lineTo(canvas.width-padding, canvas.height-padding); 
  ctx.stroke();
  
  // Leyenda del eje Y
  ctx.fillStyle = '#666';
  ctx.textAlign = 'right';
  ctx.textBaseline = 'middle';
  for(let i = 0; i <= 5; i++) {
    const value = (maxVal * i / 5).toFixed(0);
    const y = canvas.height - padding - (chartHeight * i / 5);
    ctx.fillText(value + 't', padding - 10, y);
  }
  
  // Dibujar líneas
  function plot(arr, color, label) {
    ctx.strokeStyle = color;
    ctx.fillStyle = color;
    ctx.lineWidth = 2;
    
    ctx.beginPath();
    for (let i=0;i<arr.length;i++) {
      const x = padding + (i/(arr.length-1 || 1)) * chartWidth;
      const y = canvas.height - padding - (arr[i]/maxVal) * chartHeight;
      if(i===0) ctx.moveTo(x,y); else ctx.lineTo(x,y);
      ctx.arc(x,y,3,0,Math.PI*2);
    }
    ctx.stroke();
    
    // Etiquetas de puntos
    ctx.fillStyle = '#333';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'bottom';
    for (let i=0;i<arr.length;i++) {
      const x = padding + (i/(arr.length-1 || 1)) * chartWidth;
      const y = canvas.height - padding - (arr[i]/maxVal) * chartHeight;
      ctx.fillText(arr[i].toFixed(1), x, y - 10);
    }
  }
  
  // Etiquetas del eje X
  ctx.fillStyle = '#666';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'top';
  for (let i=0;i<fechas.length;i++) {
    const x = padding + (i/(fechas.length-1 || 1)) * chartWidth;
    ctx.fillText(fechas[i], x, canvas.height - padding + 10);
  }
  
  plot(reco, '#2b8c2b', 'Recolectadas');
  plot(reci, '#2b6fb7', 'Recicladas');
  
  // Leyenda
  ctx.fillStyle = '#2b8c2b';
  ctx.fillText('Recolectadas', canvas.width - 100, padding - 20);
  ctx.fillStyle = '#2b6fb7';
  ctx.fillText('Recicladas', canvas.width - 100, padding - 5);
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>