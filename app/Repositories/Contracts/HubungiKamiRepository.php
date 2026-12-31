<?php

namespace App\Repositories\Contracts;

use App\Models\HubungiKami;

/**
 * Interface HubungiKami.
 */
interface HubungiKamiRepository extends BaseRepository
{
    public function activate($id);

    public function deactivate($id);

    public function store(array $input);

    public function update(HubungiKami $HubungiKami, array $input);

    public function destroy(HubungiKami $HubungiKami);
}
