<?php

namespace Bildvitta\IssProduto\Models;

use Bildvitta\IssProduto\Traits\UsesProdutoDB;
use Illuminate\Database\Eloquent\Model;

class PropertyHolder extends Model
{
    use UsesProdutoDB;

    public $incrementing = false;

    public $timestamps = false;

    protected $connection = 'iss-produto';

    protected $primaryKey = false;

    protected $table = 'holder_property';

    protected $fillable = ['property_id', 'holder_uuid'];
}
