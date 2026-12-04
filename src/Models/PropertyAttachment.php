<?php

namespace Bildvitta\IssProduto\Models;

use Bildvitta\IssProduto\Traits\UsesProdutoDB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PropertyAttachment extends Model
{
    use SoftDeletes;
    use UsesProdutoDB;

    protected $connection = 'iss-produto';

    protected $table = 'property_attachments';

    protected $fillable = [
        'uuid',
        'name',
        'url',
        'format',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
