<?php
include("../config/db.php");

$id_utente = $_POST['id_utente'];
$id_campo = $_POST['id_campo'];
$data = $_POST['data'];

$sql = "INSERT INTO prenotazioni VALUES (NULL, $id_utente, $id_campo, '$data')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "prenotato"]);
} else {
    echo json_encode(["status" => "errore"]);
}
?>