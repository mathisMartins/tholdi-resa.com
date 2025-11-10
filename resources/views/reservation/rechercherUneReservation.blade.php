@extends('layouts.default')

@section('title')
<h1 > Rechercher reservation </h1>
@endsection

@section('content')
<form action="{{route('r-resultatRechercheReservation')}}" method="post">
    <div class="row">
        <div class="col mb-2">
            <label class="control-label" for="dateDebutReservation">Rechercher une reservation </label>
        </div>
        <div class="col mb-2">
            <input type="date"  min="{{date('Y-m-d')}}" id="date" name="date"  placeholder="date de recherche de la réservation">
        </div>
    </div>
    <div class="row">
        <div class="col-5 offset-4 text-center">
            <button type="submit" id="validerReservation" method="post" class="btn btn-primary btn-lg">Suivant</button>
        </div>
    </div>
</form>
@endsection

