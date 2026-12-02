<?php

namespace Bildvitta\IssProduto\Models;

use Bildvitta\IssProduto\Traits\UsesProdutoDB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutomobileVersion extends Model
{
    use SoftDeletes;
    use UsesProdutoDB;

    protected $connection = 'iss-produto';

    protected $table = 'automobile_versions';

    protected $fillable = [
        'uuid',
        'label',
        'slug',
        'automobile_model_id',
    ];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function model(): BelongsTo
    {
        return $this->belongsTo(AutomobileModel::class, 'automobile_model_id');
    }
}
