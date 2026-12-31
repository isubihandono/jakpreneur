<?php

namespace App\Repositories\Contracts;

use App\Models\Contact;

/**
 * Interface Contacttory.
 */
interface ContactRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function store(array $input);

    public function update(Contact $contact, array $input);

    public function destroy(Contact $contact);
}
