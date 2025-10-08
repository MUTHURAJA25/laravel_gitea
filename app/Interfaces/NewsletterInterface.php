<?php

namespace App\Interfaces;

interface NewsletterInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed;
}