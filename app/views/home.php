<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title> <?php echo htmlspecialchars($titulo); ?> </title>
</head>
<body>
    <h1>Test Room</h1>
    <div id="navigation" class="navigation">
        <a href="/">HOME</a>
        <h2>Usuario</h2>
        <ul>
            <li> <a href="/user/alluser">Todos los Usuarios</a> </li>
            <li> <a href="/user/formusercrear">Formulario de Crear Formulario</a> </li>
            <li> <a href="/user/formuseriniciar">Formulario de Iniciar Usuario</a> </li>
            <li> <a href="/user/formuserverificar">Verificar Cuentas</a> </li>
        </ul>
        <h2>Producto</h2>
        <ul>
            <li> <a href="/producto/allproducto">Todos los Productos</a> </li>
        </ul>
    </div>
	<h6> EJ: </h6>
	<p> <?php echo htmlspecialchars($descripcion); ?> </p>
</body>
</html>
