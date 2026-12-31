<?php

namespace App\Listeners;

use App\Events\AdminRegistered;
use App\Events\PesertaRegistered;
use App\Notifications\AdminAdded;
use App\Events\KasatpelRegistered;
use App\Jobs\ValidasiRegistrasiNik;
use App\Events\PendampingRegistered;
use App\Jobs\NotifyRegistrasiNonDki;
use App\Notifications\KasatpelAdded;
use App\Events\PesertaRegisterDeleted;
use App\Notifications\PendampingAdded;
use App\Events\PesertaNonDkiRegistered;
use App\Events\PesertaRegisterAccepted;
use App\Events\PesertaRegisterRejected;
use App\Events\PesertaSeleksiRegistered;
use App\Notifications\RegistrasiPeserta;
use App\Events\PartisipanSeleksiRegistered;
use App\Jobs\ValidasiRegistrasiSeleksiByNik;
use App\Events\PesertaRegisterNonDkiAccepted;
use App\Events\PesertaRegisterNonDkiRejected;
use App\Events\PesertaRekrutmenRegisterAccepted;
use App\Notifications\PartisipanSeleksiAdded;
use App\Notifications\RegistrasiPesertaAccepted;
use App\Notifications\RegistrasiPesertaRejected;
use App\Notifications\RegistrasiPesertaNonDkiAccepted;
use App\Notifications\RegistrasiPesertaNonDkiRejected;
use App\Notifications\RegistrasiPesertaRekrutmenAccepted;

class RegistrasiEventListener
{
  /**
   * @param $event
   */
  public function onRegistered(PesertaRegistered $event)
  {
    \Log::notice('Registrasi dengan NIK: ' . $event->registrasi->nik);
        //kirim email ke peserta yang baru saja mendaftar
    $registrasi = $event->registrasi;
    $data = $event->data;
    //notifikasi saat pendaftaran didisable atas permintaan user untuk mengurangi delay dan error saat registrasi karena service email error
    // $registrasi->notify(new RegistrasiPeserta($registrasi));
        //lakukan validasi otomatis via api dukcapil
    ValidasiRegistrasiNik::dispatch($registrasi, $data);
  }

  public function onRegisteredNonDki(PesertaNonDkiRegistered $event)
  {
    \Log::notice('Registrasi peserta non DKI dengan NIK: ' . $event->registrasi->nik);
        //kirim email ke peserta yang baru saja mendaftar
    $registrasi = $event->registrasi;
    //notifikasi saat pendaftaran didisable atas permintaan user untuk mengurangi delay dan error saat registrasi karena service email error
    // $registrasi->notify(new RegistrasiPeserta($registrasi));
        //lakukan validasi otomatis via api dukcapil
    NotifyRegistrasiNonDki::dispatch($registrasi);
  }

  public function onSeleksiRegistered(PesertaSeleksiRegistered $event)
  {
    \Log::notice('Registrasi peserta seleksi dengan NIK: ' . $event->registrasi->nik);
        //kirim email ke peserta yang baru saja mendaftar
    $registrasi = $event->registrasi;
    $seleksi = $event->seleksi;
    $data = $event->data;
    //lakukan validasi otomatis via api dukcapil
    ValidasiRegistrasiSeleksiByNik::dispatch($registrasi, $seleksi, $data);
  }

  public function onPartisipanSeleksiRegistered(PartisipanSeleksiRegistered $event)
  {
    \Log::notice('Mendaftar di seleksi pendamping: ' . $event->seleksi->nama);
    //kirim email ke peserta yang baru saja mendaftar
    $user = $event->user;
    $user->notify(new PartisipanSeleksiAdded($event->seleksi));
  }

  public function onAdminAdded(AdminRegistered $event)
  {
    \Log::notice('Tambah Admin SKPD dengan NRK: ' . $event->admin_skpd->nrk);
        //kirim email ke peserta yang baru saja mendaftar
    $admin_skpd = $event->admin_skpd;
    $admin_skpd->notify(new AdminAdded($admin_skpd));
  }

  public function onKasatpelAdded(KasatpelRegistered $event)
  {
    \Log::notice('Tambah Kasatpel dengan NRK: ' . $event->kasatpel->nrk);
        //kirim email ke peserta yang baru saja mendaftar
    $kasatpel = $event->kasatpel;
    $kasatpel->notify(new KasatpelAdded($kasatpel));
  }

