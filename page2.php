<?php
$producto="Libro";
$precio=10;
$cantidad=2;
$total=$cantidad*$precio;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <p> Producto:  <?php echo $producto    ?>  </p>
    <p> Precio:    <?php echo $precio      ?>  </p>
    <p> Cantidad:  <?php echo $cantidad    ?>  </p>
    <p> Total:     <?php echo $total       ?>  </p>
</body>
</html>