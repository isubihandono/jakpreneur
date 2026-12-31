<template>
  <div v-if="model">

    <h2>TENAGA KERJA</h2>

    <hr>
    <h4>Jumlah Tenaga Kerja</h4>


    <table class="table text-center" border="1" style="width:100%; border-collapse:collapse;" cellpadding="0" cellspacing="0">
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. TENAGA KERJA YANG DIBAYAR</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_dibayar.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_dibayar.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_dibayar.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_dibayar.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_dibayar.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>

      <!-- // -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. TENAGA KERJA KELUARGA/TIDAK DIBAYAR</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_tidak_dibayar.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_tidak_dibayar.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_tidak_dibayar.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_tidak_dibayar.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.jumlah.yang_tidak_dibayar.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>
      <!-- // -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>TOTAL</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.jumlah.total.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.jumlah.total.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.jumlah.total.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.jumlah.total.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.jumlah.total.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>
    </table>

    <hr>
    <h4>Tingkat Pendidikan Tenaga Kerja</h4>

    <table class="table text-center" border="1" style="width:100%; border-collapse:collapse;" cellpadding="0" cellspacing="0">
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. TIDAK TAMAT SD</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.tidak_sd.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.tidak_sd.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.tidak_sd.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.tidak_sd.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.tidak_sd.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>

      <!-- //SD -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. TAMAT SD/SEDERAJAT</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sd.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sd.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sd.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sd.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sd.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>


      <!-- //SMP -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. TAMAT SMP/SEDERAJAT</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.smp.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.smp.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.smp.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.smp.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.smp.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>


      <!-- //SMA -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. TAMAT SMA/SEDERAJAT</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sma.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sma.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sma.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sma.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sma.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>


      <!-- //DIPLOMA -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. DIPLOMA I/II/III</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.diploma.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.diploma.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.diploma.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.diploma.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.diploma.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>

      <!-- //Sarjana -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. Sarjana (S1/D4)</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sarjana.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sarjana.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sarjana.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sarjana.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.sarjana.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>


      <!-- //Magister -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. Magister (S2)</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.magister.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.magister.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.magister.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.magister.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.magister.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>


      <!-- //Doktoral -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. Doktoral (S3)</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.doktor.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.doktor.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.doktor.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.doktor.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.doktor.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>


      <!-- //Total -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>TOTAL</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.total.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.total.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.total.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.total.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.pendidikan.total.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>
    </table>


    <hr>
    <h4>Balas Jasa Pekerja (Rp)</h4>
    <table class="table text-center" border="1" style="width:100%; border-collapse:collapse;" cellpadding="0" cellspacing="0">
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>A. UPDAH DAN GAJI</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.upah.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.upah.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.upah.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.upah.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.upah.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>

      <!-- // -->
      <thead>
        <tr>
          <th colspan="5" class="text-left"><h5>B. Insentif Lainnya</h5></th>
        </tr>
      </thead>
      <thead>
        <tr>
          <th colspan="2">Pekerjaa Non Disabilitas</th>
          <th colspan="2">Pekerjaa Disabilitas</th>
          <th rowspan="2" style="width:20%;">TOTAL</th>
        </tr>
        <tr>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
          <th style="width:20%;">Laki-Laki</th>
          <th style="width:20%;">Perempuan</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.insentif_lainnya.non_disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.insentif_lainnya.non_disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="laki_laki"
              :feedback="feedback('laki_laki')"
              class="mb-1">
              <b-form-input
                id="laki_laki"
                name="laki_laki"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.insentif_lainnya.disabel.laki_laki"
                :state="state('laki_laki')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="perempuan"
              :feedback="feedback('perempuan')"
              class="mb-1">
              <b-form-input
                id="perempuan"
                name="perempuan"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.insentif_lainnya.disabel.perempuan"
                :state="state('perempuan')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
          <td>
            <b-form-group
              label-for="total"
              :feedback="feedback('total')"
              class="mb-1">
              <b-form-input
                id="total"
                name="total"
                type="text"
                v-model="model.tenaga_kerja.balas_jasa.insentif_lainnya.total"
                :state="state('total')"
                autocomplete="off"
              ></b-form-input>
            </b-form-group>
          </td>
        </tr>
      </tbody>
    </table>
    <hr>

    <b-form-group
      label-for="a. Jumlah Bulan Kerja dalam satu tahun"
      :label-cols="4"
      :feedback="feedback('dalam_setahun')"
      description="Bulan"
    >
      <template slot="label">
        a. Jumlah Bulan Kerja dalam satu tahun
      </template>
      <b-form-input
        id="dalam_setahun"
        name="dalam_setahun"
        required
        placeholder
        v-model="model.tenaga_kerja.jumlah_kerja.dalam_setahun"
        :class="{'is-invalid': errors.has('dalam_setahun')}"
        v-validate="'required'"
        data-vv-name="dalam_setahun"
        data-vv-as="a. Jumlah Bulan Kerja dalam satu tahun"
      ></b-form-input>
      <invalid-feedback :error="errors.first('dalam_setahun')"></invalid-feedback>
    </b-form-group>

    <b-form-group
      label-for="b. Rata-rata hari kerja per jam"
      :label-cols="4"
      :feedback="feedback('rata_rata_perjam')"
      description="Hari"
    >
      <template slot="label">
        b. Rata-rata hari kerja per jam
      </template>
      <b-form-input
        id="rata_rata_perjam"
        name="rata_rata_perjam"
        required
        placeholder
        v-model="model.tenaga_kerja.jumlah_kerja.rata_rata_perjam"
        :class="{'is-invalid': errors.has('rata_rata_perjam')}"
        v-validate="'required'"
        data-vv-name="rata_rata_perjam"
        data-vv-as="b. Rata-rata hari kerja per jam"
      ></b-form-input>
      <invalid-feedback :error="errors.first('rata_rata_perjam')"></invalid-feedback>
    </b-form-group>


    <b-form-group
      label-for="c. Rata-rata jam kerja per hari"
      :label-cols="4"
      :feedback="feedback('rata_rata_perhari')"
      description="Jam"
    >
      <template slot="label">
        c. Rata-rata jam kerja per hari
      </template>
      <b-form-input
        id="rata_rata_perhari"
        name="rata_rata_perhari"
        required
        placeholder
        v-model="model.tenaga_kerja.jumlah_kerja.rata_rata_perhari"
        :class="{'is-invalid': errors.has('rata_rata_perhari')}"
        v-validate="'required'"
        data-vv-name="rata_rata_perhari"
        data-vv-as="c. Rata-rata jam kerja per hari"
      ></b-form-input>
      <invalid-feedback :error="errors.first('rata_rata_perhari')"></invalid-feedback>
    </b-form-group>



  </div>
</template>

<script>
import form from '@/backend/mixins/form'

export default {
  name: 'FormTenagaKerja',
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

  },
  watch: {

  },
  async created() {

  },
  methods: {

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
