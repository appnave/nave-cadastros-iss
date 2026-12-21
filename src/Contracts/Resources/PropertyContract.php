<?php

namespace Bildvitta\IssProduto\Contracts\Resources;

interface PropertyContract
{
    public const ENDPOINT_PREFIX = '/programmatic/properties';

    public function create(array $data): object;
}
