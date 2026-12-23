<?php

namespace Concept24\BooleanEditIndex\Http\Controllers;

use App\Http\Controllers\Controller;
use Concept24\BooleanEditIndex\BooleanEditIndex;
use Laravel\Nova\Http\Requests\NovaRequest;

class BooleanEditIndexController extends Controller
{
    /**
     * Update model field value
     *
     * @param  Request  $request
     * @return array
     */
    public function update(NovaRequest $request)
    {
        $value       = (bool) $request->value;
        $status_text = ($value) ? 'activ' : 'inactiv';

        $resourceClass = $request->resource();

        $resourceValidationRules = $resourceClass::rulesForUpdate($request);
        $fieldValidationRules    = $resourceValidationRules[$request->attribute] ?? [];

        if (! empty($fieldValidationRules)) {
            $validatedData = $request->validate(
                [
                    'value' => $fieldValidationRules,
                ]
            );
        }

        $model = $request->model()->find($request->id);
        if (! $model) {
            return response([
                'success' => false,
                'type'    => 'error',
                'message' => "Campul {$request->fieldName} nu a putut fi actualizat deoarece inregistrarea nu mai exista.",
            ], 500);
        }

        $resource = new $resourceClass($model);

        abort_unless($resource->authorizedToUpdate($request), 403);

        $isInlineBoolean = $resource->buildAvailableFields($request, ['fieldsForIndex'])->contains(
            fn ($field) => $field instanceof BooleanEditIndex && $field->attribute === $request->attribute
        );

        abort_unless($isInlineBoolean, 422, 'Campul nu poate fi editat inline.');

        $model->{$request->attribute} = $value;
        $model->save();

        return response([
            'success' => true,
            'type'    => 'success',
            'message' => "Campul {$request->fieldName} are statusul {$status_text} ",
        ], 200);
    }
}
