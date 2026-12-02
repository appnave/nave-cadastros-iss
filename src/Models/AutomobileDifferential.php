<?php

namespace Bildvitta\IssProduto\Models;

use Bildvitta\IssProduto\Traits\UsesProdutoDB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutomobileDifferential extends Model
{
    use SoftDeletes;
    use UsesProdutoDB;

    protected $connection = 'iss-produto';

    protected $table = 'automobile_differentials';

    protected $fillable = [
        'uuid',
        'label',
        'value',
    ];
}
