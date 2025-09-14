<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM vehiculos WHERE id=$id");
$vehiculo = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $anio = $_POST['anio'];
    $precio = $_POST['precio'];
    $fecha_venta = $_POST['fecha_venta'];

    $sql = "UPDATE vehiculos 
            SET marca='$marca', modelo='$modelo', anio=$anio, precio=$precio, fecha_venta='$fecha_venta'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo '<div class="alert alert-success">Vehículo actualizado correctamente.</div>';
    } else {
        echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}
?>

<h2>Editar Vehículo</h2>
<form method="POST" class="card p-4 shadow-sm">
    <div class="mb-3">
        <label>Marca</label>
        <input type="text" name="marca" class="form-control" value="<?= $vehiculo['marca'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Modelo</label>
        <input type="text" name="modelo" class="form-control" value="<?= $vehiculo['modelo'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Año</label>
        <input type="number" name="anio" class="form-control" value="<?= $vehiculo['anio'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" value="<?= $vehiculo['precio'] ?>" required>
    </div>
    <div class="mb-3">
        <label>Fecha de Venta</label>
        <input type="date" name="fecha_venta" class="form-control" value="<?= $vehiculo['fecha_venta'] ?>" required>
    </div>
    <button type="submit" class="btn btn-warning">Actualizar</button>
</form>

<?php include 'footer.php'; ?>