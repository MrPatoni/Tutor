<?php

/////// CONEXIÓN A LA BASE DE DATOS /////////
include("../conexion.php");

//////////////// VALORES INICIALES ///////////////////////
$tabla = "";
$query = "SELECT * FROM `usuarios` ORDER BY `fecha` DESC ";

///////// LO QUE OCURRE AL TECLEAR SOBRE EL INPUT DE BUSQUEDA ////////////
if (isset($_POST['alumnos'])) {
    $q = $link->real_escape_string($_POST['alumnos']);
    $query = "SELECT * FROM usuarios WHERE 
		id LIKE '%" . $q . "%' OR
		usuario LIKE '%" . $q . "%' OR
		ejercicio LIKE '%" . $q . "%' OR
		fecha LIKE '%" . $q . "%'";
}

$buscarAlumnos = $link->query($query);
if ($buscarAlumnos->num_rows > 0) {
    $tabla .= '<table class="table" class="item active">
		<tr align="center" class="bg-primary">
			<td>ID</td>
			<td>USUARIO</td>
			<td>EJERCICIO</td>
			<td>FECHA INICIADO</td>
                        <td>FECHA FINALIZADO</td>
		</tr>';

    while ($filaAlumnos = $buscarAlumnos->fetch_assoc()) {
        $tabla .= '<tr align="center">
			<td>' . $filaAlumnos['id'] . '</td>
			<td>' . $filaAlumnos['usuario'] . '</td>
			<td>' . $filaAlumnos['ejercicio'] . '</td>
			<td>' . $filaAlumnos['fecha'] . '</td>
                        <td>' . $filaAlumnos['fecha_fin'] . '</td>
		 </tr>
		';
    }

    $tabla .= '</table>';
} else {
    $tabla = "No se encontraron coincidencias con sus criterios de búsqueda.";
}


echo $tabla;
?>
