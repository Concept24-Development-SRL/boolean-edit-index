<?php

namespace Concept24\BooleanEditIndex\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Nova\Http\Requests\NovaRequest;

class BooleanEditIndexController extends Controller
{

    /**
     * Update model field value
     *
     * @param Request $request
     * @return array
     */
    public function update(NovaRequest $request)
    {
        $value = (bool)$request->value;
        $status_response = ($value)?200:500;
        $status_text = ($value)?'activ':'inactiv';

        $resourceClass = $request->resource();

        $resourceValidationRules = $resourceClass::rulesForUpdate($request);
        $fieldValidationRules = $resourceValidationRules[$request->attribute]  ?? [];

        if (!empty($fieldValidationRules)) {
            $validatedData = $request->validate(
                [
                    'value' => $fieldValidationRules,
                ]
            );
        }

        $model = $request->model()->find($request->id);
        if (!$model)
            return response([
                'success' => false,
                'type'=>'error',
                'message' => "Campul {$request->fieldName} nu a putut fi actualizat deoarece inregistrarea nu mai exista."
            ],500);

        $model->{$request->attribute} = $request->value;
        $model->save();

        return response([
            'success' => true,
            'type'=>'error',
            'message' =>"Campul {$request->fieldName} are statusul {$status_text} ",

        ],$status_response);
    }
}
