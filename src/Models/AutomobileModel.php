<?php

namespace Bildvitta\IssProduto\Models;

use Bildvitta\IssProduto\Traits\UsesProdutoDB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class AutomobileModel extends Model
{
    use SoftDeletes;
    use UsesProdutoDB;

    protected $connection = 'iss-produto';

    protected $table = 'automobile_models';

    protected $fillable = [
        'automobile_brand_id',
        'uuid',
        'label',
        'slug',
    ];

    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(AutomobileBrand::class, 'automobile_brand_id');
    }

    public function versions(): HasOne
    {
        return $this->hasOne(AutomobileVersion::class);
    }
}
