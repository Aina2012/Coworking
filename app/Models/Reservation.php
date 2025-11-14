<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
class Reservation extends Model
{
    use HasFactory;
    protected $table='reservation';
    protected $primarykey='id_reservation';
    public $timestamps=false;
    protected $fillable=[
        'id_reservation',
        'reference_reservation',
        'id_espace',
        'id_client',
        'date_reservation',
        'heure_debut',
        'duree',
        'statut',
        'autre_client',
    ];

    public function getReservation ($date , $id_espace){
        $horaire=[];
        for($i=8;$i<=18;$i++){
            $horaire[$i]['s']=1;
            $horaire[$i]['id_client']=0;
            $horaire[$i]['autr_client']=0;
        }

        try {
            $reservation = DB::select('select * from reservation where date_reservation=? and id_espace=?',[$date, $id_espace]);
        } catch (\Exception $e) {
           dd($e->getMessage());
        }
        for($j=0;$j<count($reservation);$j++){
            $heure_debut=$reservation[$j]->heure_debut;
            $heure_fin=($heure_debut + $reservation[$j]->duree)-1;
            for($i=8;$i<=18;$i++){
                if($i>=$heure_debut && $i<=$heure_fin){
                    $horaire[$i]['s']=$reservation[$j]->statut;
                    $horaire[$i]['autr_client']=$reservation[$j]->autre_client;
                    $horaire[$i]['id_client']=$reservation[$j]->id_client;
                }
            }
        }

        return $horaire;

    }
    public function getReservationAllEspace ($date){
        $horaire=[];
        for($i=8;$i<=18;$i++){
            $horaire[$i]['s']=1;
            $horaire[$i]['id_client']=0;
            $horaire[$i]['autr_client']=0;
            $horaire[$i]['id_espace']=0;
        }

        try {
            $reservation = DB::select('select * from reservation where date_reservation=? ', [$date]);
        } catch (\Exception $e) {
           dd($e->getMessage());
        }
        for($j=0;$j<count($reservation);$j++){

            $heure_debut=$reservation[$j]->heure_debut;
            $heure_fin=($heure_debut + $reservation[$j]->duree)-1;
            for($i=8;$i<=18;$i++){
                if($i>=$heure_debut && $i<=$heure_fin){
                    $horaire[$i]['id_espace']=$reservation[$j]->id_espace;
                    $horaire[$i]['s']=$reservation[$j]->statut;
                    $horaire[$i]['autr_client']=$reservation[$j]->autre_client;
                    $horaire[$i]['id_client']=$reservation[$j]->id_client;
                }
            }
        }

        return $horaire;

    }

    public function getStatut_Espace($date){
        $data=Espace::getEspace();
        $tab=[];
        $id_client = Session::get('client');
        $couleur=['#af33ce','#af33ce','#ec1414'];
        $reservation =$this->getReservationAllEspace($date);

        for ($i=0; $i <count($data) ; $i++) {
            $tab[$i]["horaire"]= $this->getReservation($date , $data->get($i)->id_espace);
            $tab[$i]["espace"]=$data->get($i)->nom;
            $tab[$i]["id_espace"]=$data->get($i)->id_espace;
        }

            $couleurs = [
                1 => ['#dde7e5', '#454046', ''],
                2 => ['#8c2fbf', '#454046', ''],
                4 => ['#b84d4d', '#454046', ''],
            ];

            foreach($tab as $key => $table) {
                for($i = 8; $i < (count($table["horaire"]) + 8); $i++) {
                    $horaire = $table["horaire"][$i];
                    $s = $horaire["s"];
                    if (isset($couleurs[$s])) {
                        list($color, $border, $text) = $couleurs[$s];
                        $tab[$key]["horaire"][$i]["color"] = $color;
                        $tab[$key]["horaire"][$i]["border"] = $border;
                        if ($s == 2 || $s == 4) {
                            if ($id_client->id_client == $horaire["id_client"] && $id_client->id_client != $horaire["autr_client"]) {
                                $tab[$key]["horaire"][$i]["text"] = "X";
                            } elseif ($id_client->id_client != $horaire["id_client"] && $id_client->id_client == $horaire["autr_client"]) {
                                $tab[$key]["horaire"][$i]["text"] = "X";
                            } else {
                                $tab[$key]["horaire"][$i]["text"] = "";
                            }
                        } else {
                            $tab[$key]["horaire"][$i]["text"] = $text;
                        }
                    }
                }
            }

        return $tab;
    }


    public function getDispo($horaire,$heure_debut,$duree){
        $heure_fin=$heure_debut + $duree -1 ;
        for($i=8;$i<=18;$i++){
            if($i>=$heure_debut && $i<=$heure_fin){
                if($horaire[$i]['s'] == 1 || $horaire[$i]['s']==5){
                    return true;
                }
            }
        }
    }

    public function heure_continue($horaire,$heure_debut,$duree){
        $heure_fin=$heure_debut + $duree -1 ;
        $newDure=$heure_fin - 18;
        for($i=8;$i<=18;$i++){
        if($heure_fin >=18 && $newDure >=0 ){
            if($horaire[$i]['s'] == 1 || $horaire[$i]['s']==5){
                return true;
            }
        }
      }
    }

    public static function insertReservation2($date,$id_espace,$opti,$heure_debut,$duree,$autre_client,$id_client) {

         $reservation= new Reservation();
        $horaire=$reservation->getReservation($date,$id_espace);


            $res = $reservation->getDispo($horaire,$heure_debut,$duree);
            $res_continue=$reservation->heure_continue($horaire,$heure_debut,$duree);
            $heure_fin=$heure_debut + $duree -1 ;
            $daty = Carbon::parse($date);
            $newDate = $daty->addDay();
            $newDure=$heure_fin - 18;
            $duree1=$duree-$newDure;
            if($res==true){
                if(!$res_continue){
                    $reservation->insertReservation($id_client,$date,$heure_debut,$duree,$id_espace,$autre_client);
                    $data=Reservation::getReservationDesc();
                    foreach($opti as $option){
                        $reservation->insertReservationOption($option,$data->id_reservation );
                    }
                }
                else {
                    $res2 = $reservation->getDispo($horaire,8,$newDure);
                    if(!$res2)
                    {
                        throw new \Exception("Heure non dispo");

                        }
                    $reservation->insertReservation($id_client,$date,$heure_debut,$duree1,$id_espace,$autre_client);
                    $data=Reservation::getReservationDesc();
                    foreach($opti as $option){
                        $reservation->insertReservationOption($option,$data->id_reservation );
                    }
                    $reservation->insertReservation($id_client,$newDate,8,$newDure,$id_espace,$autre_client);
                    $data=Reservation::getReservationDesc();
                    foreach($opti as $option){
                        $reservation->insertReservationOption($option,$data->id_reservation );
                    }
                }


            }
            else {
                throw new \Exception("Heure non dispo");
            }

    }

    public static function insertReservation($id_client, $date, $heure_debut, $duree, $id_espace,$autre_client)
    {
        $statut=2;
        return DB::table('reservation')->insert([
            'id_espace' => $id_espace,
            'id_client' => $id_client->id_client,
            'date_reservation' => $date,
            'heure_debut' => $heure_debut,
            'duree' => $duree,
            'statut'=>$statut,
            'autre_client'=>$autre_client,
        ]);
    }

    public static function insertReservationOption($option, $id_reservation)
    {
        return DB::table('reservation_options')->insert([
            'id_reservation' => $id_reservation,
            'id_options' => $option,
        ]);
    }

    public static function getReservationDesc()
    {
        return DB::table('reservation')->orderBy('id_reservation', 'desc')->first();
    }

}
