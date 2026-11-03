<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>
    <div class="wrapper">
    <h1>Bienvenido a Doctor website</h1>
    <table>
        <tr class="head">
            <th></th>
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Username</th>
            <th>Correo</th>
            <th>Role</th>
            <th>Estado de la cuenta</th>
            <th>Fecha de creación</th>
        </tr>
        <tr>
            <th>Tu Información</th>
            <td><?php echo htmlspecialchars($_SESSION['nombre'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['apellido_paterno'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['apellido_materno'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['username'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['email'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['role'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['estado_cuenta'] ?? 'No proporcionado'); ?></td>
            <td><?php echo htmlspecialchars($_SESSION['created_at'] ?? 'No proporcionado'); ?></td>
        </tr>
    </table>
    <br>
    <hr>
    <br>   
    <form action="/user/formperfiluseractualizar" method="post">
        <fieldset>
            <legend>Editar Información</legend>
            <p>
                <label class="title" for="name">Nombre:</label>
                <input type="text" name="name" id="name"> <br>

                <label class="title" for="apellidoPaterno">Apellido Paterno:</label>
                <input type="text" name="apellidoPaterno" id="apellidoPaterno"> <br>

                <label class="title" for="apellidoMaterno">Apellido Materno:</label>
                <input type="text" name="apellidoMaterno" id="apellidoMaterno"> <br>
            </p>
        </fieldset>
        <div class="submit"><input type="submit" value="Editar Información"></div>
    </form>
    </div>
    <h1>SI HAY USER</h1>
</body>
</html>
