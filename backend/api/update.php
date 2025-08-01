<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, OPTIONS, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");


include_once __DIR__ . "/../controllers/LocationController.php";

$controller = new LocationController();

$data = json_decode(file_get_contents("php://input"), true);

if($data){
    if ($controller->update($data)) {
        echo json_encode(["message" => "Mise à jour reussie avec success!"]);
        exit;
    } else {
        echo json_encode(["message" => "Echec du serveur interne"]);
        exit;
    }
} else {
    echo json_encode(["message" => "Echec du reception des donneés!"]);
    exit;
}
