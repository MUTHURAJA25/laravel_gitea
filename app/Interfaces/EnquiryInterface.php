<?php

namespace App\Interfaces;

interface EnquiryInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed;
}