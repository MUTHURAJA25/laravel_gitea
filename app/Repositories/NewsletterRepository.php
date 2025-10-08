<?php

namespace App\Repositories;

use App\Models\Newsletter;
use App\Interfaces\NewsletterInterface;

class NewsletterRepository implements NewsletterInterface
{
    /**
     * @param array $data
     * @return mixed
     */
    public function create(array $data): mixed
    {
        return Newsletter::create($data);
    }
}