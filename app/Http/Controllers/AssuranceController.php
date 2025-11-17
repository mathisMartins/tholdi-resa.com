<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Model\TypeassuranceQuery;
use App\Http\Model\Typeassurance;
use Propel\Runtime\Propel;

class AssuranceController extends Controller
{
    
    public function consultationTypeAssurance(Request $request){
        $collectionTypeAssurance = TypeassuranceQuery::create()
                
                ->find();

        
        
        return view('assurance.consultationTypeAssurance',
                ['collectionTypeAssurance' => $collectionTypeAssurance]);
    }
}
