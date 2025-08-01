<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../controllers/LocationController.php';

$q = isset($_GET['q']) ? $_GET['q'] : '';
$controller = new LocationController();

$data = ["numloc" => $q];

$Locations = $controller->select($data);
echo json_encode($Locations);
