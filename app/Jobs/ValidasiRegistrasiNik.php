<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\PesertaRegistrasi;
use App\Repositories\Contracts\PesertaRegistrasiRepository;

class ValidasiRegistrasiNik implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $registrasi;
    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(PesertaRegistrasi $registrasi, $data)
    {
      $this->registrasi = $registrasi;
      $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(PesertaRegistrasiRepository $repo)
    {
      $repo->validasiRegistrasi($this->registrasi, $this->data);
    }
}
