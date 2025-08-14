<?php

/////// CONEXIÓN A LA BASE DE DATOS /////////
include("../conexion.php");

//////////////// VALORES INICIALES ///////////////////////
$tabla = "";
$query = "SELECT * FROM `detecta` ORDER BY `detecta`.`tiempo` DESC ";

///////// LO QUE OCURRE AL TECLEAR SOBRE EL INPUT DE BUSQUEDA ////////////
if (isset($_POST['alumnos'])) {
    $q = $link->real_escape_string($_POST['alumnos']);
    $query = "SELECT * FROM detecta WHERE 
		username LIKE '%" . $q . "%' OR
		upper_face LIKE '%" . $q . "%' OR
		lower_face LIKE '%" . $q . "%' OR
		tiempo LIKE '%" . $q . "%'";
}

$buscarAlumnos = $link->query($query);

if ($buscarAlumnos->num_rows > 0) {
    '<div class="item active">';
    $tabla .= '<table class="table" class="item active">
	<tr align="center" class="bg-primary">
	<td>USUARIO</td>
	<td>UPPER_FACE</td>
	<td>LOWER_FACE</td>
	<td>TIEMPO</td>
	</tr>';

    while ($filaAlumnos = $buscarAlumnos->fetch_assoc()) {
        $tabla .= '<tr align="center">
<td>' . $filaAlumnos['username'] . '</td>
<td>' . $filaAlumnos['upper_face'] . '</td>
<td>' . $filaAlumnos['lower_face'] . '</td>
<td>' . $filaAlumnos['tiempo'] . '</td>
</tr>
';
    }
    $tabla .= '</table>';
    '/div';
} else {
    $tabla = "No se encontraron coincidencias con sus criterios de búsqueda.";
}

echo $tabla;
?>
