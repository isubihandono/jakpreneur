<?php
use App\Models\Role;
use Illuminate\Database\Seeder;
use App\Models\ProfilPendamping;

class FixPendampingPermission extends Seeder
{

  public function run()
  {
    $pendampingRole = Role::where('name', config('pkt.role_pendamping', 'pendamping'))->first();
    if ($pendampingRole)
    {
      $seedData = ProfilPendamping::get();
      foreach ($seedData as $p) {
        $user = $p->user;
        if ($user)
        {
          try {
            $user->roles()->attach($pendampingRole->id);          
          } catch (\Exception $ex) {
            //throw $th;
          }
        }
      }
    }

    $this->command->info('Pendamping Role Fixed!');
  }

}