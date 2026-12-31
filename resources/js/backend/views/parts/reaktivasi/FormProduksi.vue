<template>
  <div v-if="model">

    <h2>PRODUKSI</h2>

    <h6>Produksi Barang/Jasa yang Dihasilkan selain kategori "G" (Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor)</h6>

    <b-form-group
      label=""
      label-for="produksi_not_g"
      :feedback="feedback('produksi_not_g')">
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-for="(NotG, index) in model.produksi.produksi_not_g.data" :key="index" class="mb-3">

          <b-col cols="5" lg="5">
            <b-form-group
              label="Nama Produk"
              label-for="nama_produk"
              :feedback="feedback('nama_produk')"
              class="mb-1"
            >
              <b-form-input
                id="nama_produk"
                name="nama_produk"
                type="text"
                v-model="NotG.nama_produk"
                :state="state('nama_produk')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="2" lg="2">
            <b-form-group
              label="Kuantitas"
              label-for="kuantitas"
              :feedback="feedback('kuantitas')"
              class="mb-1"
            >
              <b-form-input
                id="kuantitas"
                name="kuantitas"
                type="text"
                v-model="NotG.kuantitas"
                :state="state('kuantitas')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="2" lg="2">
            <b-form-group
              label="Satuan"
              label-for="satuan"
              :feedback="feedback('satuan')"
              class="mb-1"
            >
              <b-form-input
                id="satuan"
                name="satuan"
                type="text"
                v-model="NotG.satuan"
                :state="state('satuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="2" lg="2">
            <b-form-group
              label="Nilai Total"
              label-for="nilai_total"
              :feedback="feedback('nilai_total')"
              class="mb-1"
            >
              <b-form-input
                id="nilai_total"
                name="nilai_total"
                type="text"
                v-model="NotG.nilai_total"
                :state="state('nilai_total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>



          <b-col v-if="lebihDariSatuNotG" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeNotG(NotG)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge pill variant="success" size="md" @click="addNotG" class="btn-add-market mt-2">
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6">
        </div>
      </div>
    </b-form-group>

    <hr>
    <h6>Penjualan dan Pembelian dari kegiatan utama kategori "G" (Perdagangan Besar dan Eceran; Reparasi dan Perawatan Mobil dan Sepeda Motor)</h6>

    <b-form-group
      label-for="1. Nilai Penjualan"
      :label-cols="4"
      :feedback="feedback('nilai_penjualan')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        1. Nilai Penjualan
      </template>
      <b-form-input
        id="nilai_penjualan"
        name="nilai_penjualan"
        required
        placeholder
        v-model="model.produksi.penjualan_pembelian.nilai_penjualan"
        :class="{'is-invalid': errors.has('nilai_penjualan')}"
        v-validate="'required'"
        data-vv-name="nilai_penjualan"
        data-vv-as="1. Nilai Penjualan"
      ></b-form-input>
      <invalid-feedback :error="errors.first('nilai_penjualan')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Nilai pembelian barang yang terjual"
      :label-cols="4"
      :feedback="feedback('nilai_pembelian')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        2. Nilai pembelian barang yang terjual
      </template>
      <b-form-input
        id="nilai_pembelian"
        name="nilai_pembelian"
        required
        placeholder
        v-model="model.produksi.penjualan_pembelian.nilai_pembelian"
        :class="{'is-invalid': errors.has('nilai_pembelian')}"
        v-validate="'required'"
        data-vv-name="nilai_pembelian"
        data-vv-as="2. Nilai pembelian barang yang terjual"
      ></b-form-input>
      <invalid-feedback :error="errors.first('nilai_pembelian')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="3. Komisi penjualan barang konsinyasi neto"
      :label-cols="4"
      :feedback="feedback('komisi')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        3. Komisi penjualan barang konsinyasi neto
      </template>
      <b-form-input
        id="komisi"
        name="komisi"
        required
        placeholder
        v-model="model.produksi.penjualan_pembelian.komisi"
        :class="{'is-invalid': errors.has('komisi')}"
        v-validate="'required'"
        data-vv-name="komisi"
        data-vv-as="3. Komisi penjualan barang konsinyasi neto"
      ></b-form-input>
      <invalid-feedback :error="errors.first('komisi')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="4. Pendapatan jasa reparasi dan perawatan kendaraan bermotor"
      :label-cols="4"
      :feedback="feedback('pendapatan_jasa')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        4. Pendapatan jasa reparasi dan perawatan kendaraan bermotor
      </template>
      <b-form-input
        id="pendapatan_jasa"
        name="pendapatan_jasa"
        required
        placeholder
        v-model="model.produksi.penjualan_pembelian.pendapatan_jasa"
        :class="{'is-invalid': errors.has('pendapatan_jasa')}"
        v-validate="'required'"
        data-vv-name="pendapatan_jasa"
        data-vv-as="4.Pendapatan jasa reparasi dan perawatan kendaraan bermotor"
      ></b-form-input>
      <invalid-feedback :error="errors.first('pendapatan_jasa')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="5. Laba Kotor"
      :label-cols="4"
      :feedback="feedback('laba_kotor')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        5. Laba Kotor (1+2+3+4)
      </template>
      <b-form-input
        id="laba_kotor"
        name="laba_kotor"
        required
        placeholder
        v-model="model.produksi.penjualan_pembelian.laba_kotor"
        :class="{'is-invalid': errors.has('laba_kotor')}"
        v-validate="'required'"
        data-vv-name="laba_kotor"
        data-vv-as="5. Laba Kotor"
      ></b-form-input>
      <invalid-feedback :error="errors.first('laba_kotor')"></invalid-feedback>
    </b-form-group>


    <hr>
    <h6>Pendapatan tambahan bulan yang lalu</h6>

    <b-form-group
      label-for="a. Pendapatan operasional"
      :label-cols="4"
      :feedback="feedback('operasional')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        a. Pendapatan operasional
      </template>
      <b-form-input
        id="operasional"
        name="operasional"
        required
        placeholder
        v-model="model.produksi.pendapatan.operasional"
        :class="{'is-invalid': errors.has('operasional')}"
        v-validate="'required'"
        data-vv-name="operasional"
        data-vv-as="a. Pendapatan operasional"
      ></b-form-input>
      <invalid-feedback :error="errors.first('operasional')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="b. Pendapatan non operasional"
      :label-cols="4"
      :feedback="feedback('nonoperasional')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        b. Pendapatan non operasional
      </template>
      <b-form-input
        id="nonoperasional"
        name="nonoperasional"
        required
        placeholder
        v-model="model.produksi.pendapatan.nonoperasional"
        :class="{'is-invalid': errors.has('nonoperasional')}"
        v-validate="'required'"
        data-vv-name="nonoperasional"
        data-vv-as="b. Pendapatan non operasional"
      ></b-form-input>
      <invalid-feedback :error="errors.first('nonoperasional')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="c. Pendapatan Lainnya"
      :label-cols="4"
    >
      <template slot="label">
        c. Pendapatan Lainnya
      </template>
    </b-form-group>

    <b-form-group
      label-for="1. Subsidi Usaha"
      :label-cols="4"
      :feedback="feedback('subsidi_usaha')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        1. Subsidi Usaha
      </template>
      <b-form-input
        id="subsidi_usaha"
        name="subsidi_usaha"
        required
        placeholder
        v-model="model.produksi.pendapatan.subsidi_usaha"
        :class="{'is-invalid': errors.has('subsidi_usaha')}"
        v-validate="'required'"
        data-vv-name="subsidi_usaha"
        data-vv-as="1. Subsidi Usaha"
      ></b-form-input>
      <invalid-feedback :error="errors.first('subsidi_usaha')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Subsidi Fiskal (Pajak dan Bea)"
      :label-cols="4"
      :feedback="feedback('subsidi_fiskal')"
      description="dalam Rupiah (Rp.)"
    >
      <template slot="label">
        2. Subsidi Fiskal (Pajak dan Bea)
      </template>
      <b-form-input
        id="subsidi_fiskal"
        name="subsidi_fiskal"
        required
        placeholder
        v-model="model.produksi.pendapatan.subsidi_fiskal"
        :class="{'is-invalid': errors.has('subsidi_fiskal')}"
        v-validate="'required'"
        data-vv-name="subsidi_fiskal"
        data-vv-as="2. Subsidi Fiskal (Pajak dan Bea)"
      ></b-form-input>
      <invalid-feedback :error="errors.first('subsidi_fiskal')"></invalid-feedback>
    </b-form-group>

    <hr>
    <h6>Pemasaran Produk Barang/Jasa yang Dihasilkan</h6>

    <b-form-group
      label-for="1. Rumah Tangga/ Konsumen Akhir"
      :label-cols="4"
      :feedback="feedback('rumah_tangga')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        1. Rumah Tangga/ Konsumen Akhir
      </template>
      <b-form-input
        id="rumah_tangga"
        name="rumah_tangga"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk.rumah_tangga"
        :class="{'is-invalid': errors.has('rumah_tangga')}"
        v-validate="'required'"
        data-vv-name="rumah_tangga"
        data-vv-as="1. Rumah Tangga/ Konsumen Akhir"
      ></b-form-input>
      <invalid-feedback :error="errors.first('rumah_tangga')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Usaha Mikro"
      :label-cols="4"
      :feedback="feedback('usaha_mikro')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        2. Usaha Mikro
      </template>
      <b-form-input
        id="usaha_mikro"
        name="usaha_mikro"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk.usaha_mikro"
        :class="{'is-invalid': errors.has('usaha_mikro')}"
        v-validate="'required'"
        data-vv-name="usaha_mikro"
        data-vv-as="2. Usaha Mikro"
      ></b-form-input>
      <invalid-feedback :error="errors.first('usaha_mikro')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="3. Usaha Kecil"
      :label-cols="4"
      :feedback="feedback('usaha_kecil')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        3. Usaha Kecil
      </template>
      <b-form-input
        id="usaha_kecil"
        name="usaha_kecil"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk.usaha_kecil"
        :class="{'is-invalid': errors.has('usaha_kecil')}"
        v-validate="'required'"
        data-vv-name="usaha_kecil"
        data-vv-as="3. Usaha Kecil"
      ></b-form-input>
      <invalid-feedback :error="errors.first('usaha_kecil')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="4. Usaha Menengah"
      :label-cols="4"
      :feedback="feedback('usaha_menengah')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        4. Usaha Menengah
      </template>
      <b-form-input
        id="usaha_menengah"
        name="usaha_menengah"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk.usaha_menengah"
        :class="{'is-invalid': errors.has('usaha_menengah')}"
        v-validate="'required'"
        data-vv-name="usaha_menengah"
        data-vv-as="4. Usaha Menengah"
      ></b-form-input>
      <invalid-feedback :error="errors.first('usaha_menengah')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="5. Usaha Besar"
      :label-cols="4"
      :feedback="feedback('usaha_besar')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        5. Usaha Besar
      </template>
      <b-form-input
        id="usaha_besar"
        name="usaha_besar"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk.usaha_besar"
        :class="{'is-invalid': errors.has('usaha_besar')}"
        v-validate="'required'"
        data-vv-name="usaha_besar"
        data-vv-as="5. Usaha Besar"
      ></b-form-input>
      <invalid-feedback :error="errors.first('usaha_besar')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="6. Pemerintah"
      :label-cols="4"
      :feedback="feedback('pemerintah')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        6. Pemerintah
      </template>
      <b-form-input
        id="pemerintah"
        name="pemerintah"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk.pemerintah"
        :class="{'is-invalid': errors.has('pemerintah')}"
        v-validate="'required'"
        data-vv-name="pemerintah"
        data-vv-as="6. Pemerintah"
      ></b-form-input>
      <invalid-feedback :error="errors.first('pemerintah')"></invalid-feedback>
    </b-form-group>



    <hr>
    <h4>Pemasaran Produk Berdasarkan Wilayah</h4>

    <h5>a. Dalam Negeri</h5>
    <b-form-group
      label-for="1. Dalam satu desa/kelurahan/setara"
      :label-cols="4"
      :feedback="feedback('dalam_kelurahan')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        1. Dalam satu desa/kelurahan/setara
      </template>
      <b-form-input
        id="dalam_kelurahan"
        name="dalam_kelurahan"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk_wilayah.dalam_kelurahan"
        :class="{'is-invalid': errors.has('dalam_kelurahan')}"
        v-validate="'required'"
        data-vv-name="dalam_kelurahan"
        data-vv-as="1. Dalam satu desa/kelurahan/setara"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_kelurahan')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Dalam satu Kecamatan"
      :label-cols="4"
      :feedback="feedback('dalam_kecamatan')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        2. Dalam satu Kecamatan
      </template>
      <b-form-input
        id="dalam_kecamatan"
        name="dalam_kecamatan"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk_wilayah.dalam_kecamatan"
        :class="{'is-invalid': errors.has('dalam_kecamatan')}"
        v-validate="'required'"
        data-vv-name="dalam_kecamatan"
        data-vv-as="2. Dalam satu Kecamatan"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_kecamatan')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="3. Dalam satu kabupaten/kota"
      :label-cols="4"
      :feedback="feedback('dalam_kota')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        3. Dalam satu kabupaten/kota
      </template>
      <b-form-input
        id="dalam_kota"
        name="dalam_kota"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk_wilayah.dalam_kota"
        :class="{'is-invalid': errors.has('dalam_kota')}"
        v-validate="'required'"
        data-vv-name="dalam_kota"
        data-vv-as="3. Dalam satu kabupaten/kota"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_kota')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="4. Kabupaten/kota lain dalam satu provinsi"
      :label-cols="4"
      :feedback="feedback('dalam_provinsi')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        4. Kabupaten/kota lain dalam satu provinsi
      </template>
      <b-form-input
        id="dalam_provinsi"
        name="dalam_provinsi"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk_wilayah.dalam_provinsi"
        :class="{'is-invalid': errors.has('dalam_provinsi')}"
        v-validate="'required'"
        data-vv-name="dalam_provinsi"
        data-vv-as="4. Kabupaten/kota lain dalam satu provinsi"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_provinsi')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="5. Provinsi lain"
      :label-cols="4"
      :feedback="feedback('dalam_provinsi_lain')"
      description="Jumlah dalam %"
    >
      <template slot="label">
        5. Provinsi lain
      </template>
      <b-form-input
        id="dalam_provinsi_lain"
        name="dalam_provinsi_lain"
        required
        placeholder
        v-model="model.produksi.pemasaran_produk_wilayah.dalam_provinsi_lain"
        :class="{'is-invalid': errors.has('dalam_provinsi_lain')}"
        v-validate="'required'"
        data-vv-name="dalam_provinsi_lain"
        data-vv-as="5. Provinsi lain"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_provinsi_lain')"></invalid-feedback>
    </b-form-group>

    <h5>b. Luar Negeri</h5>

    <b-form-group
      label=""
      label-for="luar_negeri"
      :feedback="feedback('luar_negeri')">
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-for="(ln, index) in model.produksi.pemasaran_produk_wilayah.luar_negeri" :key="index" class="mb-3">
          <b-col cols="3" lg="3">
            <b-form-group
              label="Kode Negara"
              label-for="kode_negara"
              :feedback="feedback('kode_negara')"
              class="mb-1"
            >
              <b-form-input
                id="kode_negara"
                name="kode_negara"
                type="text"
                v-model="ln.kode_negara"
                :state="state('kode_negara')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="5" lg="5">
            <b-form-group
              label="Nama Negara"
              label-for="nama_negara"
              :feedback="feedback('nama_negara')"
              class="mb-1"
            >
              <b-form-input
                id="nama_negara"
                name="nama_negara"
                type="text"
                v-model="ln.nama_negara"
                :state="state('nama_negara')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="3" lg="3">
            <b-form-group
              label="Jumlah dalam %"
              label-for="jumlah_persen"
              :feedback="feedback('jumlah_persen')"
              class="mb-1"
            >
              <b-form-input
                id="jumlah_persen"
                name="jumlah_persen"
                type="text"
                v-model="ln.jumlah_persen"
                :state="state('jumlah_persen')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>



          <b-col v-if="lebihDariSatuLN" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeLN(ln)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge pill variant="success" size="md" @click="addLN" class="btn-add-market mt-2">
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6">
        </div>
      </div>
    </b-form-group>




    <hr>
    <h4>Nilai Penjualan/Omzet</h4>


    <b-form-group
      label-for="a. Dalam negeri"
      :label-cols="4"
      :feedback="feedback('dalam_negeri')"
      description="Jumlah dalam Rp."
    >
      <template slot="label">
        a. Dalam negeri
      </template>
      <b-form-input
        id="dalam_negeri"
        name="dalam_negeri"
        required
        placeholder
        v-model="model.produksi.penjualan.dalam_negeri"
        :class="{'is-invalid': errors.has('dalam_negeri')}"
        v-validate="'required'"
        data-vv-name="dalam_negeri"
        data-vv-as="a. Dalam negeri"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_negeri')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="b. Luar negeri"
      :label-cols="4"
      :feedback="feedback('luar_negeri')"
      description="Jumlah dalam Rp."
    >
      <template slot="label">
        b. Luar negeri
      </template>
      <b-form-input
        id="luar_negeri"
        name="luar_negeri"
        required
        placeholder
        v-model="model.produksi.penjualan.luar_negeri"
        :class="{'is-invalid': errors.has('luar_negeri')}"
        v-validate="'required'"
        data-vv-name="luar_negeri"
        data-vv-as="b. Luar negeri"
      ></b-form-input>
      <invalid-feedback :error="errors.first('luar_negeri')"></invalid-feedback>
    </b-form-group>


    <hr>
    <h4>Metode Pemasaran yang digunakan</h4>

    <b-form-group
      label-for="digital"
      :label-cols="5">
      <template slot="label">
        a. Digital (E-Commerce)
      </template>
      <b-form-checkbox
        id="digital"
        v-model="model.produksi.metode_pemasaran.digital"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted">
      </b-form-checkbox>
    </b-form-group>

    <b-form-group
      label-for="nondigital"
      :label-cols="5">
      <template slot="label">
        b. Non Digital (Pasar)
      </template>
      <b-form-checkbox
        id="nondigital"
        v-model="model.produksi.metode_pemasaran.nondigital"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted">
      </b-form-checkbox>
    </b-form-group>

    <b-form-group
      label-for="perantara"
      :label-cols="5">
      <template slot="label">
        c. Perantara
      </template>
      <b-form-checkbox
        id="perantara"
        v-model="model.produksi.metode_pemasaran.perantara"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted">
      </b-form-checkbox>
    </b-form-group>

    <b-form-group
      label-for="vendor_pemerintah_pusat"
      :label-cols="5">
      <template slot="label">
        d. Vendor Pemerintah Pusat
      </template>
      <b-form-checkbox
        id="vendor_pemerintah_pusat"
        v-model="model.produksi.metode_pemasaran.vendor_pemerintah_pusat"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted">
      </b-form-checkbox>
    </b-form-group>

    <b-form-group
      label-for="vendor_pemerintah_kota"
      :label-cols="5">
      <template slot="label">
        f.Vendor Pemerintah Kabupaten/Kota
      </template>
      <b-form-checkbox
        id="vendor_pemerintah_kota"
        v-model="model.produksi.metode_pemasaran.vendor_pemerintah_kota"
        size="lg"
        value="accepted"
        unchecked-value="not_accepted">
      </b-form-checkbox>
    </b-form-group>

    <b-form-group
      label="Lainnya"
      label-for="lain"
      cols="6"
      :feedback="feedback('lain')">
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-for="(lain, index) in model.produksi.metode_pemasaran.lain" :key="index" class="mb-3">
          <b-col cols="11" lg="11">
            <b-form-group
              label="Tuliskan Lainnya"
              label-for="lain"
              :feedback="feedback('lain')"
              class="mb-1"
            >
              <b-form-input
                id="lain"
                name="lain"
                type="text"
                v-model="lain.data"
                :state="state('lain')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col v-if="lebihDariSatuLain" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeLain(lain)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge pill variant="success" size="md" @click="addLain" class="btn-add-market mt-2">
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6">
        </div>
      </div>
    </b-form-group>


  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormProduksi',
  mixins: [form],
  inject: ["getParentValidator"],
  props: {
    peserta: {
      type: String,
      default: null
    },
    id: {
      type: String,
      default: null
    },
    colLabel: {
      type: [Number, String],
      default: 3
    },
    model: {
      type: Object,
      default: () => {}
    },
  },
  data() {
    return {
      loading: false,
      loadingAlamat: false,
      loadingReference: false,
      pesertaKelompokSasaran: {},
      modelName: 'id',

    }
  },
  computed: {
    lebihDariSatuNotG() {
      if(this.model.produksi.produksi_not_g.data.length > 1) return true
      return false
    },
    lebihDariSatuLN() {
      if(this.model.produksi.pemasaran_produk_wilayah.luar_negeri.length > 1) return true
      return false
    },
    lebihDariSatuLain() {
      if(this.model.produksi.metode_pemasaran.lain.length > 1) return true
      return false
    },
  },
  watch: {

  },
  async created() {

  },
  methods: {
    removeNotG(item) {
      let index = this.model.produksi.produksi_not_g.data.indexOf(item)
      this.model.produksi.produksi_not_g.data.splice(index, 1);
    },
    addNotG() {
      this.model.produksi.produksi_not_g.data.push({ nama_produk:null, kuantitas:null, satuan:null, nilai_total:null, });
    },

    removeLN(item) {
      let index = this.model.produksi.pemasaran_produk_wilayah.luar_negeri.indexOf(item)
      this.model.produksi.pemasaran_produk_wilayah.luar_negeri.splice(index, 1);
    },
    addLN() {
      this.model.produksi.pemasaran_produk_wilayah.luar_negeri.push({
          kode_negara:null, nama_negara:null, jumlah_persen:null
      });
    },
    // model.produksi.metode_pemasaran.lain
    removeLain(item) {
      let index = this.model.produksi.metode_pemasaran.lain.indexOf(item)
      this.model.produksi.metode_pemasaran.lain.splice(index, 1);
    },
    addLain() {
      this.model.produksi.metode_pemasaran.lain.push({
          data:null
      });
    },

    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if(!isValid) return false

      this.loading = true
      this.$emit('loading', true)

    },

  }
}
</script>

<style>

</style>
