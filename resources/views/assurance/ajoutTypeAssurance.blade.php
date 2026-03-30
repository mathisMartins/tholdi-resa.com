@extends('layouts.default')

@section('title')

<h3>  
     Ajouter une assurance
</h3>
   
@endsection

@section('content')

<form action="{{ route("r-ajouterTypeAssurance") }}"  method="post">
    {{ csrf_field() }}
    <div class="row">
        <div class="col-5 offset-4  mb-4 ">
            <div class="card">
                <div class="card-header bg-info">
                    <h5>Ajouter une assurance pour une reservation</h5>
                </div>
                <div class="card-body">
                    <div class="col mb-2">
                            <label for="codeRerservation">Saisir un numero de réservation</label> 
                        <div class="col mb-2">
                            <select class="custom-select" id="numeroReservation" name="numeroReservation">
                                @foreach($collectionReservation as $uneReservation)                         
                                <option value="{{ $uneReservation->getCodeReservation() }}"> 
                                    {{$uneReservation->getCodeReservation()}}
                                </option>
                                @endforeach 
                            </select>     </div>
                    <div class="col mb-2">
                            <label for="idTypeAssurance">Saisir un type d'assurance</label>  
                            <div class="col mb-2">
                        
                            <select class="custom-select" id="idTypeAssurance" name="idTypeAssurance">
                                
                                @foreach($collectionTypeAssurance as $unTypeAssurance) 
                                <option value="{{ $unTypeAssurance->getId() }}"> 
                                    {{$unTypeAssurance->getNom()}}
                                </option>
                                @endforeach 
                            </select>     </div>
                    </div>
                    <div class="col-lg-4">
                        <form action="{{ route("r-ajouterTypeAssurance") }}" method="post" >
                            {{ csrf_field() }}
                            <div class="col-5 offset-4 text-center">
                                <button type="submit" id="validerAjouterTypeAssurance" class="btn btn-primary btn-lg">Valider</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            </div>

                </div>
            </div>
        </div>
    </div>
@endsection
