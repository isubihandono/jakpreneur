<!DOCTYPE html>

<html>
<head>

  <style>
    @page { margin: 0; }
    body {
      background-repeat: no-repeat;
      /* background-color: rgb(130, 22, 22); */
    }

    .font{
      font-family:Arial, sans-serif;

    }
    .square
    {
      /* padding:10px; */
      /* border:2px solid gray; */
      background-image: url("{{public_path('/assets/pdf/7.png')}}");
      background-size: cover;
      /* display:block; */
      background-repeat: no-repeat;
      /* padding: 10; */
    }

    .square:after{
      content:"";
      position:absolute;
      top:0px;
      left:0;
      right:20px;
      bottom:0;
      background:url("{{public_path('/assets/pdf/6.png')}}") no-repeat right bottom;
      width: 1000px;
      z-index: -999;
    }


    .triangle
    {
      padding:10px;
      /* border:2px solid gray; */
      background-image: url("{{public_path('/assets/pdf/2.png')}}");
      background-size: cover;
      display:block;
      background-repeat: no-repeat;
      /* padding: 10; */
    }

    .triangle:after{
      content:"";
      position:absolute;
      top:0px;
      left:0px;
      right:20px;
      bottom: ;
      /* background:url("{{public_path('/assets/pdf/6ok.png')}}") no-repeat right top; */ */ */
      width: 1000px;
      z-index: -999;
      /* margin-right: 10px */
    }

    .circle
    {
      /* padding:10px; */
      /* border:2px solid gray; */
      background-image: url("{{public_path('/assets/pdf/5.png')}}");
      background-size: cover;
      display:block;
      background-repeat: no-repeat;
      /* padding: 10; */
    }




    .cross
    {
      padding:10px;
      /* border:2px solid gray; */
      background-image: url("{{public_path('/assets/pdf/4.png')}}");
      background-size: cover;
      display:block;
      background-repeat: no-repeat;
      /* padding: 10; */
    }

    .circle:after{
      content:"";
      position:absolute;
      top:0px;
      left:0px;
      right:20px;
      bottom: ;
      /* background:url("{{public_path('/assets/pdf/6ok.png')}}") no-repeat right top; */ */ */
      width: 1000px;
      z-index: -999;
      /* margin-right: 10px */
    }



    .img {
      width: 1000%;
      height: 1200px;
    }

    .header-yellow {
      background-color:#fded64;
      height: 10%;
      margin: 0px;
      width: 96%;
    }

    .img-yellow{
      float: right;
      margin-right: 8%;
      width: 15%;
      margin-top: 10px;
    }

    .header-red{
      background-color: #f9643e;
      height: 5%;
      margin: 0px;
      width: 96%;
    }

    .card-left {
      width: 25%;
      height: 100%;
      background-color: antiquewhite;
      margin-left: 10px;
      position: absolute;
      margin-top: 10px;
      border-top-left-radius: 60%;
      border-top-right-radius: 60%;
    }

    .clear {
      clear: both;
    }

    .card-setengah {
      width: 96.5%;
      height: 45%;
      background-color: antiquewhite;
      margin-left: 0.2%;
      /* position: absolute; */
      margin-top: 3%;

      /* border-top-left-radius: 90%;
      border-top-right-radius: 90%; */
    }

    .card-rigth {
      background-color: aquamarine;
    }

    .bulat-foto {
      background-color: black;
      width: 135px;
      margin-left: 33px;
      margin-top: 30px;
      height: 135px;
      border-radius: 100%;
    }

    .bulat-foto1 {
      /* background-color: black; */
      width: 135px;
      margin-left: 33px;
      margin-top: 30px;
      height: 135px;
      border-radius: 100%;
    }

    .text-red{
      float: right;
      margin-right: 2%;
      font-family: Verdana, Geneva, Tahoma, sans-serif;
      font-size: 36px;
      margin-top: -0px;
      margin-top: 5px;
    }

    .text-left{
      margin-left: 15px;
      /* background-color: rgb(255, 252, 252); */
      width: 170px;
      text-align: left;
      line-height: 0.9;
    }
    /* .text-left-page2{
      margin-left: 2%;
      background-color: rgb(207, 46, 46);
      width: 28.1%;
      margin-top: 0.5%;
      position: relative;
      text-align: left;
      line-height: 0.9;
      height: 46.5%;
    } */
    .text-right{
      margin-left: 220px;
      /* background-color: rgb(255, 255, 255); */
      width: 500px;
      text-align: left;
      margin-top: 80px;
      line-height: 0.9;

    }


    /* .text-right-page2{
      margin-top: 0.5%;
      margin-left: 30%;
      background-color: antiquewhite;
      background-color: rgb(255, 255, 255);
      width: 50%;
      text-align: left;
      margin-top: 5%;
      margin-top: 5px;
      line-height: 0.9;
      height: 48%;
      position: relative;
    } */


    .left-half {
      background-color: #antiquewhite;
      position: absolute;
      margin-left: 3%;
      left: 0px;
      width: 22%;
      height: 30%;
      line-height: 0.9;
    }

    .right-half {
      /* background-color: red; */
      position: absolute;
      right: 0px;
      width: 68%;
      height: 30%;
      margin-right: 5%;
      margin-top: 3%;

    }

    .row-lable {
      /* padding-bottom: 10px; */
    }

    .text-lable {
      font-weight: bold;
      font-size: 18px;
      text-align: left;
    }

    .text-lable-left {
      font-weight: normal;
      font-size: 18px;
      text-align: left;
    }


    .text-value {
      font-size: 12px;

    }

    .sectionContent {
      float: right;
      width: 72.5%;
    }

    .sectionTitle h1 {
      font-family: Verdana, Geneva, Tahoma, sans-serif;
      font-size: 0.89em;
      color: #cf8a05;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .sectionContent h2 {
      font-family: Verdana, Geneva, Tahoma, sans-serif;
      font-size: 1.5em;
      margin-bottom: -2px;
    }

    .subDetails {
      /* font-size: 80%; */
      /* font-style: italic; */
      margin-bottom: 3px;
    }

    .tabel {
      font-family: sans-serif;
      color: #444;
      border-collapse: collapse;
      width: 90%;
      border: 1px solid #e56f0e;
      margin-left: auto; */
      /margin-right: auto;
    }

    .tabel tr th {
      background: #e56f0e;
      color: #fff;
      border: 1px solid #e56f0e;
      font-size: 12px;
      font-family: Verdana, Geneva, Tahoma, sans-serif;
    }

    .tabel,
    th,
    td {
      padding: 8px 20px;
      text-align: left;
      border: 1px solid #e56f0e;
      font-size: 12px;
    }

    .tabel tr:hover {
      background-color: #f5f5f5;
      border: 1px solid #e56f0e;
      font-size: 12px;
    }

    .tabel tr:nth-child(even) {
      background-color: #f2f2f2;
      border: 1px solid #e56f0e;
    }

  </style>
