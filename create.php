<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $anio = $_POST['anio'];
    $precio = $_POST['precio'];
    $fecha_venta = $_POST['fecha_venta'];

    $sql = "INSERT INTO vehiculos (marca, modelo, anio, precio, fecha_venta)
            VALUES ('$marca', '$modelo', $anio, $precio, '$fecha_venta')";

    if ($conn->query($sql) === TRUE) {
        echo '<div class="alert alert-success">Vehículo agregado correctamente.</div>';
    } else {
        echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}
?>

<h2>Agregar Vehículo</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" name="marca" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Modelo</label>
        <input type="text" name="modelo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Año</label>
        <input type="number" name="anio" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Fecha de Venta</label>
        <input type="date" name="fecha_venta" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Guardar</button>
</form>

<?php include 'footer.php'; ?>