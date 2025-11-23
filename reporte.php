<?php
include __DIR__ . '/includes/header.php';
?>
<section>
  <h2>Reporte de vertederos y acumulaciones</h2>
  <p>Ayúdanos a mantener San Miguelito limpio. Completa el formulario y, si puedes, añade fotos.</p>

  <form action="/ecosm/receptor.php" method="post" enctype="multipart/form-data" class="report-form">
    <label>Razón del reporte
      <select name="razon" required>
        <option value="Vertedero ilegal">Vertedero ilegal</option>
        <option value="Acumulación">Acumulación</option>
        <option value="Contenedor desbordado">Contenedor desbordado</option>
        <option value="Otro">Otro</option>
      </select>
    </label>

    <label>Descripción
      <textarea name="descripcion" rows="5" required></textarea>
    </label>

    <label>Ubicación (texto)
      <input type="text" name="ubicacion" placeholder="Ej. Calle X, cerca de..." />
    </label>

    <label>Usar ubicación actual (GPS)
      <button type="button" id="get-loc">Obtener mi ubicación</button>
      <input type="hidden" name="lat" id="lat">
      <input type="hidden" name="lng" id="lng">
    </label>

    <label>Fotos (puedes subir varias)
      <input type="file" name="fotos[]" accept="image/*" multiple>
    </label>

    <button type="submit">Enviar reporte</button>
  </form>
</section>

<script>
document.getElementById('get-loc').addEventListener('click', function(){
  if(!navigator.geolocation) {
    alert('Geolocalización no disponible en este navegador.');
    return;
  }
  navigator.geolocation.getCurrentPosition(function(pos){
    document.getElementById('lat').value = pos.coords.latitude;
    document.getElementById('lng').value = pos.coords.longitude;
    alert('Ubicación capturada. Puedes enviar el reporte.');
  }, function(err){
    alert('No se pudo obtener la ubicación: ' + err.message);
  });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