</head>
<body class="square">
  <div>
    <div class="card-left">

      <div class="">
        @if(!$profil->has_photo && $profil->jenis_kelamin == '2') 
        <img class="bulat-foto1" src="{{URL::asset('/images/wanita.png')}}" >
        @elseif(!$profil->has_photo && $profil->jenis_kelamin == '1')
        <img class="bulat-foto1" src="{{URL::asset('/images/pria.png')}}" >
        @else
        <img class="bulat-foto" src="{{ $profil->photo }}" >  
        @endif
       
       
        
      </div>

      {{-- <img src="travel/{{ $photo->thumbnail_path or 'path/to/default.jpg'}}" > --}}



      <div class="text-left">
        <p style="color: red; font-weight: bold;">IDENTITAS PESERTA</p>

        <div class="row-lable">
          <span class="text-lable-left">NIK</span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->nik }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">NPWP</span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->npwp }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Nama</span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->nama }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Jenis Kelamin </span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->jenis_kelamin == 1 ? 'Laki-laki' : 'Perempuan' }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Disabilitas</span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->disabilitas == 0 ? 'Tidak' : 'Ya' }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Tanggal Lahir</span>
          <br/>
          <br/>
          <span class="text-value">{{ Carbon\Carbon::parse($profil->tgl_lahir)->format('d-m-Y') }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Status Pengusaha</span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->status_pengusaha == 'pemilik_penanggungjawab' ? 'Pemilik dan Penanggungjawab' : 'Pemilik' }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Nomor Whatsapp </span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->ponsel }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Email</span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->email }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Jenjang Pendidikan Terakhir</span>
          <br/>
          <br/>
          <span class="text-value"> {{ $profil->pendidikan }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Pekerjaan </span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->pekerjaan }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Alamat </span>
          <br/>
          <br/>
          <span class="text-value">{{ $profil->alamat . ' RT/RW ' . $profil->no_rt . '/' . $profil->no_rw . ' Kelurahan ' . strtolower($profil->kelurahan) . ' Kecamatan ' .strtolower($profil->kecamatan) . ' Kabupaten/Kota ' . strtolower($profil->kabupaten) . ' Provinsi ' . strtolower($profil->provinsi) }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        

      </div>
    </div>
    <div class="header-yellow">
      <img class="img-yellow" src="{{ URL::asset('assets/pkt/Jakprelogo.png')}}" alt="Avatar">
    </div>
    <div class="header-red">
      <h1 class="text-red">PROFIL USAHA</h1>

      <div class="text-right">
        <p style="color: red; font-weight: bold;">IDENTITAS USAHA</p>
        @foreach ($usaha as $item)
        <div class="row-lable">
          <span class="text-lable">Kategori ( Jenis Usaha ) </span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->jenis_usaha }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>
        <div class="row-lable">
          <span class="text-lable">Status Badan Usaha </span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->status_badan_usaha }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Nama Komersil</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->nama_komersil }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>
        <div class="row-lable">
          <span class="text-lable">NIB</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->nib ?? '-' }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Modal Usaha saat Pendirian</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->modal_usaha }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">NPWP Badan Usaha</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->modal_usaha }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Mulai Beroperasi</span>
          <br/>
          <br/>
          <span class="text-value">{{ Carbon\Carbon::parse($item->mulai_beroperasi)->format('d-m-Y') }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Tempat Usaha</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->tempat_usaha }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Ponsel</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->ponsel }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Email</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->email }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable">Website Utama</span>
          <br/>
          <br/>
          <span class="text-value">{{ $item->website_utama }}</span>
          {{-- <img src="" style="width: 200px;"> --}}
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        @endforeach
      </div>
    </div>
  </div>
