<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\PesertaRegistrasi;
use Illuminate\Queue\SerializesModels;
use App\Notifications\RegistrasiPesertaNonDki;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class NotifyRegistrasiNonDki implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $registrasi;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(PesertaRegistrasi $registrasi)
    {
      $this->registrasi = $registrasi;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
      $this->registrasi->notify(new RegistrasiPesertaNonDki($this->registrasi));
    }
}
