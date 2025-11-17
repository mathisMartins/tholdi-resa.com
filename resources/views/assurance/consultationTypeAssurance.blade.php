@extends('layouts.default')

@section('title')

<h3>  
     Assurances proposées
</h3>
   
@endsection

@section('content')

@if (count($collectionTypeAssurance)>0)
<div class="row justify-content-center">
    <div class="col-8 offset-2">
        @foreach ($collectionTypeAssurance as $TypeAssuranceCourante)
        <div class="card ">  
            <div class="card-header bg-info">
                <h4>
                    {{
                    $TypeAssuranceCourante->getnom()
                    }}
                
               
            </div>
            <div class="card-body ">
                <p>
                    Description :
                    <br>
                    {{ 
                     
                        $TypeAssuranceCourante->getdescription()
                        
                    }}
                    
            </div>
            
        </div>
        <br>
        @endforeach
    </div>
</div>
@endif
@endsection