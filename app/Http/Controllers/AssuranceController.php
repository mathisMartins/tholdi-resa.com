<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Model\TypeassuranceQuery;
use App\Http\Model\ReservationQuery;
use App\Http\Model\Souscriptionassurance;
use App\Http\Model\SouscriptionassuranceQuery;
use App\Http\Model\Reservation;
use App\Http\Model\Utilisateur;

class AssuranceController extends Controller {

    public function consultationTypeAssurance() {
        $collectionTypeAssurance = TypeassuranceQuery::create()
                ->find();
        return view('assurance.consultationTypeAssurance',
                ['collectionTypeAssurance' => $collectionTypeAssurance]);
    }

    public function saisirTypeAssurance() {
        $collectionTypeAssurance = TypeassuranceQuery::create()->find();
        $collectionReservation = ReservationQuery::create()
                ->filterByEtat('Demande de réservation validée')
                ->find();

        return view('assurance.ajoutTypeAssurance', ['collectionTypeAssurance' => $collectionTypeAssurance], ['collectionReservation' => $collectionReservation]);
    }

    public function ajouterTypeAssurance(Request $request) {
        $idTypeAssurance = $request->input('idTypeAssurance');
        $numeroReservation = $request->input('numeroReservation');
        $uneSouscriptionAssurance = new Souscriptionassurance();
        $uneSouscriptionAssurance->setDatesouscription(date("Y-m-d H:i:s"));
        $uneSouscriptionAssurance->setIdtypeassurance($idTypeAssurance);
        $uneSouscriptionAssurance->setCodereservation($numeroReservation);

        $uneSouscriptionAssurance->save();

        $view = view('welcome');

        return $view;
    }
    
    public function consulterSouscriptionAssurance(Request $request) {
        $collectionSouscription = SouscriptionassuranceQuery::create()
                ->leftJoinWithTypeassurance()
                ->leftJoinWithReservation()
                ->useReservationQuery()
                ->leftJoinWithUtilisateur()
                ->filterByUtilisateur($request -> session()-> get('utilisateur'))
                ->endUse()
                ->find();
        return view('assurance.consulterSouscription',
                ['collectionSouscription' => $collectionSouscription]);
    }

}
