<?php

namespace Bildvitta\IssProduto\Models;

use Bildvitta\IssProduto\Traits\UsesProdutoDB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutomobileBrand extends Model
{
    use SoftDeletes;
    use UsesProdutoDB;

    public const AUTO_TYPES = [
        'car' => 'Carro',
        'bike' => 'Moto',
    ];

    protected $connection = 'iss-produto';

    protected $table = 'automobile_brands';

    protected $fillable = [
        'uuid',
        'type',
        'label',
        'slug',
    ];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function models(): HasOne
    {
        return $this->hasOne(AutomobileModel::class);
    }
}
