<?php
include_once __DIR__ . "/../models/Location.php";

class LocationController{

    public function __construct(){

    }

    public function insert($data){
        return  Location::insert(
            $data["numloc"],
            $data["nom_loc"],
            $data["design_voiture"],
            $data["nbr_jour"],
            $data["taux_jour"]
        );
    }

    public function select($data){
        return Location::select($data["numloc"]);
    }

    public function update($data){
        return Location::update(
            $data["numloc"],
            $data["nom_loc"],
            $data["design_voiture"],
            $data["nbr_jour"],
            $data["taux_jour"] 
        );
    }

    public function delete($data){
        return Location::delete($data["numloc"]);
    }

    public function getLoyer(){
        return Location::getLoyer();
    }

}


?>