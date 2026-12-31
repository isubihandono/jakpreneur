<template>
  <div v-if="model">

    <h2>LAPORAN KEUANGAN USAHA</h2>

    <b-form-group
      label-for="Apakah memiliki laporan keuangan usaha per 31 Desember 2021?"
      :label-cols="7"
      :feedback="feedback('laporan')"
    >
      <template slot="label">
        Apakah memiliki laporan keuangan usaha per 31 Desember 2021?
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.keuangan.laporan"
        :options="optionLaporanKeuangan"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="laporan"
        data-vv-as="Apakah memiliki laporan keuangan usaha per 31 Desember 2021?"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('laporan')"></invalid-feedback>
    </b-form-group>



    <div>
      <hr>

      <h4>Pendapatan per 31 Desember 2021</h4>

      <b-form-group
        label-for="a. Omzet"
        :label-cols="4"
        :feedback="feedback('operasional')"
        description="dalam Rupiah (Rp.)"
      >
        <template slot="label">
          a. Omzet
        </template>
        <b-form-input
          id="operasional"
          name="operasional"
          required
          placeholder
          v-model="model.keuangan.pendapatan.omzet"
          :class="{'is-invalid': errors.has('operasional')}"
          v-validate="'required'"
          data-vv-name="operasional"
          data-vv-as="a. Omzet"
        ></b-form-input>
        <invalid-feedback :error="errors.first('operasional')"></invalid-feedback>
      </b-form-group>

      <b-form-group
        label-for="b. Pendapatan operasional"
        :label-cols="4"
        :feedback="feedback('operasional')"
        description="dalam Rupiah (Rp.)"
      >
        <template slot="label">
          b. Pendapatan operasional
        </template>
        <b-form-input
          id="operasional"
          name="operasional"
          required
          placeholder
          v-model="model.keuangan.pendapatan.operasional"
          :class="{'is-invalid': errors.has('operasional')}"
          v-validate="'required'"
          data-vv-name="operasional"
          data-vv-as="b. Pendapatan operasional"
        ></b-form-input>
        <invalid-feedback :error="errors.first('operasional')"></invalid-feedback>
      </b-form-group>

      <b-form-group
        label-for="c. Pendapatan non operasional"
        :label-cols="4"
        :feedback="feedback('nonoperasional')"
        description="dalam Rupiah (Rp.)"
      >
        <template slot="label">
          c. Pendapatan non operasional
        </template>
        <b-form-input
          id="nonoperasional"
          name="nonoperasional"
          required
          placeholder
          v-model="model.keuangan.pendapatan.nonoperasional"
          :class="{'is-invalid': errors.has('nonoperasional')}"
          v-validate="'required'"
          data-vv-name="nonoperasional"
          data-vv-as="c. Pendapatan non operasional"
        ></b-form-input>
        <invalid-feedback :error="errors.first('nonoperasional')"></invalid-feedback>
      </b-form-group>

      <b-form-group
        label-for="d. Pendapatan Lainnya"
        :label-cols="4"
      >
        <template slot="label">
          d. Pendapatan Lainnya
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
          v-model="model.keuangan.pendapatan.subsidi_usaha"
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
          v-model="model.keuangan.pendapatan.subsidi_fiskal"
          :class="{'is-invalid': errors.has('subsidi_fiskal')}"
          v-validate="'required'"
          data-vv-name="subsidi_fiskal"
          data-vv-as="2. Subsidi Fiskal (Pajak dan Bea)"
        ></b-form-input>
        <invalid-feedback :error="errors.first('subsidi_fiskal')"></invalid-feedback>
      </b-form-group>
    </div>


    <div>
      <hr>

      <h4>Pajak Penghasilan Badan</h4>

      <b-form-group
        label-for="1. PPh Badan Pasal 25"
        :label-cols="4"
        :feedback="feedback('pph_25')"
        description="dalam Rupiah (Rp.)"
      >
        <template slot="label">
          1. PPh Badan Pasal 25
        </template>
        <b-form-input
          id="pph_25"
          name="pph_25"
          required
          placeholder
          v-model="model.keuangan.pajak_penghasilan.pph_25"
          :class="{'is-invalid': errors.has('pph_25')}"
          v-validate="'required'"
          data-vv-name="pph_25"
          data-vv-as="1. PPh Badan Pasal 25"
        ></b-form-input>
        <invalid-feedback :error="errors.first('pph_25')"></invalid-feedback>
      </b-form-group>

      <b-form-group
        label-for="2. PPh Final atas Omzet"
        :label-cols="4"
        :feedback="feedback('pph_final')"
        description="dalam Rupiah (Rp.)"
      >
        <template slot="label">
          2. PPh Final atas Omzet
        </template>
        <b-form-input
          id="pph_final"
          name="pph_final"
          required
          placeholder
          v-model="model.keuangan.pajak_penghasilan.pph_final"
          :class="{'is-invalid': errors.has('pph_final')}"
          v-validate="'required'"
          data-vv-name="pph_final"
          data-vv-as="2. PPh Final atas Omzet"
        ></b-form-input>
        <invalid-feedback :error="errors.first('pph_final')"></invalid-feedback>
      </b-form-group>
    </div>

    <hr>
    <h4>Pengeluaran Umum</h4>

    <b-form-group
      label-for="a. Bahan  bakar dan pelumas"
      :label-cols="4"
    >
      <template slot="label">
        a. Bahan  bakar dan pelumas
      </template>
    </b-form-group>

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="1. BBM">
          <template slot="label">
            1. BBM
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bbm.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bbm.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bbm.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>



    <b-row>
      <b-col cols="4" lg="4">
        <b-form-group label-for="2. Batubara/bricket/kokas">
          <template slot="label">
            2. Batubara/bricket/kokas
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.batubara.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.batubara.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.batubara.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- // -->

    <b-row>
      <b-col cols="4" lg="4">
        <b-form-group label-for="3. LPG/BBG">
          <template slot="label">
            3. LPG/BBG
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.lpg.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.lpg.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.lpg.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>



    <!-- // -->

    <b-row>
      <b-col cols="4" lg="4">
        <b-form-group label-for="4. Biomass">
          <template slot="label">
            4. Biomass
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biomass.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biomass.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biomass.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- // -->

    <b-row>
      <b-col cols="4" lg="4">
        <b-form-group label-for="5. Pelumas">
          <template slot="label">
            5. Pelumas
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pelumas.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pelumas.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pelumas.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <b-form-group
      label="6. Bahan bakar lainnya (sebutkan)"
      label-for="produksi_not_g"
      :feedback="feedback('produksi_not_g')">
      <div class="border pl-4 pr-4 pt-4 pb-0 rounded">
        <b-row v-for="(bbl, index) in model.keuangan.pengeluaran_umum.bahan_bakar_lainnya" :key="index" class="mb-3">

          <b-col cols="3" lg="3">
            <b-form-group
              label="Nama Bahan Bakar"
              label-for="nama"
              :feedback="feedback('nama')"
              class="mb-1"
            >
              <b-form-input
                id="nama"
                name="nama"
                type="text"
                v-model="bbl.nama"
                :state="state('nama')"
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
                v-model="bbl.satuan"
                :state="state('satuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="2" lg="2">
            <b-form-group
              label="Banyaknya/Volume"
              label-for="volume"
              :feedback="feedback('volume')"
              class="mb-1"
            >
              <b-form-input
                id="volume"
                name="volume"
                type="text"
                v-model="bbl.volume"
                :state="state('volume')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </b-col>

          <b-col cols="5" lg="5">
            <b-form-group
              label="Nilai (Rupiah) setahun yang lalu"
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

          <b-col v-if="MoreBBL" cols="1" lg="1">
            <b-button
              pill
              variant="danger"
              class="mt-6"
              size="sm"
              v-b-tooltip.hover
              title="Hapus"
              @click="removeBBL(bbl)">
              <i class="fe fe-trash"></i>
            </b-button>
          </b-col>
        </b-row>
        <b-badge pill variant="success" size="md" @click="addBBL" class="btn-add-market mt-2">
          <i class="fe fe-plus"></i> Tambah
        </b-badge>
        <div class="mt-6">
        </div>
      </div>
    </b-form-group>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="b. Listrik">
          <template slot="label">
            b. Listrik
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.listrik.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.listrik.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.listrik.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>



    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="c. Gas kota/gas alam">
          <template slot="label">
            c. Gas kota/gas alam
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.gas.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.gas.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.gas.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="d. Air">
          <template slot="label">
            d. Air
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Satuan"
        >
          <b-form-input
            id="satuan"
            name="satuan"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.air.satuan"
            :class="{'is-invalid': errors.has('satuan')}"
            v-validate="'required'"
            data-vv-name="satuan"
            data-vv-as="Satuan"
          ></b-form-input>
          <invalid-feedback :error="errors.first('satuan')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="2" lg="2">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.air.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.air.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="e. Telepon, internet, dan komunikasi lainnya">
          <template slot="label">
            e. Telepon, internet, dan komunikasi lainnya
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.telepon.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.telepon.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="f. Alat tulis kantor">
          <template slot="label">
            f. Alat tulis kantor
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.atk.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.atk.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>



    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="g. Kemasan, bahan pembungkus, dan pengepakan">
          <template slot="label">
            g. Kemasan, bahan pembungkus, dan pengepakan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.kemasan.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.kemasan.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="h. Administrasi bank dan keuangan">
          <template slot="label">
            h. Administrasi bank dan keuangan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.admin_bank.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.admin_bank.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="i. Nilai pekerjaan yang disubkontrakkan">
          <template slot="label">
            i. Nilai pekerjaan yang disubkontrakkan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Banyak/Volume"
        >
          <b-form-input
            id="volume"
            name="volume"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.nilai_subkontrak.volume"
            :class="{'is-invalid': errors.has('volume')}"
            v-validate="'required'"
            data-vv-name="volume"
            data-vv-as="Banyak/Volume"
          ></b-form-input>
          <invalid-feedback :error="errors.first('volume')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (Rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai"
            name="nilai"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.nilai_subkontrak.nilai"
            :class="{'is-invalid': errors.has('nilai')}"
            v-validate="'required'"
            data-vv-name="nilai"
            data-vv-as="Nilai (Rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <hr>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="j. Angkutan, pengiriman/ekspedisi, pergudangan, pos, dan jasa kurir">
          <template slot="label">
            j. Angkutan, pengiriman/ekspedisi, pergudangan, pos, dan jasa kurir
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.angkutan.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.angkutan.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="k. Pembelian suku cadang dan pemeliharaan/perbaikan kecil barang modal">
          <template slot="label">
            k. Pembelian suku cadang dan pemeliharaan/perbaikan kecil barang modal
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pembelian_suku_cadang.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pembelian_suku_cadang.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="l. Perjalanan dinas pekerja">
          <template slot="label">
            l. Perjalanan dinas pekerja
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.perjalanan_dinas.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.perjalanan_dinas.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="m. Penelitian dan Pengembangan (Research and Development)">
          <template slot="label">
            m. Penelitian dan Pengembangan (Research and Development)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.penelitian_pengembangan.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.penelitian_pengembangan.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="n. Biaya penggunaan jasa pihak lain (tenaga ahli/profesi, promosi/iklan, sewa kendaraan dan mesin)">
          <template slot="label">
            n. Biaya penggunaan jasa pihak lain (tenaga ahli/profesi, promosi/iklan, sewa kendaraan dan mesin)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biaya_jasa.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biaya_jasa.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="p. Beban bunga dan pinjaman">
          <template slot="label">
            p. Beban bunga dan pinjaman
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bunga_pinjaman.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bunga_pinjaman.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="q. Beban bunga atas mobilisasi dana (khusus lembaga keuangan)">
          <template slot="label">
            q. Beban bunga atas mobilisasi dana (khusus lembaga keuangan)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bunga_mobilisasi.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.bunga_mobilisasi.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="r. 1. Sewa Bangunan">
          <template slot="label">
            r. 1. Sewa Bangunan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.sewa_bangunan.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.sewa_bangunan.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="r.2. Sewa kendaraan, mesin dan peralatan (tanpa operator), dan alat perlengkapan">
          <template slot="label">
            r.2. Sewa kendaraan, mesin dan peralatan (tanpa operator), dan alat perlengkapan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.sewa_kendaraan.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.sewa_kendaraan.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="s. Pendidikan dan pelatihan">
          <template slot="label">
            s. Pendidikan dan pelatihan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pendidikan.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pendidikan.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="t. Pajak pertambahan nilai barang dan jasa, PBB, bea masuk dan cukai, pajak ekspor/impor, pajak penjualan, dan pajak lainnya">
          <template slot="label">
            t. Pajak pertambahan nilai barang dan jasa, PBB, bea masuk dan cukai, pajak ekspor/impor, pajak penjualan, dan pajak lainnya
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pajak_barang_jasa.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.pajak_barang_jasa.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="u. Penyusutan dan amortisasi">
          <template slot="label">
            u. Penyusutan dan amortisasi
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.penyusutan.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.penyusutan.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="v. Biaya eksplorasi kegiatan pertambangan">
          <template slot="label">
            v. Biaya eksplorasi kegiatan pertambangan
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.eksplorasi.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.eksplorasi.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="w. pembiayaan sosial (misal:CSR)">
          <template slot="label">
            w. pembiayaan sosial (misal:CSR)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.csr.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.csr.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="x. Biaya lainnya (misal: retribusi, iuran organisasi, pengeluaran pakaian kerja, makanan, dll)">
          <template slot="label">
            x. Biaya lainnya (misal: retribusi, iuran organisasi, pengeluaran pakaian kerja, makanan, dll)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biaya_lainnya.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.biaya_lainnya.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="y. JUMLAH (a+b+…..+x)">
          <template slot="label">
            y. JUMLAH (a+b+…..+x)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) setahun yang lalu"
        >
          <b-form-input
            id="nilai_lalu"
            name="nilai_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.jumlah.nilai_lalu"
            :class="{'is-invalid': errors.has('nilai_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_lalu"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai (rupiah) sebulan yang lalu"
        >
          <b-form-input
            id="nilai_bulan_lalu"
            name="nilai_bulan_lalu"
            required
            placeholder
            v-model="model.keuangan.pengeluaran_umum.jumlah.nilai_bulan_lalu"
            :class="{'is-invalid': errors.has('nilai_bulan_lalu')}"
            v-validate="'required'"
            data-vv-name="nilai_bulan_lalu"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('nilai_bulan_lalu')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>



    <hr>

    <h4>Asset</h4>

    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="a. Lancar (kas, setara kas, persediaan, dan lain-lain)">
          <template slot="label">
            a. Lancar (kas, setara kas, persediaan, dan lain-lain)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.lancar.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.lancar.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- /////////////////////////////// -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="b. Tetap">
          <template slot="label">
            b. Tetap
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.tetap.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.tetap.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <!-- /////////////////////////////// -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="c. Investasi Portofolio">
          <template slot="label">
            c. Investasi Portofolio
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.porto.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.porto.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <hr>

    <h4>Modal Pinjaman/Luar</h4>
    <!-- ............................. -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="a. Lancar/Pinjaman Jangka Pendek (kurang dari satu tahun)">
          <template slot="label">
            a. Lancar/Pinjaman Jangka Pendek (kurang dari satu tahun)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.pinjam_lancar.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.pinjam_lancar.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <!-- /////////////////////////////// -->

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="b. Tidak Lancar/Pinjaman Jangka Panjang (lebih dari satu tahun)">
          <template slot="label">
            b. Tidak Lancar/Pinjaman Jangka Panjang (lebih dari satu tahun)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.pinjam_tidak_lancar.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.pinjam_tidak_lancar.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <hr>

    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="Modal/Ekuitas">
          <template slot="label">
            Modal/Ekuitas
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.modal_ekuitas.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.modal_ekuitas.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>


    <b-row>

      <b-col cols="4" lg="4">
        <b-form-group label-for="Berapa nilai penambahan/perbaikan besar barang modal (gedung, mesin, kendaraan, dll)">
          <template slot="label">
            Berapa nilai penambahan/perbaikan besar barang modal (gedung, mesin, kendaraan, dll)
          </template>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2020)"
        >
          <b-form-input
            id="t_2020"
            name="t_2020"
            required
            placeholder
            v-model="model.keuangan.aset.penambahan_barang_modal.t_2020"
            :class="{'is-invalid': errors.has('t_2020')}"
            v-validate="'required'"
            data-vv-name="t_2020"
            data-vv-as="Nilai (rupiah) setahun yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2020')"></invalid-feedback>
        </b-form-group>
      </b-col>

      <b-col cols="4" lg="4">
        <b-form-group
          description="Nilai Rupiah (posisi per 31 Desember	2021)"
        >
          <b-form-input
            id="t_2021"
            name="t_2021"
            required
            placeholder
            v-model="model.keuangan.aset.penambahan_barang_modal.t_2021"
            :class="{'is-invalid': errors.has('t_2021')}"
            v-validate="'required'"
            data-vv-name="t_2021"
            data-vv-as="Nilai (rupiah) sebulan yang lalu"
          ></b-form-input>
          <invalid-feedback :error="errors.first('t_2021')"></invalid-feedback>
        </b-form-group>
      </b-col>
    </b-row>

    <hr>
    <b-form-group
      label-for="Apakah Menjadi Anggota Koperasi"
      :label-cols="7"
      :feedback="feedback('anggota_koperasi')"
    >
      <template slot="label">
        Apakah Menjadi Anggota Koperasi
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.keuangan.anggota_koperasi"
        :options="optionAnggotaKoperasi"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="anggota_koperasi"
        data-vv-as="Apakah Menjadi Anggota Koperasi"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('anggota_koperasi')"></invalid-feedback>
    </b-form-group>

    <div>
      <b-form-group
        label="Koperasi yang di ikuti"
        label-for="koperasi_diikuti"
        :feedback="feedback('koperasi_diikuti')"
        class="mb-1"
      >
        <v-select2
          id="koperasi_diikuti"
          label="koperasi_diikuti"
          required
          class="style-chooser p-0 col"
          v-model="model.keuangan.koperasi_diikuti"
          :options="dataKoperasi"
          :class="{'is-invalid': errors.has('koperasi_diikuti')}"
          v-validate="'required'"
          data-vv-name="koperasi_diikuti">
          <template slot="no-options">Pilih Koperasi yang di ikuti</template>
          <template slot="option" slot-scope="option">
            <div class="d-center">{{ option.nama }}</div>
          </template>
          <template slot="selected-option" slot-scope="option">
            <div class="selected d-center text-dark">{{ option.nama }}</div>
          </template>
        </v-select2>
        <invalid-feedback :error="errors.first('koperasi_diikuti')"></invalid-feedback>
      </b-form-group>
    </div>


    <b-form-group
      label-for="Selain usaha yang dijalankan saat ini, apakah memiliki pekerjaan lain?"
      :label-cols="7"
      :feedback="feedback('pekerjaan_lain')"
    >
      <template slot="label">
        Selain usaha yang dijalankan saat ini, apakah memiliki pekerjaan lain?
      </template>
      <b-form-radio-group
        class="pt-2"
        v-model="model.keuangan.pekerjaan_lain"
        :options="optionPekerjaanLain"
        name="radio-inline"
        v-validate="'required'"
        data-vv-name="pekerjaan_lain"
        data-vv-as="Selain usaha yang dijalankan saat ini, apakah memiliki pekerjaan lain?"
      ></b-form-radio-group>
      <invalid-feedback :error="errors.first('pekerjaan_lain')"></invalid-feedback>
    </b-form-group>

    <div>
      <b-form-group
        label="Jenis Pekerjaan"
        label-for="jenis_pekerjan"
        :feedback="feedback('jenis_pekerjan')"
        class="mb-1"
      >
        <v-select2
          id="jenis_pekerjan"
          label="jenis_pekerjan"
          required
          class="style-chooser p-0 col"
          v-model="model.keuangan.jenis_pekerjan"
          :options="dataPekerjaan"
          :class="{'is-invalid': errors.has('jenis_pekerjan')}"
          v-validate="'required'"
          data-vv-name="jenis_pekerjan">
          <template slot="no-options">Pilih Jenis Pekerjaan</template>
          <template slot="option" slot-scope="option">
            <div class="d-center">{{ option.nama }}</div>
          </template>
          <template slot="selected-option" slot-scope="option">
            <div class="selected d-center text-dark">{{ option.nama }}</div>
          </template>
        </v-select2>
        <invalid-feedback :error="errors.first('jenis_pekerjan')"></invalid-feedback>
      </b-form-group>
    </div>

  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormLaporanKeuangan',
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
    profilPeserta: {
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

      optionLaporanKeuangan: [
        { value: true, text: 'Ya' },
        { value: false, text: 'Tidak' }
      ],
      optionAnggotaKoperasi: [
        { value: true, text: 'Ya' },
        { value: false, text: 'Tidak' }
      ],
      optionPekerjaanLain: [
        { value: true, text: 'Ya' },
        { value: false, text: 'Tidak' }
      ],
      dataKoperasi: [
        { id: 'Koperasi Unit Desa (KUD) ', nama: 'Koperasi Unit Desa (KUD)' },
        { id: 'Koperasi Serba Usaha (KSU)', nama: 'Koperasi Serba Usaha (KSU)' },
        { id: 'Koperasi Pengrajin Tahu-Tempe (Kopti)', nama: 'Koperasi Pengrajin Tahu-Tempe (Kopti)' },
        { id: 'Koperasi Industri Kerajinan (Kopinkra)', nama: 'Koperasi Industri Kerajinan (Kopinkra)' },
        { id: 'Koperasi Batik Indonesia (KBI)', nama: 'Koperasi Batik Indonesia (KBI)' },
        { id: 'Koperasi Perkebunan (Kopbun)', nama: 'Koperasi Perkebunan (Kopbun)' },
        { id: 'Koperasi Peternakan (Kopnak)', nama: 'Koperasi Peternakan (Kopnak)' },
        { id: 'Koperasi Nelayan (Kopnel)', nama: 'Koperasi Nelayan (Kopnel)' },
        { id: 'Koperasi Kehutanan (Kophut)', nama: 'Koperasi Kehutanan (Kophut)' }
      ],
      dataPekerjaan: [
        { id: 'Aparatur Sipil Negara', nama: 'Aparatur Sipil Negara' },
        { id: 'TNI/POLRI', nama: 'TNI/POLRI' },
        { id: 'Pegawai BUMN/ BUMD', nama: 'Pegawai BUMN/ BUMD' },
        { id: 'Lainnya', nama: 'Lainnya' }
      ],

    }
  },
  computed: {
    MoreBBL() {
      if(this.model.keuangan.pengeluaran_umum.bahan_bakar_lainnya.length > 1) return true
      return false
    },
  },
  watch: {

  },
  async created() {

  },
  methods: {
    removeBBL(item) {
      let index = this.model.keuangan.pengeluaran_umum.bahan_bakar_lainnya.indexOf(item)
      this.model.keuangan.pengeluaran_umum.bahan_bakar_lainnya.splice(index, 1);
    },
    addBBL() {
      this.model.keuangan.pengeluaran_umum.bahan_bakar_lainnya.push({
        nama:null, satuan:null, volume:null, nilai:null
       });
    },


    async onSubmit() {
      let isValid = await this.$validator.validateAll()
      if(!isValid) return false

      this.loading = true
      this.$emit('loading', true)

    },

    onModelChanged() {},

  }
}
</script>

<style>

</style>
