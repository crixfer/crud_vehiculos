<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<h2 class="mb-4">Lista de Vehículos</h2>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Precio</th>
            <th>Fecha Venta</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
<?php
$result = $conn->query("SELECT * FROM vehiculos");
while ($row = $result->fetch_assoc()):
?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['marca'] ?></td>
        <td><?= $row['modelo'] ?></td>
        <td><?= $row['anio'] ?></td>
        <td>$<?= number_format($row['precio'], 2) ?></td>
        <td><?= $row['fecha_venta'] ?></td>
        <td>
            <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar este vehículo?')">Eliminar</a>
        </td>
    </tr>
<?php endwhile; ?>
    </tbody>
</table>

<?php include 'footer.php'; ?>