<?php

namespace App\Interfaces;

interface ContactusInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed;
}