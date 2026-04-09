<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Aguinaldo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Calcular Aguinaldo</h2>

<form method="POST">
<select name="empleado" class="form-control">

<?php
$res = $conn->query("SELECT * FROM empleados");
while($row = $res->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['nombre']} {$row['apellido']}</option>";
}
?>

</select>

<button class="btn btn-success mt-2">Calcular</button>
</form>

<?php
if($_POST){

    $id = intval($_POST['empleado']);

    $sql = "SELECT SUM(salario_reportado) AS total 
            FROM salarios 
            WHERE id_empleado = $id";

    $result = $conn->query($sql);
    $data = $result->fetch_assoc();

    $total = $data['total'];

    if($total == null){
        $total = 0;
    }

    if($total == 0){
        echo "<h3 class='mt-3 text-danger'>Este empleado no tiene salarios registrados</h3>";
    } else {
        $aguinaldo = $total / 12;
        echo "<h3 class='mt-3'>Aguinaldo: ₡".number_format($aguinaldo,2)."</h3>";
    }
}
?>

<a href="index.php">Volver</a>


</body>
</html>
