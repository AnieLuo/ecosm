<?php
require_once __DIR__ . '/database.php';
include __DIR__ . '/includes/header.php';

$puntos = Database::getPuntos();
?>
<section>
  <h2>Mapa de Puntos de Reciclaje y Contenedores</h2>
  <div id="map" style="width:100%;height:500px;"></div>
  <p>Use el mapa para localizar puntos limpios y contenedores en el distrito.</p>
</section>

<script>
// Centro del mapa en San Miguelito con coordenadas reales
const map = L.map('map').setView([9.0685, -79.4570], 14);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{
  attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

// Iconos personalizados por tipo
const iconUrls = {
  'voluminosos': 'https://cdn-icons-png.flaticon.com/512/809/809957.png', // icono muebles
  'supermercado': 'https://cdn-icons-png.flaticon.com/512/2331/2331970.png', // icono tienda
  'punto_reciclaje': 'https://cdn-icons-png.flaticon.com/512/2331/2331966.png', // icono reciclaje
  'contenedor': 'https://cdn-icons-png.flaticon.com/512/2331/2331969.png' // icono contenedor
};

// Points from PHP
const puntos = <?= json_encode($puntos) ?>;

puntos.forEach(p => {
  if(!p.lat || !p.lng) return;
  
  // Usar icono según el tipo
  const iconUrl = iconUrls[p.tipo] || 'https://cdn-icons-png.flaticon.com/512/684/684908.png';
  const icon = L.icon({
    iconUrl: iconUrl,
    iconSize: [25, 25],
    iconAnchor: [12, 25],
    popupAnchor: [0, -25]
  });
  
  const marker = L.marker([parseFloat(p.lat), parseFloat(p.lng)], {icon: icon}).addTo(map);
  
  // Popup con información específica por tipo
  let popupContent = `<strong>${p.nombre}</strong>`;
  if (p.direccion) popupContent += `<br>📍 ${p.direccion}`;
  if (p.descripcion) popupContent += `<br>📝 ${p.descripcion}`;
  if (p.tipo) popupContent += `<br>🏷️ Tipo: ${p.tipo.replace('_', ' ')}`;
  
  marker.bindPopup(popupContent);
});

// Añadir leyenda al mapa
const legend = L.control({position: 'bottomright'});
legend.onAdd = function(map) {
  const div = L.DomUtil.create('div', 'legend');
  div.innerHTML = `
    <h4>Leyenda</h4>
    <p><img src="${iconUrls.voluminosos}" width="15" height="15"> Puntos Voluminosos</p>
    <p><img src="${iconUrls.supermercado}" width="15" height="15"> Supermercados</p>
    <p><img src="${iconUrls.punto_reciclaje}" width="15" height="15"> Puntos Reciclaje</p>
    <p><img src="${iconUrls.contenedor}" width="15" height="15"> Contenedores</p>
  `;
  return div;
};
legend.addTo(map);
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>