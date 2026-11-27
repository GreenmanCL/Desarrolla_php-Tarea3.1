<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilos.css">
    <title>Document</title>
</head>
<body>
    <h2>¡Bienvenido a preparar tu viaje!</h2>
    <form method="POST" action="resultados.php">
        <h3>Introduzca sus datos:</h3>
        <label for="nombre">Nombre:</label><br>
        <input type="text" id="nombre" name="nombre" required>
        <br>
        <label for="correo">Correo electrónico:</label><br>
        <input type="email" id="correo" name="correo" required>
        <br>
        <h3>Elije los destinos que visitaras</h3>
        <select name="destinos[]" multiple>
            <option value="Cancun">Cancun</option>
            <option value="Puerto Vallarta">Puerto Vallarta</option>
            <option value="Acapulco">Acapulco</option>
            <option value="Los Cabos">Los Cabos</option>
            <option value="Mazatlan">Mazatlan</option>
            <option value="Huatulco">Huatulco</option>
            <option value="Puerto Escondido">Puerto Escondido</option>
        </select>

        <h2>Elije tus actividades turisticas</h2>
        <input type="checkbox" name="act[]" value="Buceo"> Buceo<br>
        <input type="checkbox" name="act[]" value="Paseo en lancha"> Paseo en lancha<br>
        <input type="checkbox" name="act[]" value="Visita a zonas arqueologicas"> Visita a zonas arqueologicas<br>
        <input type="checkbox" name="act[]" value="Senderismo"> Senderismo<br>
        <input type="checkbox" name="act[]" value="Pesca deportiva"> Pesca deportiva<br>
        <input type="checkbox" name="act[]" value="Recorrido gastronomico"> Recorrido gastronomico<br>
        <input type="checkbox" name="act[]" value="Visita a museos"> Visita a museos<br>

        <h2>¿Que servicios adicionales deseas?</h2>
        <input type="checkbox" name="serv[]" value="Transporte al aeropuerto"> Transporte al aeropuerto<br>
        <input type="checkbox" name="serv[]" value="Desayuno incluido"> Desayuno incluido<br>
        <input type="checkbox" name="serv[]" value="Hospedaje de lujo"> Hospedaje de lujo<br>
        <input type="checkbox" name="serv[]" value="Seguro de viajero"> Seguro de viajero<br>
        <input type="checkbox" name="serv[]" value="Renta de automovil"> Renta de automovil<br>
        <input type="checkbox" name="serv[]" value="Guia turistico"> Guia turistico<br>

        <br><br>
        <button type="submit">Generar paquete</button>
    </form>
</body>
</html>