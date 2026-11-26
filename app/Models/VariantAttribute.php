<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class VariantAttribute extends Model
{
    public $timestamps = false;

    public function values()
    {
        return $this->hasMany(VariantAttributeValue::class);
    }
}
