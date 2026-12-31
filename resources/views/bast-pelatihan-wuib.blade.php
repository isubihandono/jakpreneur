<!DOCTYPE html>

<html>
<head>

  @php
    $year = $data['date_all']->format('Y');
    $date = $data['date_all']->format('d');
    $dateM = $data['date_all']->format('m');
    $days = $data['date_all']->format('l');
    $month = $data['date_all']->format('F');
  @endphp
  <body>
    <div>
      <p style="text-align: center;">
        BERITA ACARA SERAH TERIMA BARANG <br/>
        Nomor : {{ $data['peserta']['nomor_bast']}}
      </p>
    </div>
    <table style="width: 100%;">
      <tr>
        <td>
          <p align="justify">
            Pada hari ini, {{ $days }} tanggal {{ $date }} bulan {{$month }} tahun {{ $year }} yang bertanda tangan dibawah ini :</p>
          </td>
        </tr>
      </table>
      <table>
        <tr>
          <td>Nama</td>
          {{-- <td>:</td> --}}
          <td>: {{$data['kasi']['kasi_nama']}}</td>
        </tr>
        <tr>
          <td>NIP</td>
          {{-- <td>:</td> --}}
          <td>: {{$data['kasi']['kasi_nrk']}}</td>
        </tr>
        <tr>
          <td>Jabatan</td>
          {{-- <td>:</td> --}}
          <td>: {{$data['kasi']['kasi_jabatan']}}</td>
        </tr>
        <tr>
          <td>Unit Kerja</td>
          {{-- <td>:</td> --}}
          <td>: {{$data['kasi']['skpd_nama']}}</td>
        </tr>
        <tr>
          <td colspan="3">
          <p align="justify">Selanjutnya disebut <b>PIHAK PERTAMA</b>.</p>
          </td>
        </tr>
        <tr>
          <td>Nama</td>
          {{-- <td style="background-color: red;">:</td> --}}
          <td>: {{ $data['peserta']['nama'] }}</td>
        </tr>
        <tr>
          <td>NIK</td>
          {{-- <td>:</td> --}}
          <td>: {{ $data['peserta']['nik']}}</td>
        </tr>
        <tr>
          <td>Alamat KTP</td>
          {{-- <td>:</td> --}}
          <td>: {{ $data['peserta']['alamat'] }} </td>
        </tr>
        <tr>
          <td>Nomor Izin Berusaha</td>
          {{-- <td>:</td> --}}
          <td>: {{ $data['peserta']['nib']}}</td>
        </tr>
        {{-- <tr>
          <td></td>
        </tr> --}}
        <tr>
          <td>Jenis Usaha</td>
          {{-- <td>:</td> --}}
          <td>: {{ $data['peserta']['jenis_usaha']}}</td>
        </tr>
      </table>
      <p align="justify">Selanjutnya disebut <b>PIHAK KEDUA</b>.</p>
      <p>Menyatakan bahwa Penyerahan Sarana/Prasarana Produksi kepada Peserta Kegiatan Penumbuhan Wirausaha Industri Baru Komoditi <span style="text-transform:lowercase;">{{ $data['pelatihan']}}</span> dilakukan dengan ketentuan sebagai berikut:</p>
      <table style="padding-left: 15px;">
        <tr>
          <span style="padding-left: 15px;">1.</span><td align="justify">PIHAK KESATU menyerahkan sarana/prasarana produksi kepada PIHAK KEDUA, untuk digunakan sebagai peralatan penunjang kegiatan produksi. Adapun Sarana/Prasarana Produksi yang diserahkan adalah sebagai berikut:</span></td>
        </tr>
      </table>
        <table style="padding-top: 10px; padding-bottom: 10px; text-align: center; width: 100%; border: 1px solid black; border-collapse: collapse;">
          <tr>
            <th style="width: 5%;  padding:5px; border: 1px solid black; border-collapse: collapse;";><b>No</b></th>
            <th style="width: 70%; padding:5px; border: 1px solid black; border-collapse: collapse;";><b>Nama Sarana/Prasarana</b></th>
            <th style="width: 25%; padding:5px; border: 1px solid black; border-collapse: collapse;";><b>Merek/Tipe</b></th>
            <th style="width: 25%; padding:5px; border: 1px solid black; border-collapse: collapse;";><b>Jumlah</b></th>
            <th style="width: 25%; padding:5px; border: 1px solid black; border-collapse: collapse;";><b>Kondisi</b></th>
          </tr>
          @foreach ($data['nama_barang'] as $key => $value)
          <tr>
            <td style="padding:5px; border: 1px solid black; border-collapse: collapse;";> {{ $key + 1 }}  </td>
            <td style="padding:5px; border: 1px solid black; border-collapse: collapse;";> {{ $value }}  </td>
            <td style="padding:5px; border: 1px solid black; border-collapse: collapse;";> {{ !empty($data['type_barang'][$key]) ? $data['type_barang'][$key] : '' }} </td>
            <td style="padding:5px; border: 1px solid black; border-collapse: collapse;";> {{ $data['jumlah_barang'] }}  </td>
            <td style="padding:5px; border: 1px solid black; border-collapse: collapse;";>   </td>
          </tr>
          @endforeach
        </table>
        <table  style="padding-left: 15px;">
          <tr>
            <span style="padding-left: 15px;">2.</span><td align="justify">PIHAK KEDUA, wajib menggunakan dan merawat sarana/prasarana produksi dimaksud untuk kegiatan produksi, serta dilarang menjual atau memindah-tangankan kepada pihak lain dengan alasan apapun. Jika terjadi hal-hal tersebut maka bersedia untuk mengadakan kembali sarana/prasarana produksi yang telah diperjualbelikan atau dipindahtangankan dalam jangka waktu 3 (tiga) bulan serta akan diberikan sanksi berupa larangan memperoleh fasilitasi Program Pengembangan Kewirausahaan Terpadu selama 2 (dua) tahun.</td>
          </tr>
        </table>
        <div style="page-break-after: always;"></div>
        <p align="justify">Demikian Berita Acara Serah Terima ini dibuat dengan sebenar-benarnya dengan penuh tanggung jawab dan dibuat dalam rangkap 2 (dua).</p>

        <div style="width: 30%; float: left; text-align: center;">
          <p>PIHAK KEDUA</p>
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
          <p class="">{{$data['peserta']['nama']}} <br/> NIK. {{$data['peserta']['nik']}}</p>
        </div>

        <div style="float: left; width: 40%; text-align: center;">
          <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <div>
            <p style="text-align: center;">
              Mengetahui,
              <br/>
              <span style="text-transform:capitalize;"> {{$data['kasi']['skpd_nama']}}</span>
            </p>
          <br/>
        </div>
        <br/>
        <br/>
        <br/>
        <br/>
        <br/>
        <p class="">{{$data['kasi']['kasudin_nama']}} <br/> NIP. {{$data['kasi']['kasudin_nrk']}}</p>
        </div>

        <div style="float: right; width: 30%; text-align: center;">
          <p>PIHAK KESATU</p>
          <br/>
          <br/>
          <br/>
          <br/>
          <br/>
          <p class="">{{ $data['kasi']['kasi_nama']}} <br/> NIP. {{ $data['kasi']['kasi_nrk'] }}</p>
        </div>

        </body>
      </head>
      </html>
