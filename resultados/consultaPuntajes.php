<?php

/////// CONEXIÓN A LA BASE DE DATOS /////////
include("../conexion.php");

//////////////// VALORES INICIALES ///////////////////////
$tabla = "";
//$query="SELECT a.username as id, a.eventos as a, b.clicks as b, c.clicks as c, d.clicks as d, (a.eventos+ b.clicks + c.clicks + d.clicks) total_clicks FROM adivina as a INNER JOIN clicksayudavideo as b ON a.id = b.id INNER JOIN clicksayuda as c ON a.id = c.id INNER JOIN clicks as d ON a.id = d.id order BY total_clicks ASC";

//$query = "
//SELECT a.username as id, a.eventos as a, b.clicks as b, c.clicks as c, d.clicks as d, 
//(a.eventos+ b.clicks + c.clicks + d.clicks) total_clicks 
//FROM adivina as a 
//INNER JOIN clicksayudavideo as b ON a.username = b.username
//INNER JOIN clicksayuda as c ON a.username = c.username
//INNER JOIN clicks as d ON a.username = d.username
//order BY total_clicks ASC
//";


//debemos decidir sobre el tiempo en el que podría ser considerado un usuario, para aparecer en la tabla de posiciones.

$query = "
SELECT a.username as id, a.eventos as a, b.clicks as b, c.clicks as c, d.clicks as d, 
(a.eventos + b.clicks + c.clicks + d.clicks) total_clicks 
FROM adivina as a 
INNER JOIN clicksayudavideo as b ON a.id = b.id
INNER JOIN clicksayuda as c ON a.id = c.id
INNER JOIN clicks as d ON a.id = d.id
INNER JOIN usuarios as e ON a.id = e.id
Where a.eventos > 0 
AND (DATE_FORMAT(e.fecha_fin, '%i') - DATE_FORMAT(e.fecha, '%i')) > 10
ORDER BY total_clicks ASC";


$buscarAlumnos = $link->query($query);

if ($buscarAlumnos->num_rows > 0) {
    $tabla .= '<table align="center">
<tr>
<td class="Arcade" style="color:#000000";><h3 class="c">Posición  |</h3></td>
<td class="Arcade" style="color:#000000";><h3 class="c">Usuario  |</h3></td>
<td class="Arcade" style="color:#000000";><h3 class="c">Veces que Adivina  |</h3></td>
<td class="Arcade" style="color:#000000";><h3 class="c">Total de Clicks en Video |</h3></td>
<td class="Arcade" style="color:#000000";><h3 class="c">Total de Clicks en Ayuda  |</h3></td>
<td class="Arcade" style="color:#000000";><h3 class="c">Total de Clicks en Ejercicios </h3></td>   
</tr>';
    $N = 1;
    while ($filaAlumnos = $buscarAlumnos->fetch_assoc()) {
        $tabla .= '<tr>
<td class="danger" class="Arcade" style="color:#000000";><h3 class="b">' . $N . '</h3></td>
<td class="Arcade" style="color:#000000";><h3 class="b">' . $filaAlumnos['id'] . '</h3></td>
<td class="Arcade" style="color:#000000";><h3>' . $filaAlumnos['a'] . '</h3></td>
<td class="Arcade" style="color:#000000";><h3>' . $filaAlumnos['b'] . '</h3></td>
<td class="Arcade" style="color:#000000";><h3>' . $filaAlumnos['c'] . '</h3></td>
<td class="Arcade" style="color:#000000";><h3>' . $filaAlumnos['d'] . '</h3></td>
</tr>
';
        $N++;
    }

    $tabla .= '</table>';
} else {
    $tabla = "No se encontraron coincidencias con sus criterios de búsqueda.";
}

echo $tabla;
?>