<?php

/////// CONEXIÓN A LA BASE DE DATOS /////////
include("../conexion.php");

//////////////// VALORES INICIALES ///////////////////////
$tabla = "";
$query = "SELECT * FROM `clicksayuda` ORDER BY `clicksayuda`.`fecha` DESC";

///////// LO QUE OCURRE AL TECLEAR SOBRE EL INPUT DE BUSQUEDA ////////////
if (isset($_POST['alumnos'])) {
    $q = $link->real_escape_string($_POST['alumnos']);
    $query = "SELECT * FROM clicksayuda WHERE 
			username LIKE '%" . $q . "%' OR
			clicks LIKE '%" . $q . "%' OR
	        actividad LIKE '%" . $q . "%' OR
			fecha LIKE '%" . $q . "%'";
}

$buscarAlumnos = $link->query($query);
if ($buscarAlumnos->num_rows > 0) {
    $tabla .= '<table  class="table" class="item active">
		<tr align="center" class="bg-primary">
			<td>USUARIO</td>
			<td>NO. CLICKS EN AYUDA</td>
			<td>EJERCICIO</td>
            <td>FECHA</td>
		</tr>';

    while ($filaAlumnos = $buscarAlumnos->fetch_assoc()) {
        $tabla .= '<tr align="center">
			<td>' . $filaAlumnos['username'] . '</td>
			<td>' . $filaAlumnos['clicks'] . '</td>
			<td>' . $filaAlumnos['actividad'] . '</td>
            <td>' . $filaAlumnos['fecha'] . '</td>
		 </tr>
		';
    }

    $tabla .= '</table>';
} else {
    $tabla = "No se encontraron coincidencias con sus criterios de búsqueda.";
}


echo $tabla;
?>
