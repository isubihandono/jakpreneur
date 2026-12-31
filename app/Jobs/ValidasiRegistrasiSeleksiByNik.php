<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\PesertaRegistrasi;
use App\Models\RekrutmenSeleksi;
use App\Repositories\Contracts\PesertaRegistrasiRepository;

class ValidasiRegistrasiSeleksiByNik implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $registrasi;
    protected $seleksi;
    protected $data;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(PesertaRegistrasi $registrasi, RekrutmenSeleksi $seleksi, $data)
    {
      $this->registrasi = $registrasi;
      $this->seleksi = $seleksi;
      $this->data = $data;
    }
    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(PesertaRegistrasiRepository $repo)
    {
      $repo->validasiRegistrasiSeleksi($this->registrasi, $this->seleksi, $this->data);
    }
}
