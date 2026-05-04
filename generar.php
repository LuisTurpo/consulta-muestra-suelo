<?php
$codigo = $_GET['codigo'];

$comando = "python scripts/generar_reporte.py $codigo";
exec($comando);

echo "Reporte generado correctamente.<br>";
echo "<a href='reportes/reporte_$codigo.xlsx'>Descargar reporte</a>";
?>