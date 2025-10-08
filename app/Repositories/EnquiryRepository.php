<?php

namespace App\Repositories;

use App\Models\Enquiry;
use App\Interfaces\EnquiryInterface;

class EnquiryRepository implements EnquiryInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed
    {
        return Enquiry::create($data);
    }
}