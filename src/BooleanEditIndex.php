<?php

namespace Concept24\BooleanEditIndex;

use Config;
use Laravel\Nova\Fields\Field;

class BooleanEditIndex extends Field
{
    /**
     * The field's component.
     *
     * @var string
     */
    public $component = 'boolean-edit-index';

    protected function resolveAttribute($resource, string $attribute): mixed
    {
        $this->setResourceId(data_get($resource, $resource->getKeyName()));

        return parent::resolveAttribute($resource, $attribute);
    }

    protected function setResourceId($id)
    {
        return $this->withMeta(['id' => $id, 'nova_path' => Config::get('nova.path')]);
    }
}
