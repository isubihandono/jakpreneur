<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Contact;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\ContactRepository;

/**
 * Class EloquentContactRepository.
 */
class EloquentContactRepository extends EloquentBaseRepository implements ContactRepository
{
  public function __construct(Contact $contact)
  {
    parent::__construct($contact);
  }

  public function activate($id)
  {
    $contact = $this->model->find($id);
    return $contact ? $contact->update(['active',true]) : null;
  }

  public function deactivate($id)
  {
    $contact = $this->model->find($id);
    return $contact ? $contact->update(['active',false]) : null;
  }

  public function store(array $input)
  {
    $contact = $this->make($input);

    if (!$this->save($contact, $input)) {
      throw new GeneralException('Error Create Contact!');
    }

    return $contact;
  }

  public function update(Contact $contact, array $input)
  {
    $contact->fill($input);

    if (! $this->save($contact, $input)) {
      throw new GeneralException('Error Edit Contact');
    }

    return $contact;
  }

  private function save(Contact $contact, array $input)
  {
    if (! $contact->save($input)) {
      return false;
    }
    return true;
  }

  public function destroy(Contact $contact)
  {
    if (! $contact->delete()) {
      throw new GeneralException('Error Delete Contact');
    }

    return true;
  }
}