</body>


{{-- page 2 --}}
{{-- <div style="page-break-before: always"></div> --}}
<body class="triangle">

  <div>
    @foreach ($item->produk as $produk)
    <div class="card-setengah">
      <div class="left-half">
        <div class="row-lable">
          <span class="text-lable-left"></span>
          <br/>
          <br/>
          <span class="text-value" style="color: red; font-weight: bold; font-size:14px;">KATALOG PRODUK</span>
          <br/>
          {{-- <span style="color:red; size:70px;"><hr/></span> --}}
        </div>

        <div class="row-lable">
          <span class="text-lable-left"></span>
          <br/>
          <br/>
          <span class="text-value"></span>
          <br/>

        </div>

        <div class="row-lable">
          <span class="text-lable-left">Nama Produk</span>
          <br/>
          <br/>
          <span class="text-value">{{ $produk->nama_produk }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>



        <div class="row-lable">
          <span class="text-lable-left">Deskripsi</span>
          <br/>
          <br/>
          <span class="text-value">{{ $produk->deskripsi }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Harga Awal</span>
          <br/>
          <br/>
          <span class="text-value">{{ $produk->harga_asli }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>

        <div class="row-lable">
          <span class="text-lable-left">Diskon</span>
          <br/>
          <br/>
          <span class="text-value">{{ $produk->harga_diskon ?? '-' }}</span>
          <br/>
          <span style="color:red; size:70px;"><hr/></span>
        </div>




      </div>
      <div class="right-half">
        <div class="row-lable">
          <span class="text-lable">Foto Produk </span>

        </div>
        <table style="table-layout: fixed; width: 100%;">

          <tr style="border: none">
            @foreach ($produk->foto as $item)
            <td style="border: none">

              <div style="margin-top: 30px">

                <img src="{{ $item->image_url_large }}" width="95px" height="95px">

              </div>

            </td>
            @endforeach
          </tr>

        </table>
      </div>
    </div>
    {{-- <p>{{ $produk->nama_produk }}</p> --}}
    @endforeach
  </div>

  <div style="clear:both!important;"></div>
<div style="page-break-after:always"></div>
<div style="clear:both!important;"> </div>

<div style=" margin-top: 3.7%;" class="sectionTitle">
    <span class="text-value" style="color: #cf8a05; font-weight: bold; font-size:14px; margin-top:3%; margin-left:0.1%;"> PENGHARGAAN USAHA</span>
  </div>
  @if (count($penghargaan) != 0)

  @foreach ($penghargaan as $item)
  <table class="tabel" style="margin-left:-20px;">
    <tr>
      {{-- <th>No</th> --}}
      <th style="border-right-color: white;">Nama Penghargaan</th>
      <th style="border-right-color: white;">Jenis Penghargaan</th>
      <th style="border-right-color: white;">Pemberi Penghargaan</th>
      <th style="border-right-color: white;">Tanggal Penghargaan</th>
      <th style="width: 20px;">Dokumentasi</th>
    </tr>
    <tr>
      {{-- <td>1</td> --}}
      <td>{{ $item->nama_penghargaan }}</td>
      <td>{{ $item->jenis_penghargaan }}</td>
      <td>{{ $item->pemberi_penghargaan }}</td>
      <td>{{ Carbon\Carbon::parse($item->tanggal_penghargaan)->format('d-m-Y') }}</td>
      @if($item->has_upload && $item->has_image)
      <td><img src="{{ $item->image_url }}" width="150px"></td>
      @endif
    </tr>
  </table>
  <br>
  <br>

  @endforeach

  @else
  <table class="tabel" style="margin-left:-20px;">
    <tr>
      {{-- <th>No</th> --}}
      <th style="border-right-color: white;">Nama Penghargaan</th>
      <th style="border-right-color: white;">Jenis Penghargaan</th>
      <th style="border-right-color: white;">Pemberi Penghargaan</th>
      <th style="border-right-color: white;">Tanggal Penghargaan</th>
      <th style="width: 20px;">Dokumentasi</th>
    </tr>
    <tr>
      {{-- <td>1</td> --}}
      <td> - </td>
      <td> - </td>
      <td> - </td>
      <td> - </td>
      <td> - </td>

    </tr>
  </table>
  <br>
  @endif

  <br>
  <br>
  <br>
  <br>
  

  

  <div style="clear:both!important;"></div>
  <div style="page-break-after:always"></div>
  <div style="clear:both!important;"> </div>
  <div style=" margin-top: 3.7%;" class="sectionTitle">
    <span class="text-value" style="color: #cf8a05; font-weight: bold; font-size:14px; margin-top:3%;"> REKOMENDASI PESERTA</span>
  </div>
  @if (count($recomendations) != 0)
 


  <table class="tabel" style="margin-left:-20px;">
    <tr>
      {{-- <th>No</th> --}}
      <th style="border-right-color: white;">Kategori Pelatihan:</th>
      <th style="border-right-color: white;">Nama Pelatihan:</th>
      <th>Tanggal Pengajuan</th>


    </tr>
    @foreach ($recomendations as $recomendation)
      <tr>
      <td>{{ $recomendation->kategori_pelatihan }}</td>
      <td>{{ $recomendation->nama_pelatihan }}</td>
      <td>{{ Carbon\Carbon::parse($recomendation->created_at)->format('d-m-Y') }}</td>
    </tr>
  
    @endforeach
  </table>
  <br>


 
  @else
  <table class="tabel" style="margin-left:-20px;">
    <tr>
      <th style="border-right-color: white;">Kategori Pelatihan:</th>
      <th style="border-right-color: white;">Nama Pelatihan:</th>
      <th>Tanggal Pengajuan</th>
    </tr>
    <tr>
      <td> - </td>
      <td> - </td>
      <td> - </td>


    </tr>
  </table>
  <br>
  @endif
 
  {{-- <div style = "display:block; clear:both; page-break-after:always;"></div> --}}
</body>
{{-- <div class="clear"></div> --}}

</html>s