<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once __DIR__ . '/../controllers/LocationController.php';

$controller = new LocationController();

$Loyer = $controller->getLoyer();
echo json_encode($Loyer);
