<?php

namespace Bildvitta\IssProduto\Resources;

use Bildvitta\IssProduto\Contracts\Resources\PropertyContract;
use Bildvitta\IssProduto\IssProduto;

class PropertyResource implements PropertyContract
{
    public function __construct(private IssProduto $issProduto)
    {
    }

    public function create(array $data): object
    {
        return $this->issProduto->request->post(self::ENDPOINT_PREFIX, $data)->object();
    }
}
