<?php

namespace Concept24\BooleanEditIndex\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BooleanEditIndexController extends Controller
{

    /**
     * Update model field value
     *
     * @param Request $request
     * @return array
     */
    public function update(Request $request)
    {
        $id = $request->id;
        $field = $request->field;
        $value = (bool)$request->value;

        $status_text = ($value)?'activ':'inactiv';
        $status_response = ($value)?200:500;


        //create an instance of a object
        $obj = $request->object::find($id);


        if (!$obj)
            return response([
                'success' => false,
                'message' => "Campul {$request->fieldName} nu a putut fi actualizat deoarece inregistrarea nu mai exista."
            ],500);

        $obj->$field = $value;

        $obj->save();

        return response([
            'success' => true,
            'message' =>"Campul {$request->fieldName} are statusul {$status_text} ",
            'obj'=>$obj,
        ],$status_response);
    }
}
