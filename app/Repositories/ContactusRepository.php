<?php

namespace App\Repositories;

use App\Models\Contactus;
use App\Interfaces\ContactusInterface;

class ContactusRepository implements ContactusInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed
    {
        return Contactus::create($data);
    }
}