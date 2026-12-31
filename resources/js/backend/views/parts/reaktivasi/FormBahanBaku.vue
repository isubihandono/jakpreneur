<template>
  <div v-if="model">
    <h2>BAHAN BAKU/PENOLONG</h2>

    <h4>Sumber Pembelian Bahan Baku/Penolong</h4>

    <b-form-group
      label="Bahan Baku Utama"
      label-for="bahan_baku_utama"
      :label-cols="colLabel"
      :feedback="feedback('bahan_baku_utama')"
    >
      <!-- <ve-loading :active="loadingKatalog" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading> -->
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row
          v-for="(bbu, index) in model.bahan_baku.sumber_pembelian
            .bahan_baku_utama"
          :key="index"
          class="mb-3"
        >
          <b-col cols="4" lg="4">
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
                v-model="bbu.kuantitas"
                :state="state('kuantitas')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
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
                v-model="bbu.satuan"
                :state="state('satuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
            <b-form-group
              label="Nilai (Rp.)"
              label-for="nilai"
              :feedback="feedback('nilai')"
              class="mb-1"
            >
              <b-form-input
                id="nilai"
                name="nilai"
                type="text"
                v-model="bbu.nilai"
                :state="state('nilai')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="Nama Pemasok"
              label-for="nama_pemasok"
              :feedback="feedback('nama_pemasok')"
              class="mb-1"
            >
              <b-form-input
                id="nama_pemasok"
                name="nama_pemasok"
                type="text"
                v-model="bbu.nama_pemasok"
                :state="state('nama_pemasok')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="No. Telp Pemasok"
              label-for="no_telp_pemasok"
              :feedback="feedback('no_telp_pemasok')"
              class="mb-1"
            >
              <b-form-input
                id="no_telp_pemasok"
                name="no_telp_pemasok"
                type="text"
                v-model="bbu.no_telp_pemasok"
                :state="state('no_telp_pemasok')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col v-if="lebihDariSatuBBU" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeBBU(bbu)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          pill
          variant="success"
          size="md"
          @click="addBBU"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6"></div>
      </div>
    </b-form-group>

    <b-form-group
      label="Bahan Baku Lainnya"
      label-for="bahan_baku_lainnya"
      :label-cols="colLabel"
      :feedback="feedback('bahan_baku_lainnya')"
    >
      <!-- <ve-loading :active="loadingKatalog" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading> -->
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row
          v-for="(bbl, index) in model.bahan_baku.sumber_pembelian
            .bahan_baku_lainnya"
          :key="index"
          class="mb-3"
        >
          <b-col cols="4" lg="4">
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
                v-model="bbl.kuantitas"
                :state="state('kuantitas')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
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
                v-model="bbl.satuan"
                :state="state('satuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
            <b-form-group
              label="Nilai (Rp.)"
              label-for="nilai"
              :feedback="feedback('nilai')"
              class="mb-1"
            >
              <b-form-input
                id="nilai"
                name="nilai"
                type="text"
                v-model="bbl.nilai"
                :state="state('nilai')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="Nama Pemasok"
              label-for="nama_pemasok"
              :feedback="feedback('nama_pemasok')"
              class="mb-1"
            >
              <b-form-input
                id="nama_pemasok"
                name="nama_pemasok"
                type="text"
                v-model="bbl.nama_pemasok"
                :state="state('nama_pemasok')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="No. Telp Pemasok"
              label-for="no_telp_pemasok"
              :feedback="feedback('no_telp_pemasok')"
              class="mb-1"
            >
              <b-form-input
                id="no_telp_pemasok"
                name="no_telp_pemasok"
                type="text"
                v-model="bbl.no_telp_pemasok"
                :state="state('no_telp_pemasok')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col v-if="lebihDariSatuBBL" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeBBL(bbu)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          pill
          variant="success"
          size="md"
          @click="addBBL"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6"></div>
      </div>
    </b-form-group>

    <b-form-group
      label="Bahan Penolong"
      label-for="bahan_penolong"
      :label-cols="colLabel"
      :feedback="feedback('bahan_penolong')"
    >
      <!-- <ve-loading :active="loadingKatalog" :is-full-screen="false" spinner="spinner" color="#f46a46" size="35"></ve-loading> -->
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row
          v-for="(bp, index) in model.bahan_baku.sumber_pembelian
            .bahan_penolong"
          :key="index"
          class="mb-3"
        >
          <b-col cols="4" lg="4">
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
                v-model="bp.kuantitas"
                :state="state('kuantitas')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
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
                v-model="bp.satuan"
                :state="state('satuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="4" lg="4">
            <b-form-group
              label="Nilai (Rp.)"
              label-for="nilai"
              :feedback="feedback('nilai')"
              class="mb-1"
            >
              <b-form-input
                id="nilai"
                name="nilai"
                type="text"
                v-model="bp.nilai"
                :state="state('nilai')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="Nama Pemasok"
              label-for="nama_pemasok"
              :feedback="feedback('nama_pemasok')"
              class="mb-1"
            >
              <b-form-input
                id="nama_pemasok"
                name="nama_pemasok"
                type="text"
                v-model="bp.nama_pemasok"
                :state="state('nama_pemasok')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="6" lg="6">
            <b-form-group
              label="No. Telp Pemasok"
              label-for="no_telp_pemasok"
              :feedback="feedback('no_telp_pemasok')"
              class="mb-1"
            >
              <b-form-input
                id="no_telp_pemasok"
                name="no_telp_pemasok"
                type="text"
                v-model="bp.no_telp_pemasok"
                :state="state('no_telp_pemasok')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col v-if="lebihDariSatuBP" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeBP(bp)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          pill
          variant="success"
          size="md"
          @click="addBP"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6"></div>
      </div>
    </b-form-group>

    <hr />

    <h4>Sumber Bahan Baku Utama Berdasarkan Skala Usaha</h4>

    <b-row>
      <b-col cols="9" lg="9">
        <b-form-group
          label-for="Usaha Mikro"
          :label-cols="4"
          :feedback="feedback('jumlah_persen')"
          description="Jumlah dalam %"
        >
          <template slot="label"> Usaha Mikro </template>
          <b-form-input
            id="jumlah_persen"
            name="jumlah_persen"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_mikro
                .jumlah_persen
            "
            :class="{ 'is-invalid': errors.has('jumlah_persen') }"
            v-validate="'required'"
            data-vv-name="jumlah_persen"
            data-vv-as="Usaha Mikro"
          ></b-form-input>
          <invalid-feedback
            :error="errors.first('jumlah_persen')"
          ></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="3" lg="3">
        <b-form-group description="Jumlah">
          <b-form-input
            id="jumlah"
            name="jumlah"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_mikro.jumlah
            "
            :class="{ 'is-invalid': errors.has('jumlah') }"
            v-validate="'required'"
            data-vv-name="jumlah"
            data-vv-as="Usaha Mikro"
          ></b-form-input>
          <invalid-feedback :error="errors.first('jumlah')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <b-row>
      <b-col cols="9" lg="9">
        <b-form-group
          label-for="Usaha Kecil"
          :label-cols="4"
          :feedback="feedback('jumlah_persen')"
          description="Jumlah dalam %"
        >
          <template slot="label"> Usaha Kecil </template>
          <b-form-input
            id="jumlah_persen"
            name="jumlah_persen"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_kecil
                .jumlah_persen
            "
            :class="{ 'is-invalid': errors.has('jumlah_persen') }"
            v-validate="'required'"
            data-vv-name="jumlah_persen"
            data-vv-as="Usaha Kecil"
          ></b-form-input>
          <invalid-feedback
            :error="errors.first('jumlah_persen')"
          ></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="3" lg="3">
        <b-form-group description="Jumlah">
          <b-form-input
            id="jumlah"
            name="jumlah"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_kecil.jumlah
            "
            :class="{ 'is-invalid': errors.has('jumlah') }"
            v-validate="'required'"
            data-vv-name="jumlah"
            data-vv-as="Usaha Kecil"
          ></b-form-input>
          <invalid-feedback :error="errors.first('jumlah')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <b-row>
      <b-col cols="9" lg="9">
        <b-form-group
          label-for="Usaha Menengah"
          :label-cols="4"
          :feedback="feedback('jumlah_persen')"
          description="Jumlah dalam %"
        >
          <template slot="label"> Usaha Menengah </template>
          <b-form-input
            id="jumlah_persen"
            name="jumlah_persen"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_menengah
                .jumlah_persen
            "
            :class="{ 'is-invalid': errors.has('jumlah_persen') }"
            v-validate="'required'"
            data-vv-name="jumlah_persen"
            data-vv-as="Usaha Menengah"
          ></b-form-input>
          <invalid-feedback
            :error="errors.first('jumlah_persen')"
          ></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="3" lg="3">
        <b-form-group description="Jumlah">
          <b-form-input
            id="jumlah"
            name="jumlah"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_menengah
                .jumlah
            "
            :class="{ 'is-invalid': errors.has('jumlah') }"
            v-validate="'required'"
            data-vv-name="jumlah"
            data-vv-as="Usaha Menengah"
          ></b-form-input>
          <invalid-feedback :error="errors.first('jumlah')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <b-row>
      <b-col cols="9" lg="9">
        <b-form-group
          label-for="Usaha Besar"
          :label-cols="4"
          :feedback="feedback('jumlah_persen')"
          description="Jumlah dalam %"
        >
          <template slot="label"> Usaha Besar </template>
          <b-form-input
            id="jumlah_persen"
            name="jumlah_persen"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_besar
                .jumlah_persen
            "
            :class="{ 'is-invalid': errors.has('jumlah_persen') }"
            v-validate="'required'"
            data-vv-name="jumlah_persen"
            data-vv-as="Usaha Besar"
          ></b-form-input>
          <invalid-feedback
            :error="errors.first('jumlah_persen')"
          ></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="3" lg="3">
        <b-form-group description="Jumlah">
          <b-form-input
            id="jumlah"
            name="jumlah"
            required
            placeholder
            v-model="
              model.bahan_baku.sumber_bahan_baku_skala_usaha.usaha_besar.jumlah
            "
            :class="{ 'is-invalid': errors.has('jumlah') }"
            v-validate="'required'"
            data-vv-name="jumlah"
            data-vv-as="Usaha Besar"
          ></b-form-input>
          <invalid-feedback :error="errors.first('jumlah')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <hr />
    <h4>Sumber Bahan Baku Utama Berdasarkan Wilayah</h4>

    <h5>a. Dalam Negeri</h5>
    <b-form-group
      label-for="1. Dalam satu desa/kelurahan/setara"
      :label-cols="4"
      :feedback="feedback('dalam_kelurahan')"
      description="Jumlah dalam %"
    >
      <template slot="label"> 1. Dalam satu desa/kelurahan/setara </template>
      <b-form-input
        id="dalam_kelurahan"
        name="dalam_kelurahan"
        required
        placeholder
        v-model="model.bahan_baku.sumber_bahan_baku_wilayah.dalam_kelurahan"
        :class="{ 'is-invalid': errors.has('dalam_kelurahan') }"
        v-validate="'required'"
        data-vv-name="dalam_kelurahan"
        data-vv-as="1. Dalam satu desa/kelurahan/setara"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('dalam_kelurahan')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="2. Dalam satu Kecamatan"
      :label-cols="4"
      :feedback="feedback('dalam_kecamatan')"
      description="Jumlah dalam %"
    >
      <template slot="label"> 2. Dalam satu Kecamatan </template>
      <b-form-input
        id="dalam_kecamatan"
        name="dalam_kecamatan"
        required
        placeholder
        v-model="model.bahan_baku.sumber_bahan_baku_wilayah.dalam_kecamatan"
        :class="{ 'is-invalid': errors.has('dalam_kecamatan') }"
        v-validate="'required'"
        data-vv-name="dalam_kecamatan"
        data-vv-as="2. Dalam satu Kecamatan"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('dalam_kecamatan')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="3. Dalam satu kabupaten/kota"
      :label-cols="4"
      :feedback="feedback('dalam_kota')"
      description="Jumlah dalam %"
    >
      <template slot="label"> 3. Dalam satu kabupaten/kota </template>
      <b-form-input
        id="dalam_kota"
        name="dalam_kota"
        required
        placeholder
        v-model="model.bahan_baku.sumber_bahan_baku_wilayah.dalam_kota"
        :class="{ 'is-invalid': errors.has('dalam_kota') }"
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
        v-model="model.bahan_baku.sumber_bahan_baku_wilayah.dalam_provinsi"
        :class="{ 'is-invalid': errors.has('dalam_provinsi') }"
        v-validate="'required'"
        data-vv-name="dalam_provinsi"
        data-vv-as="4. Kabupaten/kota lain dalam satu provinsi"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('dalam_provinsi')"
      ></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="5. Provinsi lain"
      :label-cols="4"
      :feedback="feedback('dalam_provinsi_lain')"
      description="Jumlah dalam %"
    >
      <template slot="label"> 5. Provinsi lain </template>
      <b-form-input
        id="dalam_provinsi_lain"
        name="dalam_provinsi_lain"
        required
        placeholder
        v-model="model.bahan_baku.sumber_bahan_baku_wilayah.dalam_provinsi_lain"
        :class="{ 'is-invalid': errors.has('dalam_provinsi_lain') }"
        v-validate="'required'"
        data-vv-name="dalam_provinsi_lain"
        data-vv-as="5. Provinsi lain"
      ></b-form-input>
      <invalid-feedback
        :error="errors.first('dalam_provinsi_lain')"
      ></invalid-feedback>
    </b-form-group>

    <h5>b. Luar Negeri</h5>

    <b-form-group
      label=""
      label-for="luar_negeri"
      :feedback="feedback('luar_negeri')"
    >
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row
          v-for="(ln, index) in model.bahan_baku.sumber_bahan_baku_wilayah
            .luar_negeri"
          :key="index"
          class="mb-3"
        >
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
              @click="removeLN(ln)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge
          pill
          variant="success"
          size="md"
          @click="addLN"
          class="btn-add-market mt-2"
        >
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6"></div>
      </div>
    </b-form-group>
  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormBahanBaku',
  mixins: [form],
  inject: ['getParentValidator'],
  props: {
    peserta: {
      type: String,
      default: null,
    },
    id: {
      type: String,
      default: null,
    },
    colLabel: {
      type: [Number, String],
      default: 3,
    },
    model: {
      type: Object,
      default: () => {},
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
    lebihDariSatuBBU() {
      if (this.model.bahan_baku.sumber_pembelian.bahan_baku_utama.length > 1)
        return true
      return false
    },

    lebihDariSatuBBL() {
      if (this.model.bahan_baku.sumber_pembelian.bahan_baku_lainnya.length > 1)
        return true
      return false
    },

    lebihDariSatuBP() {
      if (this.model.bahan_baku.sumber_pembelian.bahan_penolong.length > 1)
        return true
      return false
    },

    lebihDariSatuLN() {
      if (
        this.model.bahan_baku.sumber_bahan_baku_wilayah.luar_negeri.length > 1
      )
        return true
      return false
    },
  },
  watch: {},
  async created() {
    // if(!this.isNew) {
    //   if(this.model.identitas_pengusaha.websites.length == 0) {
    //     this.model.identitas_pengusaha.websites = [{ id: null, jenis: null, nama: null, url: null}]
    //   }
    // }
  },
  methods: {
    removeBBU(item) {
      let index =
        this.model.bahan_baku.sumber_pembelian.bahan_baku_utama.indexOf(item)
      this.model.bahan_baku.sumber_pembelian.bahan_baku_utama.splice(index, 1)
    },
    addBBU() {
      this.model.bahan_baku.sumber_pembelian.bahan_baku_utama.push({
        kuantitas: null,
        satuan: null,
        nilai: null,
        nama_pemasok: null,
        no_telp_pemasok: null,
      })
    },

    removeBBL(item) {
      let index =
        this.model.bahan_baku.sumber_pembelian.bahan_baku_lainnya.indexOf(item)
      this.model.bahan_baku.sumber_pembelian.bahan_baku_lainnya.splice(index, 1)
    },
    addBBL() {
      this.model.bahan_baku.sumber_pembelian.bahan_baku_lainnya.push({
        kuantitas: null,
        satuan: null,
        nilai: null,
        nama_pemasok: null,
        no_telp_pemasok: null,
      })
    },

    removeBP(item) {
      let index =
        this.model.bahan_baku.sumber_pembelian.bahan_penolong.indexOf(item)
      this.model.bahan_baku.sumber_pembelian.bahan_penolong.splice(index, 1)
    },
    addBP() {
      this.model.bahan_baku.sumber_pembelian.bahan_penolong.push({
        kuantitas: null,
        satuan: null,
        nilai: null,
        nama_pemasok: null,
        no_telp_pemasok: null,
      })
    },

    removeLN(item) {
      let index =
        this.model.bahan_baku.sumber_bahan_baku_wilayah.luar_negeri.indexOf(
          item
        )
      this.model.bahan_baku.sumber_bahan_baku_wilayah.luar_negeri.splice(
        index,
        1
      )
    },
    addLN() {
      this.model.bahan_baku.sumber_bahan_baku_wilayah.luar_negeri.push({
        kode_negara: null,
        nama_negara: null,
        jumlah_persen: null,
      })
    },
    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if (!isValid) return false

      this.loading = true
      this.$emit('loading', true)
    },
  },
}
</script>

<style>
</style>
