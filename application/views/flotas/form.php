<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flotas - Formulario</title>
</head>
<body>
    <h2><?=  isset($flota) ? 'Editar ' : 'Nuevo' ?>Flota</h2>
    

    <?php if(validation_errors()): ?>
        <div style="color: red; background-color: #ffeeee; padding: 10px; margin-bottom: 10px;">
            <?= validation_errors() ?>
        </div>
    <?php endif; ?>
    
    <?php //CAMBIADO MASCOTA
        $accion = isset($flota)
            ? site_url('flota/actualizar/'.$flota['id'])
            : site_url('flota/guardar');
            //CAMBIADO MASCOTA
    ?>
    <?= form_open($accion) ?>
        <div>
    

            <label for="">Marca</label>
            <input type="text" name="marca"
                value= "<?= isset($flota) ? $flota['marca'] : set_value('marca') ?>" required> <br>
        
            <label for="">Modelo</label>
            <input type="text" name="modelo"
                value= "<?= isset($flota) ? $flota['modelo'] : set_value('modelo') ?>" required> <br>

            <label for="">Placa</label>
            <input type="text" name="placa"
                value= "<?= isset($flota) ? $flota['placa'] : set_value('placa') ?>" required> <br>

            <label for="">Año de fabricación</label>
            <input type="number" name="anio_fabricacion"
                value= "<?= isset($flota) ? $flota['anio_fabricacion'] : set_value('anio_fabricacion') ?>" required> <br>

           <button type="submit">Guardar</button>
            
        </div>
    <?= form_close() ?>
    
</body>
</html>