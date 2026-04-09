<?php include("conexion.php");

// INSERTAR EMPLEADO
if(isset($_POST['guardar'])){
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $fecha = $_POST['fecha'];
    $departamento = $_POST['departamento'];

    $sql = "INSERT INTO empleados (nombre, apellido, fecha_ingreso, departamento)
            VALUES ('$nombre','$apellido','$fecha','$departamento')";
    $conn->query($sql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SGC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h1 class="text-center mb-4">Sistema de Gestión de Colaboradores</h1>

<!-- FORM -->
<div class="card mb-4 shadow">
<div class="card-header bg-success text-white">Agregar Empleado</div>
<div class="card-body">

<form method="POST">
    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre" required>
    <input type="text" name="apellido" class="form-control mb-2" placeholder="Apellido" required>
    <input type="date" name="fecha" class="form-control mb-2" required>
    <input type="text" name="departamento" class="form-control mb-2" placeholder="Departamento" required>
    <button name="guardar" class="btn btn-success">Guardar</button>
</form>

</div>
</div>

<!-- TABLA -->
<div class="card shadow">
<div class="card-header bg-primary text-white">Lista de Empleados</div>
<div class="card-body">

<table class="table table-hover">
<thead class="table-dark">
<tr>
<th>Nombre</th>
<th>Apellido</th>
<th>Ingreso</th>
<th>Departamento</th>
</tr>
</thead>

<tbody>

<?php
$resultado = $conn->query("SELECT * FROM empleados");

while($fila = $resultado->fetch_assoc()){
    echo "<tr>
        <td>{$fila['nombre']}</td>
        <td>{$fila['apellido']}</td>
        <td>{$fila['fecha_ingreso']}</td>
        <td>{$fila['departamento']}</td>
    </tr>";
}
?>

</tbody>
</table>

</div>
</div>

<div class="text-center mt-4">
    <a href="aguinaldo.php" class="btn btn-success">Aguinaldo</a>
    <a href="vacaciones.php" class="btn btn-primary">Vacaciones</a>
</div>

</div>
</body>
</html>