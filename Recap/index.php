<?php
class Chambre{
    public $numéro;
    public $type;
    public $prix;
    public function __construct($n,$t,$p){
        $this->numéro = $n;
        $this->type = $t;
        $this->prix = $p;
    }
}
class GestionReservationDAO{
    public function conexion(){
        try{
            $db=new PDO("mysql:host=localhost;dbname=HotelDB","root","2011");
            return $db;
        }catch(PDOException $e){
            echo "Error ".$e->getMessage();
        }
    }
    public function ListChambre(){
        try{
        $chambres=[];
        $db=$this->conexion();
        $stm=$db->prepare("select * from CHAMBRE");
        $stm->execute();
        $tab = $stm->fetchAll();
        foreach($tab as $t){
            $chambre = new Chambre($t[0],$t[1],$t[2]);
            array_push($chambres,$chambre);
        }
        }catch(PDOException $e){
            echo "Error ".$e->getMessage();
        }
        return $chambres;
    }
        public function Reserver(int $numchambre, int $idClient, int $nbJour){
            $db=$this->conexion();
            $date = date("Y-m-d");
            try{
                $stm=$db->prepare("INSERT INTO RESERVATION VALUES(?,?,?,?)");
                $stm->execute([$numchambre,$idClient,$date,$nbJour]);
                echo "Reserve est validée <br>";
                }catch(PDOException $e){
                    echo "Error ".$e->getMessage();
            }
        }
        public function Rechercher (float $prix){
            try{
                $db=$this->conexion();
                $stm=$db->prepare("select * from CHAMBRE where PRIX<?");
                $stm->execute([$prix]);
                $tab = $stm->fetchAll();
                }catch(PDOException $e){
                    echo "Error ".$e->getMessage();
            }
            return $tab;
        }
        public function Trouve (int $numchambre){
            $chambers=$this->ListChambre();
            foreach($chambers as $chamber){
                if($chamber->numéro === $numchambre){
                    return $chamber;
                }
            }
        }
        public function EstDisponible(int $numChambre){
            try{
                $db=$this->conexion();
                $date=date("Y-m-d");
                $stm=$db->prepare("SELECT DATE_ADD(DATE_RESERVATION, INTERVAL NOMBRE_JOUR DAY) AS date_fin FROM RESERVATION WHERE NUM_CHAMBRE = ?");
                $stm->execute([$numChambre]);
                $tab = $stm->fetch();
                if(!$tab) return true;
                if($tab[0]<$date) return true;
                return false;
                }catch(PDOException $e){
                    echo "Error ".$e->getMessage();
            }
        }

}

?>