<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flotas</title>
</head>
<body>
   
    <h2>Lista de Flotas</h2>
    <a href="<?= site_url('flota/crear') ?>">+ NUEVA FLOTA</a>
    <table border=1>
        <thead>
            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Placa</th>
                <th>Año de fabricación</th>
                <th>Aciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($flotas as $f): ?>
            <tr>
                <td><?=   $f['id'] ?></td>
                <td><?=   $f['marca'] ?></td>
                <td><?=   $f['modelo'] ?></td>
                <td><?=   $f['placa'] ?></td>
                <td><?=   $f['anio_fabricacion'] ?></td>
                <td>
                    <a href="<?= site_url('flota/editar/' . $f['id']) ?>">Editar</a>
                    <a href="<?= site_url('flota/eliminar/' . $f['id']) ?>" onclick="return confirm('¿Estás seguro de que quieres eliminar esta flota?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>