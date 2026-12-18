<?php

declare(strict_types=1);

namespace RPWebDevelopment\HasImageLaravel\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use RPWebDevelopment\HasImageLaravel\Dto\ImageDetails;

class ImagePath implements CastsAttributes
{

    public function get(Model $model, string $key, mixed $value, array $attributes)
    {
        if (
            !method_exists($model, 'getImageDetails')
            || !method_exists($model, 'getImage')
        ) {
            return $value;
        }

        /** @var ImageDetails $imageDetails */
        $imageDetails = $model->getImageDetails();
        $field = str_replace($imageDetails->attributePrefix . '_', '', $key);
        $filepath = $model->{$field};

        return $model->getImage($filepath);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes)
    {
        return $value;
    }
}
