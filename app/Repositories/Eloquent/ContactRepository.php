<?php

namespace App\Repositories\Eloquent;

use App\Models\Contact;
use App\Repositories\Contracts\ContactRepositoryInterface;
use Illuminate\Support\Facades\Cache;

class ContactRepository implements ContactRepositoryInterface
{
    private const CACHE_KEY = 'global_contact';

    public function getContact(): ?Contact
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return Contact::first();
        });
    }

    public function updateOrCreate(array $data): Contact
    {
        $id = Contact::query()->value('id') ?? 1;

        $contact = Contact::updateOrCreate(
            ['id' => $id],
            $data
        );

        Cache::forget(self::CACHE_KEY);

        return $contact;
    }
}
