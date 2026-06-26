<?php

namespace App\Repositories\Contracts;

use App\Models\Contact;

interface ContactRepositoryInterface
{
    public function getContact(): ?Contact;

    public function updateOrCreate(array $data): Contact;
}
