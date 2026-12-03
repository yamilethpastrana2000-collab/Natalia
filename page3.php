<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-widh; initial-scale=1.0">
    <link rel ="stylesheet" href="estilo.css">
    <title>Document</title>
</head>
<body>
    <p> Lista de Productos </p>
    <?php
        $productos=["Cuaderno","libro","lapiz","borrador"];
    ?>
    <ul>
        <?php foreach ($productos as $producto) :?>
        <li> <?php echo $producto ?>   </li>
        <?php endforeach; ?>
    </ul>


</body>
</html>