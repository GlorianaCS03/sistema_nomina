<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Vacaciones</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Vacaciones</h2>

<form method="POST">
<select name="empleado" class="form-control">

<?php
$res = $conn->query("SELECT * FROM empleados");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['nombre']} {$row['apellido']}</option>";
}
?>

</select>

<button class="btn btn-primary mt-2">Calcular</button>
</form>

<?php
if($_POST){

    $id = intval($_POST['empleado']);

    $res = $conn->query("SELECT * FROM empleados WHERE id = $id");
    $emp = $res->fetch_assoc();

    $fecha_ingreso = new DateTime($emp['fecha_ingreso']);
    $hoy = new DateTime();

    $diff = $fecha_ingreso->diff($hoy);
    $meses = ($diff->y * 12) + $diff->m;

    $dias_vacaciones = ($meses / 12) * 14;

    echo "<h3 class='mt-3'>
    {$emp['nombre']} tiene ".round($dias_vacaciones)." días de vacaciones
    </h3>";
}
?>

<a href="index.php">Volver</a>

</body>
</html>