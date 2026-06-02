<?php
include("conexion.php");

if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM usuarios WHERE id=$id");
    header("Location: index.php");
}
?>

<h1>CRUD SAAR</h1>
<a href="crear.php">Nuevo Usuario</a><hr>

<?php
$resultado = mysqli_query($conexion, "SELECT * FROM usuarios");
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo "<p>{$fila['nombre']} - {$fila['correo']}
    | <a href='editar.php?id={$fila['id']}'>Editar</a>
    | <a href='index.php?eliminar={$fila['id']}'>Eliminar</a></p>";
}
?>