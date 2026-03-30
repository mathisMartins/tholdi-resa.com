@extends('layouts.default')

@section('title')
<h1 > Vos Souscription d'assurance </h1>
@endsection

@section('content')



@if (count($collectionSouscription)>0)
<div class="row justify-content-center">
    <div class="col-8 offset-2">
        @foreach ($collectionSouscription as $souscriptionCourante)
        <div class="card ">  
            <div class="card-header bg-info">
                <h4>
                    NUMERO DE SOUSCRIPTION : {{
                    $souscriptionCourante->getId()
                    }}
                </h4> 
                <h6>
                    EFFECTUEE LE : {{ 
                    $souscriptionCourante->getDatesouscription()->format('d/m/Y')
                    }}<br>

                </h6>
               
            </div>
            <div class="card-body ">
                <p>
                    
                    TYPE ASSURANCE : {{ $souscriptionCourante->getTypeassurance()->getNom()}}
                    <br>
                    
                    CODE RESERVATION : {{ $souscriptionCourante->getcodereservation() }}
                </p>
                
            </div>
        </div>
        <br>

        @endforeach
    </div>
</div>

@endif

@endsection