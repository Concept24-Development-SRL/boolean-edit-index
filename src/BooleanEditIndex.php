<?php

namespace Concept24\BooleanEditIndex;

use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Requests\NovaRequest;
use Config;

class BooleanEditIndex extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'boolean-edit-index';

    protected function resolveAttribute($resource, $attribute)
    {
        $this->setResourceId(data_get($resource, $resource->getKeyName()));

        return parent::resolveAttribute($resource, $attribute);
    }

    protected function setResourceId($id)
    {
        return $this->withMeta(['id' => $id, 'nova_path' => Config::get('nova.path')]);
    }
}
