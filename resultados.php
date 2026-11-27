<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Document</title>
</head>
<body>

    <?php 
        $n = $_POST['nombre'];
        $c = $_POST['correo'];

        $d = $_POST['destinos'] ?? [];
        $a = $_POST['act'] ?? [];
        $s = $_POST['serv'] ?? [];

        $td = count($d);
        $ta = count($a);
        $ts = count($s);

        // 2. Imprimir todo el contenido desde PHP
        echo "<h1>Resumen del Paquete Turistico</h1>";

        echo "<h2>Datos del Cliente</h2>";
        echo "Nombre: $n";
        echo "<br>";
        echo "Correo: $c";

        echo "<h2>Destinos Seleccionados</h2>";
        if( $td > 0 ) {
            echo "Seleccionaste $td destinos";
            echo "<ul>";
            foreach( $d as $val ) 
                echo "<li>$val</li>";
            echo "</ul>";
        } else {
            echo "<p>No seleccionaste ningun elemento</p>";
        }
        ;

        echo "<h2>Actividades Seleccionadas</h2>";
        if( $ta > 0 ) {
            echo "Seleccionaste $ta actividades";
            echo "<ul>";
            foreach( $a as $val ) 
                echo "<li>$val</li>";
            echo "</ul>";
        } 
        else {
            echo "<p>No seleccionaste ningun elemento</p>";
        }

        echo "<h2>Servicios Adicionales</h2>";
        if ($ts > 0) {
            echo "Seleccionaste $ts actividades";
            echo "<ul>";
            foreach ($s as $val) echo "<li>$val</li>";
            echo "</ul>";
        } else {
            echo "<p>No seleccionaste ningun elemento</p>";
        }

        echo "<hr>";
        echo "<h2>Total General</h2>";
        echo "Seleccionaste " . ($td + $ta + $ts) . " elementos en total";
    ?>
    <br><br>
    <a href="index.php">volver</a>
</body>
</html>
