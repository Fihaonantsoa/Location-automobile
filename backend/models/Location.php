<?php
include_once __DIR__ . "/../config/Database.php";

class Location{

    public function __construct(){
    }

    public static function insert($numloc, $nom_loc, $design_voiture, $nbr_jour, $taux_jour){
        $pdo = Database::connect();
        $query = $pdo->prepare("INSERT INTO location VALUE (?, ?, ?, ?, ?)");
        $query = $query->execute([$numloc, $nom_loc, $design_voiture, $nbr_jour, $taux_jour]);
        return $query;
    }

    public static function select($numloc=""){
        $pdo = Database::connect();
        if(!empty($numloc)){
            $query = $pdo->prepare("SELECT * FROM location WHERE numloc=?");
            $query = $query->execute([$numloc]);
            $query = $query->fetch(PDO::FETCH_ASSOC);
        } else {
            $query = $pdo->query("SELECT * FROM location");
            $query = $query->fetchAll(PDO::FETCH_ASSOC);
        }
        return $query;
    }

    public static function delete($numloc){
        $pdo = Database::connect();
        $query = $pdo->prepare("DELETE FROM location WHERE numloc=?");
        $query = $query->execute([$numloc]);
        return $query;
    }

    public static function update($numloc, $nom_loc, $design_voiture, $nbr_jour, $taux_jour){
        $pdo = Database::connect();
        $query = $pdo->prepare("UPDATE location SET nom_loc=?, design_voiture=?, nbr_jour=?, taux_jour=? WHERE numloc=?");
        $query = $query->execute([$nom_loc, $design_voiture, $nbr_jour, $taux_jour, $numloc]);
        return $query;
    }

    public static function getLoyer(){
        $pdo = Database::connect();
        $query = $pdo->query("SELECT 
            sum(nbr_jour*taux_jour) AS loyer_total, 
            max(nbr_jour*taux_jour) AS loyer_max, 
            min(nbr_jour*taux_jour) AS loyer_min
            FROM location");
        return $query = $query->fetch(PDO::FETCH_ASSOC);
    } 

}

?>