  public function onPendampingAdded(PendampingRegistered $event)
  {
    \Log::notice('Tambah Pendamping dengan IDPHL: ' . $event->pendamping->idphl);
        //kirim email ke peserta yang baru saja mendaftar
    $pendamping = $event->pendamping;
    $pendamping->notify(new PendampingAdded($pendamping));
  }

  /**
   * @param $event
   */
  public function onAccepted(PesertaRegisterAccepted $event)
  {
    \Log::notice('Telah di ACCEPT registrasi dengan NIK: ' . $event->registrasi->nik);
    $registrasi = $event->registrasi;
    $registrasi->notify(new RegistrasiPesertaAccepted($registrasi));
  }

  public function onAcceptedNonDki(PesertaRegisterNonDkiAccepted $event)
  {
    \Log::notice('Telah di ACCEPT registrasi Non DKI dengan NIK: ' . $event->registrasi->nik);
    $registrasi = $event->registrasi;
    $registrasi->notify(new RegistrasiPesertaNonDkiAccepted($registrasi));
  }

  public function onPesertaRekrutmenAccepted(PesertaRekrutmenRegisterAccepted $event)
  {
    \Log::notice('Telah di ACCEPT Peserta Rekrutmen registrasi dengan NIK: ' . $event->registrasi->nik);
    $registrasi = $event->registrasi;
    $registrasi->notify(new RegistrasiPesertaRekrutmenAccepted($registrasi));
  }
  /**
   * @param $event
   */
  public function onRejected(PesertaRegisterRejected $event)
  {
    \Log::notice('Telah di REJECT registrasi dengan NIK: ' . $event->registrasi->nik);
    $registrasi = $event->registrasi;
    $registrasi->notify(new RegistrasiPesertaRejected($registrasi));
    //hapus data dari daftar registrasi karena kemungkinan salah memasukan nomor KK
    $registrasi->delete();
  }

  public function onRejectedNonDki(PesertaRegisterNonDkiRejected $event)
  {
    \Log::notice('Telah di REJECT registrasi Non DKI dengan NIK: ' . $event->registrasi->nik);
    $registrasi = $event->registrasi;
    $registrasi->notify(new RegistrasiPesertaNonDkiRejected($registrasi));
    //hapus data dari daftar registrasi karena kemungkinan salah memasukan nomor KK
    $registrasi->delete();
  }

  public function onDeleted(PesertaRegisterDeleted $event)
  {
    \Log::notice('Telah di DIHAPUS registrasi dengan NIK: ' . $event->registrasi->nik);
  }

  /**
   * Register the listeners for the subscriber.
   *
   * @param \Illuminate\Events\Dispatcher $events
   */
  public function subscribe($events)
  {
    $events->listen(
      PesertaRegistered::class,
      'App\Listeners\RegistrasiEventListener@onRegistered'
    );

    $events->listen(
      PesertaNonDkiRegistered::class,
      'App\Listeners\RegistrasiEventListener@onRegisteredNonDki'
    );

    $events->listen(
      PesertaSeleksiRegistered::class,
      'App\Listeners\RegistrasiEventListener@onSeleksiRegistered'
    );

    $events->listen(
      PartisipanSeleksiRegistered::class,
      'App\Listeners\RegistrasiEventListener@onPartisipanSeleksiRegistered'
    );

    $events->listen(
      AdminRegistered::class,
      'App\Listeners\RegistrasiEventListener@onAdminAdded'
    );

    $events->listen(
      KasatpelRegistered::class,
      'App\Listeners\RegistrasiEventListener@onKasatpelAdded'
    );

    $events->listen(
      PendampingRegistered::class,
      'App\Listeners\RegistrasiEventListener@onPendampingAdded'
    );

    $events->listen(
      PesertaRegisterAccepted::class,
      'App\Listeners\RegistrasiEventListener@onAccepted'
    );

    $events->listen(
      PesertaRegisterNonDkiAccepted::class,
      'App\Listeners\RegistrasiEventListener@onAcceptedNonDki'
    );

    $events->listen(
      PesertaRekrutmenRegisterAccepted::class,
      'App\Listeners\RegistrasiEventListener@onPesertaRekrutmenAccepted'
    );

    $events->listen(
      PesertaRegisterRejected::class,
      'App\Listeners\RegistrasiEventListener@onRejected'
    );

    $events->listen(
      PesertaRegisterNonDkiRejected::class,
      'App\Listeners\RegistrasiEventListener@onRejectedNonDki'
    );

    $events->listen(
      PesertaRegisterDeleted::class,
      'App\Listeners\RegistrasiEventListener@onDeleted'
    );

  }
}
