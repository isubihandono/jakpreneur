<?php

namespace App\Http\Controllers\Backend;

use App\Http\Resources\ContactListResource;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\ContactRepository;
use App\Utils\RequestSearchQueryOracle;

class ContactController extends BackendController
{
  protected $contact;

  public function __construct(ContactRepository $contact)
  {
      $this->contact = $contact;
  }

  public function index(Request $request)
  {
    if ($request->q) {
      $data = $this->contact->select(['id', 'nrk', 'nama', 'ponsel', 'kode_skpd'])
              ->with('skpd')
              ->actives()
              ->where('nama','like', '%' . $request->q . '%')
              ->orWhere('nrk','like', '%' . $request->q . '%')
              ->orWhere('ponsel','like', '%' . $request->q . '%')
              ->orWhere('kode_skpd','like', '%' . $request->q . '%')
              // ->orWhere('ref_skpd.nama','like', '%' . $request->q . '%')
              ->groupBy(['id', 'nrk', 'nama', 'ponsel', 'kode_skpd'])
              ->get();
      return $data;
    }

    if ($request->skpd) {
      $skpd_ids = $this->mappingSkpd($request->skpd);
      $data = $this->contact->select([
          'contacts.id',
          'contacts.nrk',
          'contacts.nama',
          'contacts.ponsel',
          'contacts.kode_skpd',
          // 'profil_admin.email'
        ])
        ->leftJoin('ref_skpd', 'ref_skpd.kode', '=', 'contacts.kode_skpd')
        // ->leftJoin('profil_admin', 'profil_admin.nrk', '=', 'contacts.nrk')
        ->where('contacts.active', true)
        ->whereIn('ref_skpd.id', $skpd_ids)
        ->groupBy([
            'contacts.id',
            'contacts.nrk',
            'contacts.nama',
            'contacts.ponsel',
            'contacts.kode_skpd'
          ])
        ->get();
      return $data;
    }
    return $this->contact->select(['id', 'nrk', 'nama', 'ponsel', 'kode_skpd'])->with('skpd')->actives()->get();
  }

  public function search(Request $request)
  {
    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'contacts.created_at']);
    }

    $query = $this->contact->query()
      ->select([
        'contacts.id',
        'contacts.nrk',
        'contacts.nama',
        'contacts.ponsel',
        'contacts.created_at',
        'contacts.active',
        'ref_skpd.nama as nama_skpd'
      ])
      ->join('ref_skpd', 'ref_skpd.kode', 'contacts.kode_skpd')
      ->groupBy([
        'contacts.id',
        'contacts.nrk',
        'contacts.nama',
        'contacts.ponsel',
        'contacts.created_at',
        'contacts.active',
        'ref_skpd.nama'
      ]);


    if ($request->get('exportData')) {
      $mapping = $query->get()->map(function ($row) {
        return [
          'NRK' => $row->nrk,
          'Nama Lengkap' => $row->nama,
          'Ponsel' => $row->ponsel,
          'SKPD' => $row->nama_skpd,
          'Tanggal Didaftarkan' => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') : '',
          'Aktif' => $row->active ? 'Ya' : 'Tidak',
        ];
      });


      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'contacts.id',
        'contacts.nrk',
        'contacts.nama',
        'contacts.ponsel',
        'contacts.created_at',
        'contacts.active',
        'ref_skpd.nama as nama_skpd'
      ]);

      return $requestSearchQuery->fastExport($mapping, 'contact_jakpreneur');
    }

    $cache_key = Contact::CACHE_TAG . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Contact::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'contacts.id',
        'contacts.nrk',
        'contacts.nama',
        'contacts.ponsel',
        'contacts.created_at',
        'contacts.active',
        'ref_skpd.nama'
      ]);
      $result = $requestSearchQuery->result([
        'contacts.id',
        'contacts.nrk',
        'contacts.nama',
        'contacts.ponsel',
        'contacts.created_at',
        'contacts.active',
        'ref_skpd.nama'
      ]);
      return ContactListResource::collection($result);
    });
    return $data;
  }

  public function activeToggle(Contact $contact)
  {
    $this->authorize('Manage Content');
    $contact->update(['active' => !$contact->active]);

    return json_encode(['active' => $contact->active]);
  }

  public function show($slug)
  {
    $find = Contact::findBySlug($slug);
    $contact = Contact::where('id', $find->id)->with('skpd')->first();

    return $contact;
  }

  public function exist(Request $request)
  {
    $ada = Contact::query()->where('nrk', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Content');

    $request->merge(['created_by' => auth()->user()->id]);
    $this->contact->store($request->input());

    return $this->redirectResponse($request, 'Kontak berhasil disimpan.');
  }

  public function update(Contact $contact, Request $request)
  {
    $this->authorize('Manage Content');

    $this->contact->update($contact, $request->input());

    return $this->redirectResponse($request, 'Kontak berhasil diupdate.');
  }

  public function destroy(Contact $contact, Request $request)
  {
    $this->authorize('Manage Referensi');

    $this->contact->destroy($contact);

    return $this->redirectResponse($request, 'Contact telah dihapus!');
  }
}
