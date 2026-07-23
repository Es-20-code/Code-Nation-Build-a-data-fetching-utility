<?php

$apiKey = "fj10BqtNYmd2w0jbiZ80IXhU40sXX3LteKjLvtQR";
$listaAsteroides = [];
$detalle = null;
$error = "";

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";


$urlLista = "https://api.nasa.gov/neo/rest/v1/neo/browse?api_key=".$apiKey;

$respuesta = @file_get_contents($urlLista);

if($respuesta !== false){

    $json = json_decode($respuesta,true);

    if(isset($json["near_earth_objects"])){

        $listaAsteroides = array_slice($json["near_earth_objects"],0,20);

    }

}

// Consultar un asteroide específico
if(isset($_GET["id"])){

    $id = $_GET["id"];

    $url = "https://api.nasa.gov/neo/rest/v1/neo/".$id."?api_key=".$apiKey;

    $respuesta = @file_get_contents($url);

    if($respuesta){

        $detalle = json_decode($respuesta,true);

    }else{

        $error = "No fue posible consultar el asteroide.";

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Asteroides NASA</title>

<style>

body{
    font-family:Arial;
    background:#edf2f7;
}

.container{

    width:1100px;
    margin:auto;
    margin-top:30px;

}

.card{

    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;

}

input{

    width:300px;
    padding:10px;

}

button{

    padding:10px 20px;
    cursor:pointer;

}

table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;

}

th{

    background:#0B3D91;
    color:white;
    padding:10px;

}

td{

    padding:10px;
    border:1px solid #ddd;

}

a{

    text-decoration:none;

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h1>Asteroides Cercanos a la Tierra</h1>

<form method="GET">

<input
type="text"
name="buscar"
placeholder="Buscar por nombre..."
value="<?= htmlspecialchars($buscar) ?>">

<button>

Buscar

</button>

</form>

<table>

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Peligroso</th>
<th>Acción</th>

</tr>

<?php

foreach($listaAsteroides as $a){

    if($buscar!=""){

        if(stripos($a["name"],$buscar)===false){

            continue;

        }

    }

?>

<tr>

<td><?= $a["id"] ?></td>

<td><?= $a["name"] ?></td>

<td>

<?= $a["is_potentially_hazardous_asteroid"] ? "Sí":"No" ?>

</td>

<td>

<a href="?id=<?= $a["id"] ?>&buscar=<?= urlencode($buscar) ?>">

<button>

Ver detalles

</button>

</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

<?php

if($detalle){

?>

<br>

<div class="card">

<h2>Información del Asteroide</h2>

<table>

<tr>

<td><b>ID</b></td>

<td><?= $detalle["id"] ?></td>

</tr>

<tr>

<td><b>Nombre</b></td>

<td><?= $detalle["name"] ?></td>

</tr>

<tr>

<td><b>Magnitud absoluta</b></td>

<td><?= $detalle["absolute_magnitude_h"] ?></td>

</tr>

<tr>

<td><b>Diámetro mínimo</b></td>

<td>

<?= number_format($detalle["estimated_diameter"]["meters"]["estimated_diameter_min"],2) ?> m

</td>

</tr>

<tr>

<td><b>Diámetro máximo</b></td>

<td>

<?= number_format($detalle["estimated_diameter"]["meters"]["estimated_diameter_max"],2) ?> m

</td>

</tr>

<tr>

<td><b>¿Es potencialmente peligroso?</b></td>

<td>

<?= $detalle["is_potentially_hazardous_asteroid"] ? "Sí":"No" ?>

</td>

</tr>

<tr>

<td><b>¿Es un objeto Sentry?</b></td>

<td>

<?= $detalle["is_sentry_object"] ? "Sí":"No" ?>

</td>

</tr>

<tr>

<td><b>Enlace NASA</b></td>

<td>

<a href="<?= $detalle["nasa_jpl_url"] ?>" target="_blank">

Abrir página oficial

</a>

</td>

</tr>

</table>

</div>

<?php

}

?>

</div>

</body>

</html>