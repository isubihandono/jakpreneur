<template>
  <div class="all-beranda">

    <!-- modal OTP email -->
    <!-- <b-modal
      id="modal-pendaftaran-peserta"
      class="pendaftaran-peserta"
      v-model="showFormReaktivasiEmail"
      size="md"
      centered
      no-close-on-backdrop
      no-close-on-esc
      hide-footer
      title="Pendaftaran Peserta Jakpreneur"
      >
      <template #modal-header>
        <h3>Send OTP Email</h3>
        <b-button
        pillcoba
        size="sm"
        class="float-right"
        variant="danger"
        v-b-tooltip.hover.left
        @click="handleLogout"
        title="Logout"
        ><i class="fe fe-log-out"></i
          ></b-button>
        </template>

        <div class="col-sm-12 background-light bb-radius-left" v-if="showFormEmail">
          <div class="wrapper p-5">
            <ve-loading
            :active="loadingSubmitReaktivasiEmail"
            :is-fll-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
            ></ve-loading>
            <b-form
            @submit.prevent="onSubmitReaktivasiEmail"
            class="form-grey-fields"
            :novalidate="true"
            >
            <b-form-group id="field1" label="Masukkan NIK" label-for="username">
              <b-form-input
              type="text"
              name="username"
              readonly
              v-validate="'required'"
              data-vv-name="username"
              data-vv-delay="1000"
              v-mask="'################'"
              v-model.trim="model.username"
              :class="{ 'is-invalid': errors.has('username') }"
              required
              ></b-form-input>
              <div
              v-show="errors.has('username')"
              class="invalid-feedback"
              v-cloak
              >
              {{ errors.first('username') }}
            </div>
          </b-form-group>

          <b-form-group
          id="field4"
          label="Masukkan Nomor Handphone atau Whatsapp yang Aktif"
          label-for="ponsel"
          >
          <b-form-input
          id="ponsel"
          type="text"
          min="0"
          maxlength="13"
          v-model="model.ponsel"
          v-validate="'required|numeric'"
          name="ponsel"
          readonly
          data-vv-name="ponsel"
          data-vv-as="Ponsel"
          data-vv-delay="850"
          :class="{ 'is-invalid': errors.has('ponsel') }"
          required
          ></b-form-input>
          <div
          v-show="errors.has('ponsel')"
          class="invalid-feedback"
          v-cloak
          >
          {{ errors.first('ponsel') }}
        </div>
      </b-form-group>

      <b-form-group
      id="field4"
      label="Masukkan Email yang Aktif"
      label-for="email"
      >
      <b-form-input
      id="email"
      type="text"
      v-model="model.email"
      v-validate="'required|email'"
      name="email"
      data-vv-name="email"
      data-vv-as="Email"
      data-vv-delay="850"
      :class="{ 'is-invalid': errors.has('email') }"
      required
      ></b-form-input>
      <div
      v-show="errors.has('email')"
      class="invalid-feedback"
      v-cloak
      >
      {{ errors.first('email') }}
    </div>
  </b-form-group>

  <b-form-group class="text-left">
    <b-button
    type="submit"
    variant="success"
    class="btn-rounded btn-sm btn-login"
    >Kirim</b-button
    >
  </b-form-group>
</b-form>
</div>
</div>
</b-modal> -->

<!-- <b-modal
  title="Verifikasi OTP Email"
  size="lg"
  id="popup-otp"
  centered
  no-close-on-backdrop
  no-close-on-esc
  hide-header
  hide-footer
  v-model="popUpOTPEmail"
  >
  <div class="info-rekrutmen text-center m-3">
    <div class="d-flex justify-content-center align-items-center row">
      <div class="p-2 col-md-12">
        <h4 class="mb-1">Verifikasi OTP Email</h4>
        <h4 class="jakpreneur-color mb-1">
          Masukkan Kode OTP yang telah dikirim ke {{ model.email }}
        </h4>
        <br />
        <div
        style="display: flex; flex-direction: row; justify-content: center;"
        >
        <v-otp-input
        ref="otpInput"
        input-classes="otp-input"
        separator="-"
        :num-inputs="6"
        :should-auto-focus="true"
        :is-input-num="true"
        @on-change="handleOnChange"
        @on-complete="handleOnComplete"
        >
      </v-otp-input>
    </div>
    <button @click="handleClearInput()" class="btn btn-md btn-success">
      <i class="fe fe-trash"></i> Reset
    </button>
    <button
    @click="resendOTP()"
    v-show="countDownOver"
    class="btn btn-md btn-primary"
    >
    <i class="fe fe-send"></i> Resend OTP
  </button>
</div>
</div>
<div class="mt-4">
  <Countdown
  :date="end"
  @onFinish="countDownOver = true"
  v-if="!countDownOver"
  ></Countdown>
  <i class="text-warning"
  >Mohon untuk menunggu, jika kode OTP belum anda terima.</i
  >
  <br />
  <b-button
  class="mt-4"
  pill
  variant="outline-jakpreneur"
  @click="CancelOTP"
  >Batal</b-button
  >
</div>
</div>
</b-modal> -->
<!-- end -->

<b-modal
id="modal-pendaftaran-peserta"
class="pendaftaran-peserta"
v-model="showFormReaktivasi"
size="md"
centered
no-close-on-backdrop
no-close-on-esc
hide-footer
title="Pendaftaran Peserta Jakpreneur"
>
<template #modal-header>
  <h3>Reaktivasi</h3>
  <b-button
  pill
  size="sm"
  class="float-right"
  variant="danger"
  v-b-tooltip.hover.left
  @click="handleLogout"
  title="Logout"
  ><i class="fe fe-log-out"></i
    ></b-button>
  </template>

  <div class="col-sm-12 background-light bb-radius-left" v-if="showForm">
    <div class="wrapper p-5">
      <ve-loading
      :active="loadingSubmitReaktivasi"
      :is-fll-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
      ></ve-loading>
      <b-form
      @submit.prevent="onSubmitReaktivasi"
      class="form-grey-fields"
      :novalidate="true"
      >
      <b-form-group id="field1" label="Masukkan NIK" label-for="username">
        <b-form-input
        type="text"
        name="username"
        readonly
        v-validate="'required'"
        data-vv-name="username"
        data-vv-delay="1000"
        v-mask="'################'"
        v-model.trim="model.username"
        :class="{ 'is-invalid': errors.has('username') }"
        required
        ></b-form-input>
        <div
        v-show="errors.has('username')"
        class="invalid-feedback"
        v-cloak
        >
        {{ errors.first('username') }}
      </div>
    </b-form-group>

    <b-form-group
    id="field4"
    label="Masukkan Nomor Handphone atau Whatsapp yang Aktif"
    label-for="ponsel"
    >
    <b-form-input
    id="ponsel"
    type="text"
    min="0"
    maxlength="13"
    v-model="model.ponsel"
    v-validate="'required|numeric'"
    name="ponsel"
    data-vv-name="ponsel"
    data-vv-as="Ponsel"
    data-vv-delay="850"
    :class="{ 'is-invalid': errors.has('ponsel') }"
    required
    ></b-form-input>
    <div
    v-show="errors.has('ponsel')"
    class="invalid-feedback"
    v-cloak
    >
    {{ errors.first('ponsel') }}
  </div>
</b-form-group>

<b-form-group class="text-left">
  <b-button
  type="submit"
  variant="success"
  class="btn-rounded btn-sm btn-login"
  >Kirim</b-button
  >
</b-form-group>
</b-form>
</div>
</div>

<div class="col-sm-12 background-light bb-radius-left" v-if="showConfirm">
  <div class="wrapper pt-5 text-center">
    <h2>Verifikasi Akun</h2>
    <br />
    <h4>
      Untuk aktifasi akun, kode OTP akan dikirim melalui Whatsapp ke
      {{ model.ponsel }}
    </h4>
    <p>
      <b-button pill variant="outline-jakpreneur" @click="onSendOTP"
      >Lanjut</b-button
      >
    </p>
  </div>
</div>

<div class="col-sm-12 background-light bb-radius-left" v-if="showConfirmManual">
  <div class="wrapper pt-5 text-center">
    <h2>Verifikasi Akun</h2>
    <br />
    <h4>
      Selamat, Akun Anda Berhasil diverifikasi
      <!-- {{ model.ponsel }} -->
    </h4>
    <p>
      <b-button pill variant="outline-jakpreneur" @click="onSendDashboard"
      >Selesai</b-button
      >
    </p>
  </div>
</div>
</b-modal>

<b-modal
v-model="showFormUmkmHijau"
size="xl"
centered
no-close-on-backdrop
no-close-on-esc
hide-footer
title="Form UMKM Hijau"
>
<modal-umkm-hijau></modal-umkm-hijau>
</b-modal>

<b-modal
title="Verifikasi OTP"
size="lg"
id="popup-otp"
centered
no-close-on-backdrop
no-close-on-esc
hide-header
hide-footer
v-model="popUpOTP"
>
<div class="info-rekrutmen text-center m-3">
  <div class="d-flex justify-content-center align-items-center row">
    <div class="p-2 col-md-12">
      <h4 class="mb-1">Verifikasi OTP</h4>
      <h4 class="jakpreneur-color mb-1">
        Masukkan Kode OTP yang telah dikirim ke {{ model.ponsel }}
      </h4>
      <br />
      <div
      style="display: flex; flex-direction: row; justify-content: center;"
      >
      <v-otp-input
      ref="otpInput"
      input-classes="otp-input"
      separator="-"
      :num-inputs="6"
      :should-auto-focus="true"
      :is-input-num="true"
      @on-change="handleOnChange"
      @on-complete="handleOnComplete"
      >
    </v-otp-input>
  </div>
  <button @click="handleClearInput()" class="btn btn-md btn-success mt-2">
    <i class="fe fe-trash"></i> Reset
  </button>
  <button
  @click="resendOTP()"
  v-show="countDownOver"
  class="btn btn-md btn-primary mt-2"
  >
  <i class="fe fe-send"></i> Resend OTP
</button>
</div>
</div>
<div class="mt-4">
  <Countdown
  :date="end"
  @onFinish="countDownOver = true"
  v-if="!countDownOver"
  ></Countdown>
  <i class="text-warning"
  >Mohon untuk menunggu, jika kode OTP belum anda terima.</i
  >
  <!-- <b-button
    @click="onClickEmail"
    class="mr-1"
    >
    Coba OTP Dengan Email...
  </b-button> -->
  <br />
  <b-button
  class="mt-4"
  pill
  variant="outline-jakpreneur"
  @click="CancelOTP"
  v-show="countDownOver"
  >Batal</b-button
  >
</div>
</div>
</b-modal>

<b-modal
id="modal-pendaftaran-peserta"
class="pendaftaran-peserta"
v-model="showPendaftaranForm"
size="xl"
centered
no-close-on-backdrop
no-close-on-esc
hide-header
hide-footer
title="Pendaftaran Peserta Jakpreneur"
>
<PendaftaranForm
:is-popup="true"
v-if="showPendaftaranForm"
></PendaftaranForm>
</b-modal>

<template v-if="!isEmptyObject(pksLatest)">
  <div :class="isMobile ? 'p-4' : ''">
    <template v-if="!isMobile">
      <b-row class="beranda mt-50">
        <b-col lg="12">
          <b-card id="info-umum">
            <div class="row mt-n8 row-klasifikasi">
              <b-col lg="8" md="12" sm="12">
                <div
                :class="
                `p-2 last-info klasifikasi mt-3 klasifikasi-${
                  !isEmptyObject(klasifikasi)
                  ? klasifikasi.details.klasifikasi_code
                  : '5'
                }`
                "
                >
                <h6 class="font-weight-normal mt-1">Klasifikasi</h6>
                <span
                class="help-btn float-right"
                v-b-tooltip.hover
                title="Apa itu klasifikasi?"
                >
                <i
                @click="showInformation = !showInformation"
                class="fe fe-help-circle"
                ></i>
              </span>
              <h4 class="mb-0">
                {{
                  !isEmptyObject(klasifikasi)
                  ? klasifikasi.details.klasifikasi_nama
                  : 'Belum Terklasifikasi'
                }}
              </h4>
              <div>
                <b-row>
                  <b-col lg="6" sm="12">
                    <small class="progress-desc">Omset</small>
                    <div>
                      {{
                        !isEmptyObject(klasifikasi)
                        ? klasifikasi.omset
                        : 0 | numeral('$0,0')
                      }}
                    </div>
                  </b-col>
                  <b-col lg="6" sm="12">
                    <small class="progress-desc">Aset</small>
                    <div>
                      {{
                        !isEmptyObject(klasifikasi)
                        ? klasifikasi.aset
                        : 0 | numeral('$0,0')
                      }}
                    </div>
                  </b-col>
                </b-row>
              </div>
              <span class="progress-desc">
                <template v-if="!isEmptyObject(klasifikasi)">
                  Progress anda di tahun
                  <span class="font-weight-bold">{{
                    klasifikasi.tahun
                  }}</span>
                </template>
                <template v-else>
                  Anda belum masuk klasifikasi karena belum ada omset yang terinput di tahun sebelumnya
                </template>
              </span>
            </div>
          </b-col>
          <b-col lg="4" md="12" sm="12">
            <div class="p-2 last-info mt-3">
              <div v-if="hasPendamping">
                <ve-loading
                :active="loadingPKSLatest"
                :is-fll-screen="false"
                spinner="spinner"
                color="#fff"
                background-color="rgba(244, 106, 70, .9)"
                size="65"
                ></ve-loading>
                <div class="pendamping text-center p-1">
                  <h6 class="font-weight-normal mt-0">
                    Pendamping Anda
                  </h6>
                  <div class="pendamping--namentitle mt-2 mb-3">
                    <div class="h4 mb-0 name font-weight-bold">
                      {{ pksLatest.pendamping.nama }}
                    </div>
                  </div>
                  <div class="ponsel small">
                    {{ pksLatest.pendamping.email }}
                  </div>
                  <div class="email small">
                    {{ pksLatest.pendamping.ponsel }}
                  </div>
                </div>
              </div>
              <div v-else>
                <div v-if="contacts[0]">
                  <ve-loading
                  :active="loadingAdmin"
                  :is-fll-screen="false"
                  spinner="spinner"
                  color="#fff"
                  background-color="rgba(244, 106, 70, .9)"
                  size="65"
                  ></ve-loading>
                  <div class="pendamping text-center p-1">
                    <div class="pendamping--namentitle mt-3 mb-2">
                      <div class="name-skpd">
                        {{ contacts[0].nama }}
                      </div>
                      <b-badge variant="light" pill class="title"
                      >Kasatpel</b-badge
                      >
                    </div>
                    <div class="ponsel-skpd">
                      {{ contacts[0].ponsel }}
                    </div>
                    <div class="email"></div>
                  </div>
                </div>
              </div>
            </div>
          </b-col>
        </div>
        <div>
          <b-alert
          show
          dismissible
          variant="info"
          class="mb-n3 mt-5 p-4"
          >
          <div class="info-klasifikasi-detail">
            <h6>
              <i class="fe fe-info"></i> Info Tentang Klasifikasi
            </h6>
            <small style="line-height:1.8;">
              Pengklasifikasian Peserta diperoleh dari Akumulasi Hasil
              Penginputan <strong>Omset</strong>,
              <strong>Aset</strong>
              <span class="font-weight-bold jakpreneur-color"
              >ditahun sebelumnya</span
              >, silahkan Mengisi <strong>Omset</strong>,
              <strong>Aset</strong> dan
              <strong>Tenaga Kerja</strong> secara berkala pada
              <b-badge
              variant="light"
              class="font-weight-normal shadow-sm p-2 ml-1 mr-1"
              ><i class="fe fe-list"></i> Indikator
              Keberhasilan</b-badge
              >
              untuk mengetahui Klasifikasi Usaha Anda di Tahun
              Berikutnya
            </small>
          </div>
        </b-alert>
      </div>
      <b-tabs class="mt-6 tabs-tahapan d-md-down-none" lazy>
        <b-tab title="Fasilitas">
          <tahapan-selector
          v-if="pksLatest !== null"
          :tahapan-now="tahapanNow"
          :kelompok-sasaran="pksLatest"
          :peserta-tahapan="pesertaTahapans"
          :with-title="true"
          :with-description="true"
          :tahapan-except="[1]"
          >
        </tahapan-selector>
      </b-tab>
      <b-tab title="Profil Usaha" class="classification m-0">
        <profil-usaha
        :peserta-id="$app.user.profil.slug_path"
        ></profil-usaha>
      </b-tab>
      <b-tab title="Produk Usaha" class="classification m-0">
        <produk
        v-if="pksLatest !== null"
        :kelompok-sasaran="pksLatest"
        ></produk>
      </b-tab>
      <b-tab title="Indikator" class="classification m-0">
        <div class="tab-actions">
          <div class="filter d-flex align-items-center">
            <b-row>
              <b-col lg="7" md="12" sm="12">
                <b-form-checkbox-group
                v-model="selectedFilter"
                :options="filters"
                value-field="value"
                text-field="name"
                :disabled="loadingIndikator"
                ></b-form-checkbox-group>
              </b-col>
              <b-col lg="5" md="12" sm="12">
                <div class="button-act">
                  <b-button
                  pill
                  size="sm"
                  class="btn-rounded-color small"
                  :to="{
                    name: 'peserta_indikator_show',
                    params: { id: $app.user.profil.slug_path }
                  }"
                  >
                  <i class="fe fe-plus"></i> Tambah Indikator
                </b-button>
              </div>
            </b-col>
          </b-row>
        </div>
      </div>

      <b-tabs
      content-class="mt-3"
      align="left"
      class="mt-5 dshbrd-indikator"
      pills
      lazy
      >
      <b-tab title="Omset" active>
        <div class="text-center">
          <omset
          :loading="loadingIndikator"
          :tahun="selectedFilter"
          ></omset>
        </div>
      </b-tab>
      <b-tab title="Omset Qris">
        <div class="text-center">
          <omset-qris
          :loading="loadingIndikator"
          :tahun="selectedFilter"
          ></omset-qris>
        </div>
      </b-tab>
      <b-tab title="Omset Eorder">
        <div class="text-center">
          <omset-eorder
          :loading="loadingIndikator"
          :tahun="selectedFilter"
          ></omset-eorder>
        </div>
      </b-tab>
      <b-tab title="Aset">
        <div class="text-center">
          <aset
          :loading="loadingIndikator"
          :tahun="selectedFilter"
          ></aset>
        </div>
      </b-tab>
      <b-tab title="Tenaga Kerja">
        <div class="text-center">
          <tenaga-kerja
          :loading="loadingIndikator"
          :tahun="selectedFilter"
          ></tenaga-kerja>
        </div>
      </b-tab>

      <div class="text-center mt-7">
        <small
        class="mx-auto jakpreneur-color font-weight-bold"
        >
        <i class="fe fe-help-circle"></i> Indikator (Omset,
        Aset, Tenaga Kerja) yang ditampilkan adalah indikator
        yang sudah di validasi oleh Kasatpel
      </small>
    </div>
  </b-tabs>
</b-tab>
<b-tab title="History" class="classification m-0">
  <div class="tahapan-all row mt-2 no-gutters">
    <history></history>
  </div>
</b-tab>
</b-tabs>
</b-card>
</b-col>
</b-row>
</template>
<template>
  <div class="d-flex flex-column">
    <div class="beranda-mobile d-lg-none">
      <b-card class="mb-3 p-4" no-body>
        <b-row class="beranda mt-50">
          <b-col lg="12">
            <b-card id="info-umum" no-body class="mb-2">
              <div class="row mt-n8 row-klasifikasi">
                <b-col lg="8" md="12" sm="12">
                  <div
                  :class="
                  `pl-2 pr-2 pt-2 pb-3 last-info klasifikasi mt-3 klasifikasi-${
                    !isEmptyObject(klasifikasi)
                    ? klasifikasi.details.klasifikasi_code
                    : '5'
                  }`
                  "
                  >
                  <h6 class="font-weight-normal mt-1">Klasifikasi</h6>
                  <span
                  class="help-btn float-right"
                  v-b-tooltip.hover
                  title="Apa itu klasifikasi?"
                  >
                  <i
                  @click="showInformation = !showInformation"
                  class="fe fe-help-circle"
                  ></i>
                </span>
                <h4 class="mb-0">
                  {{
                    !isEmptyObject(klasifikasi)
                    ? klasifikasi.details.klasifikasi_nama
                    : 'Belum Terklasifikasi'
                  }}
                </h4>
                <span class="progress-desc">
                  <template v-if="!isEmptyObject(klasifikasi)">
                    Progress anda di tahun
                    <span class="font-weight-bold">{{
                      klasifikasi.tahun
                    }}</span>
                  </template>
                  <template v-else>
                    Anda belum masuk klasifikasi dan kriteria
                    jakpreneur
                  </template>
                  <div class="font-weight-bold skpd mt-2 mb-2">
                    {{ namaSkpd }}
                  </div>
                </span>
                <div class="text-right">
                  <small
                  :class="showPendamping ? null : 'collapsed'"
                  :aria-expanded="
                  showPendamping ? 'true' : 'false'
                  "
                  aria-controls="collapse-pendamping"
                  class="pendamping-show-btn"
                  @click="clickShowPendamping"
                  >
                  {{ titleShowPendamping }}
                </small>
              </div>
              <b-collapse
              id="collapse-pendamping"
              v-model="showPendamping"
              >
              <div class="mt-2">
                <div v-if="hasPendamping">
                  <ve-loading
                  :active="loadingPKSLatest"
                  :is-fll-screen="false"
                  spinner="spinner"
                  color="#fff"
                  background-color="rgba(244, 106, 70, .9)"
                  size="65"
                  ></ve-loading>
                  <div
                  class="pendamping text-left p-1 pl-3 pr-3"
                  >
                  <div
                  class="font-weight-normal intitle mt-0"
                  >
                  Pendamping Anda
                </div>
                <div
                class="pendamping--namentitle small mt-1 mb-1"
                >
                <div
                class="h5 mb-0 name font-weight-bold"
                >
                {{ pksLatest.pendamping.nama }}
              </div>
            </div>
            <div class="ponsel small">
              {{ pksLatest.pendamping.email }}
            </div>
            <div class="email small">
              {{ pksLatest.pendamping.ponsel }}
            </div>
          </div>
        </div>
        <div v-else>
          <div v-if="contacts[0]">
            <ve-loading
            :active="loadingAdmin"
            :is-fll-screen="false"
            spinner="spinner"
            color="#fff"
            background-color="rgba(244, 106, 70, .9)"
            size="65"
            ></ve-loading>
            <div class="pendamping text-center p-1">
              <div
              class="pendamping--namentitle mt-3 mb-2"
              >
              <div class="name-skpd">
                {{ contacts[0].nama }}
              </div>
              <b-badge
              variant="light"
              pill
              class="title"
              >Kasatpel</b-badge
              >
            </div>
            <div class="ponsel-skpd">
              {{ contacts[0].ponsel }}
            </div>
            <div class="email"></div>
          </div>
        </div>
      </div>
    </div>
  </b-collapse>
</div>
</b-col>
</div>
<div class="mt-5"></div>
<b-tabs class="mt-4 tabs-tahapan d-md-down-none" lazy>
  <b-tab title="Fasilitas">
    <tahapan-selector
    v-if="pksLatest !== null"
    :tahapan-now="tahapanNow"
    :kelompok-sasaran="pksLatest"
    :peserta-tahapan="pesertaTahapans"
    :with-title="true"
    :with-description="true"
    :tahapan-except="[1]"
    >
  </tahapan-selector>
</b-tab>
<b-tab title="Profil Usaha" class="classification m-0">
  <profil-usaha
  :peserta-id="$app.user.profil.slug_path"
  ></profil-usaha>
</b-tab>
<b-tab title="Produk Usaha" class="classification m-0">
  <produk
  v-if="pksLatest !== null"
  :kelompok-sasaran="pksLatest"
  ></produk>
</b-tab>
<b-tab title="Indikator" class="classification m-0">
  <div class="tab-actions">
    <div class="filter d-flex align-items-center">
      <b-row>
        <b-col lg="7" md="12" sm="12">
          <b-form-checkbox-group
          v-model="selectedFilter"
          :options="filters"
          value-field="value"
          text-field="name"
          :disabled="loadingIndikator"
          ></b-form-checkbox-group>
        </b-col>
        <b-col lg="5" md="12" sm="12">
          <div class="button-act">
            <b-button
            pill
            size="sm"
            class="btn-rounded-color small"
            :to="{
              name: 'peserta_indikator_show',
              params: {
                id: $app.user.profil.slug_path
              }
            }"
            >
            <i class="fe fe-plus"></i> Tambah
            Indikator
          </b-button>
        </div>
      </b-col>
    </b-row>
  </div>
</div>

<b-tabs
content-class="mt-3"
align="left"
class="mt-5 dshbrd-indikator"
pills
lazy
>
<b-tab title="Omset" active>
  <div class="text-center">
    <omset
    :loading="loadingIndikator"
    :tahun="selectedFilter"
    ></omset>
  </div>
</b-tab>
<b-tab title="Aset">
  <div class="text-center">
    <aset
    :loading="loadingIndikator"
    :tahun="selectedFilter"
    ></aset>
  </div>
</b-tab>
<b-tab title="Tenaga Kerja">
  <div class="text-center">
    <tenaga-kerja
    :loading="loadingIndikator"
    :tahun="selectedFilter"
    ></tenaga-kerja>
  </div>
</b-tab>

<div class="text-center mt-7">
  <small
  class="mx-auto jakpreneur-color font-weight-bold"
  >
  <i class="fe fe-help-circle"></i> Indikator
  (Omset, Aset, Tenaga Kerja) yang ditampilkan
  adalah indikator yang sudah di validasi oleh
  Kasatpel
</small>
</div>
</b-tabs>
</b-tab>
<b-tab title="History" class="classification m-0">
  <div class="tahapan-all row mt-2 no-gutters">
    <history></history>
  </div>
</b-tab>
</b-tabs>
</b-card>
</b-col>
</b-row>
<tahapan-selector
v-if="pksLatest !== null"
:tahapan-now="tahapanNow"
:kelompok-sasaran="pksLatest"
:peserta-tahapan="pesertaTahapans"
:with-title="false"
:with-description="true"
:tahapan-except="[1]"
>
</tahapan-selector>
</b-card>
<div id="info-umum">
  <b-card class="mb-3">
    <b-tabs
    content-class="mt-3"
    align="left"
    class="mt-0"
    pills
    lazy
    >
    <div class="filter-icon" v-b-toggle.collapse-filter>
      <i class="fe fe-sliders"></i>
    </div>
    <b-collapse id="collapse-filter" class="mt-2">
      <div class="filter d-flex align-items-center">
        <b-row>
          <b-col lg="7" md="12" sm="12">
            <b-form-checkbox-group
            v-model="selectedFilter"
            :options="filters"
            value-field="value"
            text-field="name"
            :disabled="loadingIndikator"
            ></b-form-checkbox-group>
          </b-col>
        </b-row>
      </div>
    </b-collapse>
    <b-tab title="Omset" active>
      <div class="text-center">
        <omset
        :loading="loadingIndikator"
        :tahun="selectedFilter"
        ></omset>
      </div>
    </b-tab>
    <b-tab title="Omset Qris" active>
      <div class="text-center">
        <qris-omset
        :loading="loadingIndikator"
        :tahun="selectedFilter"
        ></qris-omset>
      </div>
    </b-tab>
    <b-tab title="Omset Eorder" active>
      <div class="text-center">
        <omset-eorder
        :loading="loadingIndikator"
        :tahun="selectedFilter"
        ></omset-eorder>
      </div>
    </b-tab>
    <b-tab title="Aset">
      <div class="text-center">
        <aset
        :loading="loadingIndikator"
        :tahun="selectedFilter"
        ></aset>
      </div>
    </b-tab>
    <b-tab title="Tenaga Kerja">
      <div class="text-center">
        <tenaga-kerja
        :loading="loadingIndikator"
        :tahun="selectedFilter"
        ></tenaga-kerja>
      </div>
    </b-tab>
  </b-tabs>
</b-card>
</div>
</div>
</div>
</template>

<div class="for-you">
  <event-for-you></event-for-you>
</div>

<div class="sponsored-product">
  <slider-product></slider-product>
</div>

<b-modal
v-model="showInformation"
hide-footer
hide-header
size="lg"
centered
>
<div class="slider-classification">
  <carousel
  v-if="classifications.length > 0"
  :autoplay="carouselSettings.autoplay"
  :loop="carouselSettings.loop"
  :nav="carouselSettings.nav"
  :nav-text="['', '']"
  :dots="carouselSettings.dots"
  :responsive-class="true"
  :responsive="carouselSettings.responsive"
  >
  <template v-for="(clasification, key) in classifications">
    <!-- <b-card :key="key" no-body class="card-classification mb-0"></b-card> -->
    <b-card :key="key" no-body class="card-classification mb-0">
      <div
      :class="
      `m-0 inner image classification-${clasification.code}`
      "
      >
      <div class="logo">
        <div class="image"></div>
      </div>
      <div :class="`image-classification`"></div>
      <h2 class="text-left mb-2">{{ clasification.nama }}</h2>
      <div class="pt-2">
        <h5 class="mb-1 font-weight-normal">
          {{ clasification.description.kelompok_sasaran }}
          <i class="fe fe-check-circle"></i>
        </h5>
      </div>
      <div class="pt-2">
        <h5 class="mb-1 font-weight-normal">
          {{ clasification.description.status_usaha }}
          <i class="fe fe-check-circle"></i>
        </h5>
      </div>
      <div class="pt-2">
        <h5 class="mb-1 font-weight-normal">
          {{ clasification.description.status }}
          <i class="fe fe-check-circle"></i>
        </h5>
      </div>
    </div>
  </b-card>
</template>
</carousel>
<div class="info-klasifikasi-detail">
  <h4>Info Tentang Klasifikasi</h4>
  <div style="line-height:1.8;">
    Pengklasifikasian Peserta diperoleh dari Akumulasi Hasil
    Penginputan <strong>Omset</strong>, <strong>Aset</strong>
    <span class="font-weight-bold jakpreneur-color"
    >ditahun sebelumnya</span
    >, silahkan Mengisi <strong>Omset</strong>,
    <strong>Aset</strong> dan <strong>Tenaga Kerja</strong> secara
    berkala pada
    <b-badge
    variant="light"
    class="font-weight-normal shadow-sm p-2 ml-1 mr-1"
    ><i class="fe fe-list"></i> Indikator Keberhasilan</b-badge
    >
    untuk mengetahui Klasifikasi Usaha Anda di Tahun Berikutnya
  </div>
</div>
</div>
</b-modal>
</div>
</template>
<template v-else-if="loadingPKSLatest">
  <b-card>
    <h4>Memuat...</h4>
  </b-card>
</template>
<template v-else>
  <b-card>
    <h4>Anda Belum memiliki kelompok sasaran</h4>
  </b-card>
</template>
</div>
</template>

<script>
import { createNamespacedHelpers } from 'vuex'
import moment from 'moment'
import { Validator } from 'vee-validate'
const pesertaStore = createNamespacedHelpers('peserta')
import carousel from 'vue-owl-carousel'
import OtpInput from '@bachdgvn/vue-otp-input'
import Countdown from '@/vendor/polo/components/V2/Countdown.vue'

export default {
  name: 'BerandaPeserta',
  components: {
    ProfilJakpreneur: () =>
    import(
    /* webpackChunkName: "backend-peserta" */ './beranda/ProfilJakpreneur'
    ),
    Produk: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/Produk'),
    ProfilUsaha: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/ProfilUsaha'),
    Omset: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/OmsetChart'),
    OmsetQris: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/QrisChart'),
    OmsetEorder: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/EorderChart'),
    Aset: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/AsetChart'),
    TenagaKerja: () =>
    import(
    /* webpackChunkName: "backend-peserta" */ './beranda/TenagaKerjaChart'
    ),
    // import(
    // /* webpackChunkName: "backend-peserta" */ './beranda/QrisChart'
    // ),
    TahapanSelector: () =>
    import(
    /* webpackChunkName: "backend-peserta" */ '../parts/modals/TahapanSelectorNew'
    ),
    PendaftaranForm: () =>
    import(/* webpackChunkName: "backend-peserta" */ './PendaftaranForm'),
    History: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/History'),
    SliderProduct: () =>
    import(
    /* webpackChunkName: "backend-peserta" */ './beranda/SliderProduct'
    ),
    EventForYou: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/EventForYou'),
    MiniProfile: () =>
    import(/* webpackChunkName: "backend-peserta" */ '../parts/MiniProfile'),
    modalUmkmHijau: () =>
    import(/* webpackChunkName: "backend-peserta" */ './beranda/_modalUmkmHijau'),
    carousel,
    'v-otp-input': OtpInput,
    Countdown
  },
  data() {
    return {
      usaha:[],
      restu:[],
      model: {
        username: this.$app.user.username,
        ponsel: null,
        email : null,
        type_otp : 'reaktivasi'
      },
      ibnu:{
        photo: null,
        nama_bank: null,
        nomor_rekening: null,
        nama_pemilik: null,
        cabang_rek: null
      },
      isCameraOpen: false,
      isPhotoTaken: false,
      isShotPhoto: false,
      isLoading: false,
      link: '#',
      // start camera

      // end camera
      Opt:[
      { value: true, text: 'Ya' },
      { value: false, text: 'Tidak' }
      ],
      // showFormQris:false,
      popUpOTP: false,
      showFormReaktivasi: false,
      showFormUmkmHijau: false,
      // showFormReaktivasiEmail: false,
      showForm: true,
      // showFormEmail: true,
      showConfirm: false,
      showConfirmManual: false,
      showOTP: false,
      loadingSubmitReaktivasi: false,
      // loadingSubmitReaktivasiEmail: false,
      countDownOver: false,
      end: null,
      loadingIndikator: false,
      showPendaftaranForm: false,
      loadingAdmin: false,
      contacts: [],
      heightProfil: 860,
      filters: [],
      selectedFilter: [],
      showInformation: false,
      classifications: [],
      carouselSettings: {
        autoplay: false,
        loop: false,
        nav: false,
        dots: false,
        responsive: {
          0: {
            items: 1,
            nav: true
          },
          600: {
            items: 1,
            nav: true
          },
          1000: {
            items: 1,
            nav: true
          }
        }
      },
      titleShowPendamping: 'Pendamping',
      showPendamping: false,
      kecamatanWilayahPendamping: null
    }
  },
  computed: {
    ...pesertaStore.mapState({
      pksLatest: 'kelompokSasaranTerakhir',
      loadingPKSLatest: 'loadingKelompokSasaranTerakhir',
      klasifikasi: 'klasifikasi',
      loadingKlasifikasi: 'loadingKlasifikasi'
    }),
    namaSkpd() {
      return _.get(this.$app, 'user.profil.skpd.nama')
    },
    gender() {
      return _.get(this.$app, 'user.profil.jenis_kelamin') == 2
      ? 'male'
      : 'female'
    },
    pesertaTahapans: function() {
      moment.locale('en')
      if (this.pksLatest === null) return []
      let items = this.pksLatest.peserta_tahapan.map(item => {
        return {
          id: item.tahapan_id,
          urutan: item.tahapan.urutan,
          label: item.tahapan.nama,
          title: item.tahapan.urutan,
          selesai: item.selesai ? item.selesai : null,
          active: item.active,
          tgl_validasi: item.tgl_validasi,
          tgl_verifikasi: item.tgl_verifikasi
        }
      })

      return items
    },
    namaKelompokSasaran: function() {
      //hanya peserta tahapan yang sudah selesai (active false)
      return _.get(this.pksLatest, 'kelompok_sasaran.nama')
    },
    tahapanNow() {
      //ambil tahapan saat ini
      if (_.get(this.pksLatest, 'urutan_tahapan', 0)) {
        return _.get(this.pksLatest, 'urutan_tahapan', 0)
      }
      return null
    },
    hasPendamping() {
      //cek apakah punya pendamping
      if (this.pksLatest === null) return false
      return _.get(this.pksLatest, 'pendamping') ? true : false
    },
    allTahapan() {
      if (this.pksLatest === null) return []
      // except 1
      let tahapan = _.omit(this.pksLatest.kelompok_sasaran.tahapans, [0])
      var merged = _.merge(
      _.keyBy(tahapan, 'urutan'),
      _.keyBy(this.pesertaTahapans, 'urutan')
      )
      let except = _.omit(merged, [1])

      let items = _.values(except).map(item => {
        return {
          id: item.id,
          urutan: item.urutan,
          nama: item.nama,
          label: item.nama,
          title: item.urutan,
          selesai: item.selesai,
          active: item.active,
          tgl_validasi: item.tgl_validasi,
          tgl_verifikasi: item.tgl_verifikasi
        }
      })

      return items
    },
    isMobile() {
      if (this.$mq == 'tablet' || this.$mq == 'mobile') {
        return true
      }
      return false
    }
  },
  watch: {
    selectedFilter(newVal) {
      this.startFilterIndikator()
    }
  },
  mounted() {
    this.cekNikKhusus()
  },
  async created() {
    this.getFilters()
    if (this.pksLatest == null) await this.getPKSLatest()
    //this.FormQris()
    this.checkReaktivasi()
    //this.cekUsaha()
    if (_.isEmpty(this.pksLatest)) {
      this.showPendaftaranForm = false

      // vm.$router.push('/peserta/reaktivasi')
    }
    // this.cekPendamping()

    await this.getWilayahPendamping()

    if (this.pksLatest) this.getAdminSkpd()
    if (!_.isEmpty(this.pksLatest)) {
      this.getKlasifikasi(_.get(this.$app, 'user.profil.slug_path'))
      this.getAllClasifications()
    }

    // if(this.pksLatest.dummyReaktivasi){
      //   vm.$router.push('/peserta/reaktivasi')
      // }
    },
    methods: {
      ...pesertaStore.mapActions({
        getPKSLatest: 'queryKelompokSasaranTerakhir',
        getProfilUsaha: 'queryProfilUsaha',
        getProdukUsaha: 'queryProdukUsaha',
        getSeriesOmset: 'querySeriesOmset',
        getSeriesAset: 'querySeriesAset',
        getSeriesTenagaKerja: 'querySeriesTenagaKerja',
        getKlasifikasi: 'queryKlasifikasi'
      }),
      toggleCamera() {
        //alert(this.isCameraOpen)

        if (this.isCameraOpen) {
          this.isCameraOpen = false
          this.isPhotoTaken = false
          this.isShotPhoto = false
          this.stopCameraStream()
        } else {
          this.isCameraOpen = true
          this.createCameraElement()
        }
      },

      createCameraElement() {
        this.isLoading = true

        const constraints = (window.constraints = {
          audio: false,
          video: true,
        })

        navigator.mediaDevices.getUserMedia(constraints)
        .then((stream) => {
          this.isLoading = false
          this.$refs.camera.srcObject = stream
        })
        .catch((error) => {
          this.isLoading = false
          alert("May the browser didn't support or there is some errors.")
        })
      },

      stopCameraStream() {
        let tracks = this.$refs.camera.srcObject.getTracks();

        tracks.forEach(track => {
          track.stop();
        });
      },



      takePhoto() {
        if (!this.isPhotoTaken) {
          this.isShotPhoto = true

          const FLASH_TIMEOUT = 50

          setTimeout(() => {
            this.isShotPhoto = false
          }, FLASH_TIMEOUT)
        }
        this.isPhotoTaken = !this.isPhotoTaken

        const context = this.$refs.canvas.getContext('2d')
        context.drawImage(this.$refs.camera, 0, 0, 450, 337.5)
        this.ibnu.photo = this.$refs.canvas.toDataURL('image/jpeg', 1.0)
      },


      clickShowPendamping() {
        this.showPendamping = !this.showPendamping
        this.titleShowPendamping = this.showPendamping
        ? 'Sembunyikan Pendamping'
        : 'Pendamping'
      },
      inputProfilUsaha() {
        //tampilkan dialog input profil usaha
      },
      reloadAll() {
        this.getPKSLatest()
        this.getProfilUsaha(_.get(this.$app, 'user.profil.slug_path'))
        this.getProdukUsaha({
          pks: this.pksLatest.slug_path,
          limit: 5
        })
        this.getSeriesOmset()
        this.getSeriesAset()
        this.getSeriesTenagaKerja()
        this.getAdminSkpd()
        this.getKlasifikasi(_.get(this.$app, 'user.profil.slug_path'))
      },
      getDesc(urutan) {
        if (urutan == 2) {
          return 'Ikut pelatihan. Buat kamu yang ingin menambah/melatih skill.'
        }
        if (urutan == 3) {
          return 'Buat kamu yang butuh pendampingan dengan para ahlinya silahkan mengikuti pendampingan yang tersedia.'
        }
        if (urutan == 4) {
          return 'Butuh Perizinan? Silahkan ajukan disini!'
        }
        if (urutan == 5) {
          return 'Bingung memasarkan produk kamu? Yuk pasarkan produk kamu disini.'
        }
        if (urutan == 6) {
          return 'Butuh info terkait dengan Pelaporan Keuangan? Cuss, langsung kesini.'
        }
        if (urutan == 7) {
          return 'Butuh modal? Yuk, ajukan modal disini sekarang juga'
        }
      },
      async cekNikKhusus() {
        let username = this.$app.user.username
        //console.log(username)
        if (
        username == '3171055109790002' ||
        username == '3172064801940003' ||
        username == '3171046101780002'
        )
        this.$app.swal({
          width: 500,
          imageUrl: '/assets/jakpreneur/nik-khusus.jpeg',
          imageWidth: 500,
          showCloseButton: true
        })
      },
      async getFilters() {
        let { data } = await this.$http.get(this.$app.route(`admin.filters`))

        this.filters = data
        let cy = _.filter(data, { cy: true }).map(v => v.value)
        this.selectedFilter = cy
      },
      startFilterIndikator() {
        this.onFilterIndikator('', () => {})
      },
      onFilterIndikator(search, loading) {
        this.loadingIndikator = true
        this.filterIndikator(loading, search, this)
      },
      filterIndikator: _.debounce((loading, search, vm) => {
        vm.loadingIndikator = false
      }, 400),
      async hapusKelompokSasaran() {
        //hapus peserta kelompok sasaran aktif
        let result = await this.$app.swal({
          title: 'Apakah Anda yakin?',
          text:
          'Setelah ganti harapan bergabung, anda harus melakukan pengisian ulang form pendaftaran dan menghapus form pendaftaran sebelumnya',
          type: 'warning',
          showCancelButton: true,
          cancelButtonText: 'Batal',
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Ya! Ganti.'
        })

        if (result.value) {
          try {
            let { data } = await this.$http.delete(
            this.$app.route('admin.peserta-profil.hapus_kelompok_sasaran', {
              kelompok_sasaran: this.pksLatest.slug_path
            })
            )
            this.$app.noty[data.status](data.message)
            if (data.status == 'success') {
              window.location.reload()
            } else {
              if (data.data == 'has_pendamping') {
                window.location.reload()
              }
            }
          } catch (e) {
            this.$app.error(e)
          }
        }
      },
      async getAdminSkpd() {
        this.loadingAdmin = true
        if (!this.pksLatest.peserta.skpd) {
          this.loadingAdmin = false
          return
        } else {
          try {
            let { data } = await this.$http.get(
            this.$app.route('api.kasatpel.getKasatpelSkpd'),
            {
              params: {
                skpd: this.pksLatest.peserta.skpd.kode,
                kecamatan_id: this.kecamatanWilayahPendamping
              }
            }
            )
            this.shuffleContact(data)
          } catch (error) {
            this.loadingAdmin = false
            this.$app.error(error)
          }
          this.loadingAdmin = false
        }
      },
      async getWilayahPendamping() {
        try {
          let { data } = await this.$http.get(
          this.$app.route('api.wilayah-pendamping.show'),
          { params: { user_id: this.$app.user.id } }
          )
          this.kecamatanWilayahPendamping = data ? data.kecamatan_id : null
        } catch (error) {
          this.$app.error(error)
        }
      },
      async shuffleContact(data) {
        // let group = _.groupBy(data, 'kode_skpd');
        // let shuffle = _.each(group, function (el) {
          //   // return el.sort((a, b) => [Math.floor(Math.random() * data.length)]);
          //   return el.sort((a, b) => Math.random() > .5 ? -1 : 1);
          // });
          let shuffle = data.sort((a, b) => (Math.random() > 0.5 ? -1 : 1))
          this.contacts = shuffle
        },
        async getAllClasifications() {
          let apiUrl = this.$app.route('admin.peserta-klasifikasi.all')
          this.loading = true

          let { data } = await this.$http.get(apiUrl)

          this.classifications = data.data
          this.loading = false
        },

        async checkReaktivasi() {
          let { data } = await this.$http.get(
            this.$app.route('api.kasatpel.getKasatpelSkpd'),
            {
              params: {
                skpd: this.pksLatest.peserta.skpd.kode,
                kecamatan_id: this.kecamatanWilayahPendamping
              }
            }
            )
          // this.shuffleContact()
          // console.log(this.shuffleContact)
          this.shuffleContact(data)

          // alert("aku disini")
          //////////////////////////////

          //Check Peserta Reaktivasi

          this.loading = true

          let modelData = {
            username: this.$app.user.username
          }

          let dataReaktivasi = await this.$http
          .post(this.$app.route('api.reaktivasi.check'), modelData)
          .catch(error => {
            this.$emit('onLogin', false)
            if (error.response && error.response.status === 422) {
              //validation failed
              this.$app.error(
              'Ada isian yang harus diperbaiki! ' + error.response.message
              )
            } else if (error.response.status === 419) {
              this.$app.error(
              'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
              )
            } else {
              this.$app.error(error)
            }
          })
          .finally(() => {
            this.loading = false
          })

          if (dataReaktivasi.data.reaktivasi == false) {
            let confirmReaktivasi = await this.$app.swal({
              html:
              '<h5>Anda Belum Melakukan Reaktivasi, silahkan lakukan Reaktivasi dengan klik tombol dibawah ini </h5>',
              width: 500,
              imageUrl: '/assets/jakpreneur/question.svg',
              imageWidth: 110,
              showCloseButton: false,
              showCancelButton: false,
              confirmButtonText: 'Reaktivasi',
              confirmButtonColor: '#8dc659',
              allowOutsideClick: false
            })

            if (confirmReaktivasi.value) {
              this.loading = false
              // this.showFormReaktivasi = true
              this.showFormReaktivasi = true
            }
          } else if (dataReaktivasi.data.reaktivasi == true) {
            if (dataReaktivasi.data.data.form_reaktivasi == '1') {
              if (dataReaktivasi.data.data.is_register == '0') {
                let result = await this.$app.swal({
                  title: 'Peringatan',
                  text:
                  'Akun anda Belum mengisi form reaktivasi, silahkan lakukan pengisian data form reaktivasi dengan klik tombol dibawah ini',
                  type: 'warning',
                  showCancelButton: false,
                  confirmButtonColor: '#39d2dd',
                  confirmButtonText: 'Form Reaktivasi',
                  allowOutsideClick: false
                })

                if (result) {
                  this.$router.push('/peserta/reaktivasi')
                }
              } else {
                if (!_.isEmpty(this.pksLatest)) {
                  if (this.pksLatest.peserta.is_have_usaha) {
                    this.$router.push('/peserta/reaktivasi-form')
                  } else {
                    this.$router.push('/peserta/reaktivasi')
                  }
                }
                // this.$router.push('/peserta/reaktivasi')
                // this.$router.push('/peserta/reaktivasi-form')
              }
            }else{
              let umkmHijau = await this.$http
              .get(this.$app.route('admin.getExist.umkm-hijau'), modelData)
              .catch(error => {
                this.$emit('onLogin', false)
                if (error.response && error.response.status === 422) {
                  //validation failed
                  this.$app.error(
                  'Ada isian yang harus diperbaiki! ' + error.response.message
                  )
                } else if (error.response.status === 419) {
                  this.$app.error(
                  'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
                  )
                } else {
                  this.$app.error(error)
                }
              })
              .finally(() => {
                this.loading = false
              })
              if (umkmHijau.data.valid == false) {
                let result = await this.$app.swal({
                  title: 'Daftarkan Usaha Anda Sebagai UMKM Hijau',
                  text:
                  'Lengkapi Form Berikut',
                  type: 'question',
                  showCancelButton: false,
                  confirmButtonColor: '#03C988',
                  confirmButtonText: 'Form UMKM Hijau',
                  allowOutsideClick: true
                })
                if (result) {
                  this.showFormUmkmHijau = true
                }
              } else {
                if (this.pksLatest.pendamping == null) {
                  let result = await this.$app.swal({
                    title: 'Peringatan',
                    text:
                    'Akun anda Belum memiliki pendamping, silahkan hubungi kasatpel di nomor ini ' + this.contacts[0]['ponsel'],
                    type: 'info',
                    showCancelButton: false,
                    confirmButtonColor: '#cd201f',
                    confirmButtonText: 'OKE',
                    allowOutsideClick: true
                  })


                }
              }
            }

          }
        },

        async onSubmitReaktivasi(e) {
          try {
            // validasi
            let isValid = await this.$validator.validateAll()
            if (!isValid) return false

            this.loadingSubmitReaktivasi = true
            //Check Data
            const response = await this.$http.get(
            this.$app.route('api.reaktivasi.check.data', {
              username: this.model.username,
              ponsel: this.model.ponsel
            })
            )

            if (response.data.valid == false) {
              await this.$app.swal({
                title: 'Mohon maaf',
                text:
                'Nomor Whatsapp sudah digunakan verifikasi oleh pengguna lain',
                type: 'error'
              })
              this.loadingSubmitReaktivasi = false
            } else {
              // update data
              let dataReaktivasi = await this.$http
              .post(this.$app.route('api.reaktivasi.update'), this.model)
              .catch(error => {})
              .finally(() => {})
              this.showForm = false
              // this.showConfirm = true
              this.showConfirmManual = true
              this.loadingSubmitReaktivasi = false
            }
          } catch (error) {
            this.$app.error(error)
          }
        },

        async onSendOTP(e) {
          let vm = this
          this.loading = true
          this.GenerateOTP(false)
          this.popUpOTP = true
          this.reportClickOtp()
        },

        //no send otp
        async onSendDashboard(e) {
          let vm = this
          this.loading = true
          this.showConfirmManual = false
          window.location.reload()
        },

        async reportClickOtp(e) {
          try {
            let modelData = {
              nik: this.model.username,
              ponsel: this.model.ponsel,
              type : this.model.type_otp
            }

            let { data } = await this.$http
            .post(this.$app.route('api.click.whatsapp-otp'), modelData)
            .catch(error => {})
            .finally(() => {})
          } catch (error) {
            this.$app.error(error)
          }
        },
        // otp email
        // async onSubmitReaktivasiEmail(e) {
          //   try {
            //     // validasi
            //     let isValid = await this.$validator.validateAll()
            //     if (!isValid) return false

            //     this.loadingSubmitReaktivasiEmail = true
            //     //Check Data
            //     const response = await this.$http.get(
            //       this.$app.route('api.reaktivasi-email.check.data', {
              //         username: this.model.username,
              //         ponsel: this.model.ponsel,
              //         email: this.model.email
              //       })
              //     )

              //     if (response.data.valid == false) {
                //       await this.$app.swal({
                  //         title: 'Mohon maaf',
                  //         text:
                  //           'Alamat Email sudah digunakan verifikasi oleh pengguna lain',
                  //         type: 'error'
                  //       })
                  //       this.loadingSubmitReaktivasiEmail = false
                  //     } else {
                    //       // update data
                    //       let dataReaktivasi = await this.$http
                    //         .post(this.$app.route('api.reaktivasi-email.update'), this.model)
                    //         .catch(error => {})
                    //         .finally(() => {})
                    //       this.showFormEmail = false
                    //       this.onSendOTPEmail()
                    //       this.loadingSubmitReaktivasiEmail = false
                    //     }
                    //   } catch (error) {
                      //     this.onSendOTPEmail()
                      //     this.$app.error(error)
                      //   }
                      // },

                      // async onClickEmail(e) {
                        //   let vm = this
                        //   this.loading = true
                        //   vm.showFormReaktivasiEmail = true
                        // },

                        // async onSendOTPEmail(e) {
                          //   let vm = this
                          //   this.loading = true
                          //   this.GenerateOTPEmail(true)
                          //   this.popUpOTPEmail = true
                          // },

                          // async GenerateOTPEmail(resend) {
                            //   this.countDownOver = false
                            //   this.end = new Date(new Date().getTime() + 3 * 60 * 1000)
                            //   let modelData = { resend: resend, ponsel: this.model.ponsel, email: this.model.email }

                            //   let { data } = await this.$http
                            //     .post(this.$app.route('api.otp.email'), modelData)
                            //     .catch(error => {
                              //       if (error.response && error.response.status === 422) {
                                //         //validation failed
                                //         vm.$app.error(
                                //           'Ada isian yang harus diperbaiki! ' + error.response.message
                                //         )
                                //       } else if (error.response.status === 419) {
                                  //         vm.$app.error(
                                  //           'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
                                  //         )
                                  //       } else {
                                    //         vm.$app.error(error)
                                    //       }
                                    //     })
                                    //     .finally(() => {})
                                    // },
                                    // end

                                    //Resend OTP

                                    resendOTP() {
                                      this.reportClickOtp()
                                      this.GenerateOTP(true)
                                      this.countDownOver = false
                                    },

                                    //Generate OTP
                                    async GenerateOTP(resend) {
                                      this.countDownOver = false
                                      this.end = new Date(new Date().getTime() + 5 * 60 * 1000)
                                      let modelData = { resend: resend, ponsel: this.model.ponsel }

                                      let { data } = await this.$http
                                      .post(this.$app.route('api.otp.whatsapp'), modelData)
                                      .catch(error => {
                                        if (error.response && error.response.status === 422) {
                                          //validation failed
                                          vm.$app.error(
                                          'Ada isian yang harus diperbaiki! ' + error.response.message
                                          )
                                        } else if (error.response.status === 419) {
                                          vm.$app.error(
                                          'Session Expire! Coba Refresh Kembali Halaman Web Ini.'
                                          )
                                        } else {
                                          vm.$app.error(error)
                                        }
                                      })
                                      .finally(() => {})
                                    },

                                    async handleOnComplete(value) {
                                      const response = await this.$http.get(
                                      this.$app.route('api.otp.verify.whatsappLogin', {
                                        nik: this.model.username,
                                        ponsel: this.model.ponsel,
                                        token: value
                                      })
                                      )

                                      if (response.data.valid == 'success') {
                                        this.loading = false
                                        let result = await this.$app.swal({
                                          title: 'Terima Kasih',
                                          text: 'Selamat! Akun anda sudah berhasil terverifikasi.',
                                          type: 'success',
                                          showCancelButton: false,
                                          confirmButtonColor: '#39d2dd',
                                          confirmButtonText: 'Oke',
                                          allowOutsideClick: false
                                        })

                                        if (result) {
                                          // await this.save()
                                          await this.UpdateUserData()

                                          if (response.data.data.form_reaktivasi == '1') {
                                            this.$router.push('/peserta/reaktivasi')
                                          } else {
                                            this.showFormReaktivasi = false
                                            this.popUpOTP = false
                                          }
                                        }

                                        this.loading = false
                                      } else if (response.data.valid == 'expired') {
                                        await this.$app.swal({
                                          title: 'Expired !',
                                          text: response.data.message,
                                          type: 'error'
                                        })

                                        await this.GenerateOTP(false)
                                      } else {
                                        // await this.loading = false

                                        await this.$app.swal({
                                          title: 'Invalid !',
                                          text: response.data.message,
                                          type: 'error'
                                        })
                                      }
                                    },
                                    handleOnChange(value) {
                                      // console.log('OTP changed: ', value);
                                    },

                                    handleClearInput() {
                                      this.$refs.otpInput.clearInput()
                                    },

                                    async CancelOTP(e) {
                                      this.popUpOTP = false
                                    },

                                    async handleLogout() {
                                      let result = await this.$app.swal({
                                        title: 'Apakah Anda yakin ingin Membatalkan?',
                                        type: 'warning',
                                        showCancelButton: true,
                                        cancelButtonText: 'Batal',
                                        confirmButtonColor: '#cd201f',
                                        confirmButtonText: 'Ya, Logout'
                                      })
                                      if (result.value) {
                                        return window.location.replace(this.$app.route('auth.admin.logout'))
                                      }
                                    },

                                    //Login
                                    async UpdateUserData() {
                                      try {
                                        let vm = this
                                        const response = await this.$http.get(
                                        this.$app.route('api.reaktivasi.update.data', {
                                          username: this.model.username,
                                          ponsel: this.model.ponsel
                                        })
                                        )
                                      } catch (error) {
                                        this.$app.error(error)
                                      }
                                    },
                                  }
                                }
                              </script>

                              <style lang="scss">
                              @import '@sass/backend/_variables.scss';
                              @import '@sass/backend/_breakpoint.scss';

                              .web-camera-container {
                                margin-top: 2rem;
                                margin-bottom: 2rem;
                                padding: 2rem;
                                display: flex;
                                flex-direction: column;
                                justify-content: center;
                                align-items: center;
                                border: 1px solid #ccc;
                                border-radius: 4px;
                                width: 430px;


                                .camera-button {
                                  margin-bottom: 2rem;
                                }

                                .camera-box {
                                  .camera-shutter {
                                    opacity: 0;
                                    width: 425px;
                                    height: 337.5px;
                                    background-color: #fff;
                                    position: absolute;

                                    &.flash {
                                      opacity: 1;
                                    }
                                  }
                                }

                                .camera-shoot {
                                  margin: 1rem 0;

                                  button {
                                    height: 60px;
                                    width: 60px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    border-radius: 100%;

                                    img {
                                      height: 35px;
                                      object-fit: cover;
                                    }
                                  }
                                }

                                .camera-loading {
                                  overflow: hidden;
                                  height: 100%;
                                  position: absolute;
                                  width: 100%;
                                  min-height: 150px;
                                  margin: 3rem 0 0 -1.2rem;

                                  ul {
                                    height: 100%;
                                    position: absolute;
                                    width: 100%;
                                    z-index: 999999;
                                    margin: 0;
                                  }

                                  .loader-circle {
                                    display: block;
                                    height: 14px;
                                    margin: 0 auto;
                                    top: 50%;
                                    left: 100%;
                                    transform: translateY(-50%);
                                    transform: translateX(-50%);
                                    position: absolute;
                                    width: 100%;
                                    padding: 0;

                                    li {
                                      display: block;
                                      float: left;
                                      width: 10px;
                                      height: 10px;
                                      line-height: 10px;
                                      padding: 0;
                                      position: relative;
                                      margin: 0 0 0 4px;
                                      background: #999;
                                      animation: preload 1s infinite;
                                      top: -50%;
                                      border-radius: 100%;

                                      &:nth-child(2) {
                                        animation-delay: .2s;
                                      }

                                      &:nth-child(3) {
                                        animation-delay: .4s;
                                      }
                                    }
                                  }
                                }

                                @keyframes preload {
                                  0% {
                                    opacity: 1
                                  }
                                  50% {
                                    opacity: .4
                                  }
                                  100% {
                                    opacity: 1
                                  }
                                }
                              }

                              #modal-pendaftaran-peserta {
                                .v-select .dropdown-toggle {
                                  border: 1px solid rgba(0, 40, 100, 0.12);
                                  border-radius: 3px;
                                  line-height: 1.5;
                                }

                                .modal-header {
                                  border-bottom: none !important;
                                }

                                .modal-content {
                                  .button-action {
                                    position: absolute;
                                    right: 30px;
                                    top: 30px;
                                    z-index: 99;

                                    @include for-size(phone-only) {
                                      // display: block;
                                      // padding-bottom: 2px !important;
                                    }
                                  }

                                  border: none !important;
                                }

                                .modal-body {
                                  padding: 0;
                                  .card {
                                    box-shadow: none;

                                    .card-footer {
                                      border-top: none;
                                    }
                                  }
                                }
                              }

                              .greeting {
                                margin-top: 0rem;

                                @include for-size(phone-only) {
                                  margin-top: 5px !important;
                                  padding-bottom: 2px !important;
                                }
                                .card {
                                  min-height: 133px;
                                  margin-bottom: 2px;
                                  @include for-size(phone-only) {
                                    margin-top: 2px !important;
                                    margin-bottom: 2px !important;
                                  }
                                }
                                .card-body {
                                  padding: 0.5rem;
                                }
                                .pendamping {
                                  &--namentitle {
                                    .name {
                                      font-size: 1rem;
                                      font-weight: 600;
                                    }
                                    .title {
                                      padding: 0.3rem 0.8rem;
                                      font-size: 0.7rem;
                                      font-weight: 500;
                                      color: var(--secondary);
                                      background: rgba($color: #767676, $alpha: 0.1);
                                    }
                                    .name-skpd {
                                      font-size: 1.2rem;
                                      font-weight: bold;
                                    }
                                  }
                                  .ponsel-skpd {
                                    font-size: 1rem;
                                  }
                                }
                                .maskot {
                                  width: 165px;
                                  margin-right: 1rem;
                                  .maskot-female {
                                    background-image: url('/assets/jakpreneur/maskot-female.png');
                                    background-repeat: no-repeat;
                                    background-size: 140px auto;
                                    width: 140px;
                                    height: 140px;
                                    position: absolute;
                                    bottom: -7px;
                                    transform: scale(0.9);

                                    @include for-size(phone-only) {
                                      // display: none;
                                      width: 190px;
                                      // height: 100%;
                                      position: relative;
                                      bottom: 0;
                                    }
                                  }

                                  .maskot-male {
                                    background-image: url('/assets/jakpreneur/maskot-male.png');
                                    background-repeat: no-repeat;
                                    background-size: 140px auto;
                                    width: 140px;
                                    height: 140px;
                                    position: absolute;
                                    bottom: -6px;
                                    transform: scale(0.9);
                                    @include for-size(phone-only) {
                                      // display: none;
                                      width: 190px;
                                      // height: 100%;
                                      position: relative;
                                      bottom: 0;
                                    }
                                  }
                                }

                                .info-skpd {
                                  padding: 0.3rem 0;
                                  min-height: 100px;

                                  @include for-size(phone-only) {
                                    padding: 0.5rem;
                                    padding-left: 0.5rem !important;
                                  }

                                  h6 {
                                    @include for-size(phone-only) {
                                      font-size: 0.7rem;
                                    }
                                  }
                                  h5 {
                                    @include for-size(phone-only) {
                                      font-size: 0.8rem;
                                    }
                                  }
                                  h3 {
                                    @include for-size(phone-only) {
                                      font-size: 1.1rem;
                                    }
                                  }
                                }
                              }

                              .beranda {
                                &.mt-50 {
                                  margin-top: 50px;
                                }
                                #info-umum {
                                  .nav-pills .nav-link {
                                    padding: 0.3rem 0.8rem;
                                    font-size: 0.85rem;
                                  }
                                  .nav-pills .nav-link.active,
                                  .nav-pills .show > .nav-link {
                                    color: white;
                                    background-color: $brand-color;
                                    border-radius: 10px !important;
                                    margin: 0 2px;
                                  }
                                  // background-color: rgba($color: #fff, $alpha: .2) !important;
                                  .tabs {
                                    .tab-actions {
                                      float: right;
                                      max-width: 65%;
                                      .filter {
                                        font-size: 0.8rem;
                                        background: rgba(233, 237, 242, 0.4);
                                        padding: 14px;
                                        padding-bottom: 12px;
                                        border-radius: $radius;
                                        margin-bottom: 10px;
                                        box-shadow: $box-shadow-hover-sm;

                                        .custom-checkbox {
                                          min-width: 55px;
                                          margin-right: 0.6rem;
                                        }
                                      }
                                    }
                                    .nav-tabs {
                                      border-bottom: none;
                                      background-color: rgba(#e9edf2, 0.4);
                                      margin-bottom: 15px;
                                      padding: 5px 8px;
                                      border-radius: $radius;
                                      transition: all 0.3s ease-in;
                                      justify-content: left;

                                      @include for-size(phone-only) {
                                        position: relative;
                                        z-index: 2;
                                        height: 3rem;
                                        overflow-y: hidden;
                                        display: flex;
                                        flex-wrap: nowrap;
                                        justify-content: flex-start;
                                      }
                                      // .nav-item {
                                        //   @include for-size(phone-only) {
                                          //     width: 135px;
                                          //   }
                                          // }

                                          .nav-link {
                                            color: rgb(73, 80, 87);
                                            transition: all 0.3s ease-in;
                                            border-radius: $radius;
                                            margin: 5px 5px;
                                            font-weight: 500;
                                            font-size: 0.85rem;
                                            // border: 2px solid $brand-color;

                                            @include for-size(phone-only) {
                                              padding: 0.4rem 0.5rem;
                                              white-space: nowrap;
                                            }

                                            &:hover {
                                              border-color: transparent;
                                              color: $brand-color;
                                              background-color: $white;
                                              box-shadow: $box-shadow-hover-sm;
                                              background-color: rgba(#e9edf2, 0.3);
                                            }
                                            &.active {
                                              background-color: lighten($brand-color, 2%);
                                              color: var(--white);
                                              border-color: transparent;
                                              box-shadow: $box-shadow-smooth-sm;
                                            }
                                          }
                                        }
                                        .tab-content {
                                          align-items: center;
                                          justify-content: center;
                                          min-height: 225px;
                                          border: none;
                                          border-radius: $radius;

                                          .tab-pane {
                                            padding-left: 0;
                                            padding-right: 0;
                                          }

                                          .btn-tambah-profil {
                                            top: 33px;
                                            position: absolute;
                                            right: 25px;
                                            color: $brand-color;
                                            border-color: transparent;
                                            box-shadow: $box-shadow-hover-sm;
                                            transform: scale(1.15);
                                            transition: all 0.3s ease-in;

                                            &:hover {
                                              transform: scale(0.98);
                                              // box-shadow: $box-shadow-hover-sm;
                                              background-color: rgba(#e9edf2, 0.5);
                                            }
                                          }
                                        }
                                      }

                                      .btn-rounded-color {
                                        background: $brand-color;
                                        border: none;
                                        padding: 7px 10px;
                                        box-shadow: $box-shadow-smooth-sm;
                                        transition: all 0.3s ease-in;
                                        transform: scale(0.98);
                                        color: var(--white);

                                        &:hover {
                                          background: lighten($brand-color, 3%);
                                          border: none;
                                          box-shadow: $box-shadow-hover-sm;
                                          transform: scale(0.96);
                                        }
                                        &:focus {
                                          box-shadow: none;
                                        }

                                        &.small {
                                          padding: 5px 8px;
                                          font-size: 0.65rem;
                                          min-width: 122px;
                                        }
                                      }

                                      .tabs-tahapan {
                                        .tab-content {
                                          background-color: transparent;
                                          @include for-size(phone-only) {
                                            margin-top: 2px !important;
                                          }

                                          .tab-pane {
                                            padding: 0;
                                          }
                                        }

                                        // .nav-pills{
                                          //   // background-color: transparent;
                                          // }
                                        }
                                        .img-avatar {
                                          box-shadow: $box-shadow-smooth-sm;
                                        }

                                        .card {
                                          .card-body {
                                            @include for-size(phone-only) {
                                              padding: 1.8rem !important;
                                              figure {
                                                transform: scale(0.97);
                                              }
                                            }
                                          }
                                        }

                                        .row-klasifikasi {
                                          @include for-size(phone-only) {
                                            margin-right: 0;
                                            margin-left: 0;

                                            > .col,
                                            > [class*='col-'] {
                                              padding-right: 0;
                                              padding-left: 0;
                                            }
                                          }

                                          .last-info {
                                            @include for-size(phone-only) {
                                              height: auto;
                                            }
                                          }
                                        }
                                      }

                                      .last-info {
                                        text-align: center;
                                        color: $white;
                                        padding: 1rem;
                                        border-radius: $radius;
                                        z-index: 9;
                                        height: 130px;
                                        box-shadow: $box-shadow-md;
                                        transition: all 0.2s ease-in;
                                        background: #36d1dc; /* fallback for old browsers */
                                        // background: -webkit-linear-gradient(to top, #5B86E5, #36D1DC);  /* Chrome 10-25, Safari 5.1-6 */
                                        // background: linear-gradient(to top, #5B86E5, #36D1DC); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */

                                        &:hover {
                                          box-shadow: $box-shadow-hover-md;
                                        }

                                        &.klasifikasi {
                                          position: relative;
                                          z-index: 1;
                                          overflow: hidden; /*if you want to crop the image*/

                                          &::before {
                                            content: url('/assets/jakpreneur/bg-flow.png');
                                            z-index: -1;
                                            position: absolute;
                                            left: 12.5%;
                                            top: -75px;
                                            opacity: 0.3;
                                            transform: scale(0.7);
                                          }

                                          .progress-desc {
                                            font-size: 0.65rem;
                                          }

                                          .help-btn {
                                            transform: scale(1.2);
                                            transition: all 0.2s ease-in;
                                            margin-top: -1.8rem;
                                            &:hover {
                                              cursor: pointer;
                                              transform: scale(1);
                                            }
                                          }

                                          $colors: (
                                          'klasifikasi-1': #36d1dc,
                                          'klasifikasi-2': #00b09b,
                                          'klasifikasi-3': #f7b733,
                                          'klasifikasi-4': lighten(#777e87, 10%),
                                          'klasifikasi-5': #777e87
                                          );
                                          @each $order, $color in $colors {
                                            &.#{$order} {
                                              background-color: $color;
                                            }
                                          }

                                          .pendamping-show-btn {
                                            font-size: 0.6rem;
                                            font-weight: 600;
                                            padding: 4px 8px;
                                            border-radius: 8px;
                                            color: #fff;
                                            border: 1px solid #fff;
                                            background: rgba($color: #fff, $alpha: 0);
                                          }

                                          .pendamping {
                                            .intitle {
                                              font-size: 0.6rem;
                                            }
                                            &--namentitle {
                                              .name {
                                                font-size: 1rem;
                                                font-weight: 600;
                                              }
                                              .title {
                                                padding: 0.3rem 0.8rem;
                                                font-size: 0.7rem;
                                                font-weight: 500;
                                                color: var(--secondary);
                                                background: rgba($color: #767676, $alpha: 0.1);
                                              }
                                              .name-skpd {
                                                font-size: 1.2rem;
                                                font-weight: bold;
                                              }
                                            }
                                            .ponsel-skpd {
                                              font-size: 1rem;
                                            }
                                          }
                                        }
                                      }

                                      .tahapan-all {
                                        zoom: 0.85;
                                        .tahapan-item {
                                          width: 33%;
                                          //shared style
                                          %item-title {
                                            border-radius: $radius;
                                            padding: 0.4rem;
                                            font-size: 0.75rem;
                                            font-weight: 600;
                                            background-color: #fff;
                                            height: 55px;
                                          }
                                          .item {
                                            padding: 1.2rem;
                                            margin: 15px;
                                            // height:175px;
                                            // border: 1px solid #000;
                                            border-radius: $radius;
                                            text-align: center;
                                            background-color: rgba(#fff, 1);
                                            box-shadow: $box-shadow-smooth-md;
                                            transition: all 0.3s ease-in;

                                            .item-title {
                                              @extend %item-title;
                                              font-size: 1.1rem;
                                              color: $brand-color;
                                            }

                                            &.can-hover {
                                              &:hover {
                                                cursor: pointer;
                                                box-shadow: $box-shadow-hover-sm;
                                                transform: scale(0.99);
                                              }
                                            }

                                            &--history {
                                              padding: 1.2rem;
                                              margin: 10px 10px 30px 10px;
                                              border-radius: $radius;
                                              text-align: center;
                                              background-color: rgba(#fff, 1);
                                              box-shadow: $box-shadow-hover-lg;
                                              // height:145px !important;
                                              transition: all 0.3s ease-in;

                                              &:hover {
                                                cursor: pointer;
                                                transform: scale(0.97);
                                              }

                                              .item-title {
                                                @extend %item-title;
                                                font-size: 0.88rem;
                                                box-shadow: $box-shadow-smooth-lg;
                                              }
                                            }

                                            .status-tahapan {
                                              padding: 0.4rem;
                                            }
                                          }
                                        }
                                      }
                                      //asdasd
                                      .all-tahapan {
                                        position: relative;
                                        top: -20px;

                                        .tabs {
                                          .nav-tabs {
                                            border-bottom: none;
                                            background-color: rgba(#e9edf2, 0.5);
                                            padding: 0 5px;
                                            border-radius: $radius;
                                            transition: all 0.3s ease-in;

                                            .nav-link {
                                              color: rgb(73, 80, 87);
                                              transition: all 0.3s ease-in;
                                              border-radius: $radius;
                                              margin: 10px 5px;
                                              font-weight: 500;

                                              &:hover {
                                                border-color: transparent;
                                                color: $brand-color;
                                                background-color: $white;
                                                box-shadow: $box-shadow-hover-sm;
                                              }
                                              &.active {
                                                color: $brand-color;
                                                border-color: $white;
                                                box-shadow: $box-shadow-smooth-sm;
                                              }
                                            }
                                          }
                                          .tab-content {
                                            border: none;
                                            border-radius: $radius;

                                            .tahapan-item {
                                              border-radius: $radius;
                                              margin: 0.7rem 0;
                                              background-color: rgba(#5b86e5, 0.1);
                                              color: #5b86e5;
                                              // box-shadow: $box-shadow-hover-sm;
                                              padding: 0.8rem;
                                            }
                                          }
                                        }
                                      }
                                    }

                                    .beranda-mobile {
                                      color: rgb(49, 38, 81);
                                      #info-umum {
                                        position: relative;
                                        .filter-icon {
                                          position: absolute;
                                          top: 25px;
                                          padding: 3px 8px;
                                          right: 25px;
                                          background: rgb(230, 228, 230);
                                          color: rgb(49, 38, 81);
                                          border-radius: $radius;
                                          transition: all 0.3s ease-in;

                                          &:not(.collapsed) {
                                            background: rgb(49, 38, 81);
                                            color: rgb(230, 228, 230);
                                          }
                                        }
                                        .tabs {
                                          .nav {
                                            margin-bottom: 15px;
                                            .nav-item {
                                              font-size: 0.8rem;
                                              // font-weight: 600;
                                              position: relative;
                                              .nav-link {
                                                color: var(--secondary);
                                                padding: 0.3rem 0.6rem;
                                                transition: all 0.3s ease-in;
                                                border-radius: $radius;
                                                margin-right: 10px;
                                                background-color: rgb(230, 228, 230);

                                                &.active {
                                                  color: rgb(230, 228, 230);
                                                  transition: all 0.3s ease-in;
                                                  background-color: rgb(49, 38, 81);
                                                }
                                              }
                                            }
                                          }
                                          .tab-content {
                                            border: none;

                                            .filter {
                                              font-size: 0.8rem;
                                              background: rgba(233, 237, 242, 0.4);
                                              padding: 14px;
                                              padding-bottom: 12px;
                                              border-radius: $radius;
                                              margin-bottom: 10px;

                                              .custom-checkbox {
                                                min-width: 55px;
                                                margin-right: 0.6rem;
                                              }
                                            }
                                            .tab-pane {
                                              padding: 0;
                                            }
                                          }
                                        }
                                      }
                                    }

                                    // info slider
                                    .card-classification {
                                      background-color: transparent;
                                      box-shadow: none;

                                      &:hover {
                                        cursor: pointer;
                                      }

                                      .inner {
                                        box-shadow: $box-shadow-lg;
                                        border-radius: 0.5rem;
                                        padding: 35px;
                                        color: #fff;
                                        height: 180px;
                                        transition: all 0.2s ease-in;

                                        &:hover {
                                          transform: scale(0.99);
                                          box-shadow: $box-shadow-hover-lg;
                                        }

                                        &.image {
                                          position: relative;
                                          z-index: 1;
                                          overflow: hidden; /*if you want to crop the image*/

                                          &::before {
                                            content: url('/assets/jakpreneur/bg-flow.png');
                                            z-index: -1;
                                            position: absolute;
                                            left: 15px;
                                            top: 5px;
                                            opacity: 0.3;
                                          }

                                          .logo {
                                            background: #fff;
                                            width: 70px;
                                            height: 70px;
                                            float: right;
                                            bottom: 0;
                                            border-radius: 10px;
                                            box-shadow: $box-shadow-md;

                                            .image {
                                              background: url('/assets/jakpreneur/logo-jakpreneur-box.png');
                                              background-size: 70px;
                                              width: 70px;
                                              height: 70px;
                                            }
                                          }
                                        }

                                        $colors: (
                                        'classification-1': #36d1dc,
                                        'classification-2': #00b09b,
                                        'classification-3': #f7b733,
                                        'classification-4': #777e87
                                        );
                                        @each $order, $color in $colors {
                                          &.#{$order} {
                                            background-color: $color;
                                          }
                                        }
                                      }

                                      $images: (
                                      'image-1': 'revenue1.svg',
                                      'image-2': 'revenue2.svg',
                                      'image-3': 'revenue3.svg'
                                      );

                                      .image-classification {
                                        @each $order, $image in $images {
                                          &.#{$order} {
                                            position: relative;
                                            z-index: 1;

                                            &::before {
                                              content: url('/assets/jakpreneur/illustration/#{$image}');
                                              z-index: -1;
                                              position: absolute;
                                              right: 15px;
                                              top: -30px;
                                              transform: scale(0.6);
                                            }
                                          }
                                        }
                                      }
                                    }

                                    .slider-classification {
                                      .owl-stage {
                                        min-width: 10317px;
                                      }
                                      .owl-theme {
                                        padding: 10px;
                                        &:hover {
                                          .owl-nav {
                                            .owl-prev,
                                            .owl-next {
                                              opacity: 1 !important;
                                            }
                                          }
                                        }
                                        .owl-dots {
                                          position: absolute;
                                          left: 21%;
                                          bottom: 8px;

                                          .owl-dot {
                                            span {
                                              border-radius: 0.1rem;
                                              width: 20px;
                                              height: 4px;
                                              margin: 4px 5px;
                                              background: rgba(255, 255, 255, 0.6);
                                            }
                                            &.active {
                                              span {
                                                background: rgba(255, 255, 255, 1);
                                              }
                                            }
                                          }
                                        }

                                        .owl-stage {
                                          .owl-item {
                                            border-radius: 0.5rem;
                                            overflow: hidden;
                                          }
                                        }

                                        .owl-nav {
                                          .owl-prev,
                                          .owl-next {
                                            &:hover {
                                              background-color: rgba(255, 255, 255, 1) !important;
                                            }
                                            width: 35px;
                                            height: 35px;
                                            position: absolute;
                                            top: 50%;
                                            transform: translateY(-50%);
                                            display: block !important;
                                            border-radius: 50%;
                                            color: #343a40 !important;
                                            opacity: 0;
                                            transition: all 0.25s ease 0s;
                                            box-shadow: rgba(49, 53, 59, 0.12) 0px 1px 6px 0px;
                                            padding: 0px !important;
                                            background-color: rgba(255, 255, 255, 0.8);
                                            background-image: url('/assets/jakpreneur/chevron-up.svg') !important;
                                            background-repeat: no-repeat !important;
                                            background-position: center center !important;
                                            background-size: 40px !important;
                                          }
                                          .owl-prev {
                                            left: -20px;
                                            transform: translateY(-50%) rotate(-90deg);
                                          }
                                          .owl-next {
                                            right: -20px;
                                            transform: translateY(-50%) rotate(90deg);
                                          }
                                          .owl-prev i,
                                          .owl-next i {
                                            transform: scale(2, 5);
                                            color: #ccc;
                                          }
                                        }
                                      }

                                      @media (max-width: 479px) {
                                        .slider-classification {
                                          min-height: unset !important;
                                        }
                                      }
                                      @media screen and (max-width: 990px) {
                                        .owl-theme {
                                          .owl-nav {
                                            position: absolute;
                                            top: 35%;
                                            display: none;
                                          }
                                          .owl-dots {
                                            top: 87%;
                                            left: 50%;
                                            transform: translate(-50%, -50%);
                                          }
                                        }
                                      }

                                      .info-klasifikasi-detail {
                                        padding: 1rem;
                                      }
                                    }

                                    .otp-input {
                                      width: 35px;
                                      height: 35px;
                                      padding: 5px;
                                      margin: 5px;
                                      font-size: 18px;
                                      border-radius: 2px;
                                      border: 1px solid rgba(0, 0, 0, 0.3);
                                      text-align: center;
                                      &.error {
                                        border: 1px solid red !important;
                                      }
                                    }
                                    .otp-input::-webkit-inner-spin-button,
                                    .otp-input::-webkit-outer-spin-button {
                                      -webkit-appearance: none;
                                      margin: 0;
                                    }
                                    .radio-warga {
                                      width: 100%;
                                      margin-top: 5px;
                                      margin-bottom: 5px;
                                      .custom-radio {
                                        display: inline-block;
                                        width: 50%;
                                        margin: 0;
                                        padding-left: 5px;
                                        border: 1px solid hsl(0, 0%, 100%);
                                        .custom-control-input {
                                          border: 1px solid hsl(0, 0%, 100%);
                                          display: none;
                                          &:not(:disabled) ~ label {
                                            cursor: pointer;
                                          }
                                          &:disabled ~ label {
                                            color: hsla(150, 5%, 75%, 1);
                                            border-color: hsla(150, 5%, 75%, 1);
                                            box-shadow: none;
                                            cursor: not-allowed;
                                          }

                                          &:checked {
                                            &+label {
                                              .radio-content {
                                                color: rgba(var(--brand-color),1);
                                                background: rgba(var(--brand-color), .07);

                                                .desc {
                                                  color: rgba(var(--brand-color), 1);
                                                }
                                                .circle {
                                                  background: rgba(var(--brand-color), 1);
                                                  i {
                                                    visibility:visible;
                                                  }
                                                }
                                              }
                                            }
                                          }
                                        }
                                        .custom-control-label {
                                          margin: 5px;
                                          width: 100%;
                                          .radio-content {
                                            position: relative;
                                            transition: all ease .3s;
                                            height: 100%;
                                            display: block;
                                            background: white;
                                            border-radius: 10px;
                                            padding: .7rem 1.5rem;
                                            text-align: center;
                                            box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
                                            text-align: left;
                                            font-size: .88rem;

                                            .desc {
                                              text-align: left;
                                              color: var(--dark);
                                              font-size: 1.1rem;
                                              font-weight: 600;
                                            }

                                            .circle {
                                              background: hsl(0, 0%, 93%);
                                              width: 22px;
                                              height: 22px;
                                              position: absolute;
                                              top: 10px;
                                              right: 10px;
                                              border-radius: 25px;
                                              text-align: center;

                                              i {
                                                visibility: hidden;
                                                color: var(--white);
                                                font-weight: 600;
                                                position: relative;
                                                top: 1.8px;
                                                @include for-size(phone-only) {
                                                  position: relative;
                                                  top: 2.6px;
                                                }
                                              }
                                            }
                                          }
                                          &::after, &::before {
                                            display: none;
                                          }
                                        }
                                      }
                                    }

                                    .custom-control-label {
                                      margin: 5px;
                                      width: 100%;
                                      .radio-content {
                                        position: relative;
                                        transition: all ease .3s;
                                        height: 100%;
                                        display: block;
                                        background: white;
                                        border-radius: 10px;
                                        padding: .7rem 1.5rem;
                                        text-align: center;
                                        box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
                                        text-align: left;
                                        font-size: .88rem;

                                        .desc {
                                          text-align: left;
                                          color: var(--dark);
                                          font-size: 1.1rem;
                                          font-weight: 600;
                                        }

                                        .circle {
                                          background: hsl(0, 0%, 93%);
                                          width: 22px;
                                          height: 22px;
                                          position: absolute;
                                          top: 10px;
                                          right: 10px;
                                          border-radius: 25px;
                                          text-align: center;

                                          i {
                                            visibility: hidden;
                                            color: var(--white);
                                            font-weight: 600;
                                            position: relative;
                                            top: 1.8px;
                                            @include for-size(phone-only) {
                                              position: relative;
                                              top: 2.6px;
                                            }
                                          }
                                        }
                                      }
                                      &::after, &::before {
                                        display: none;
                                      }
                                    }


                                    @keyframes preload {
                                      0% {
                                        opacity: 1
                                      }
                                      50% {
                                        opacity: .4
                                      }
                                      100% {
                                        opacity: 1
                                      }
                                    }

                                  </style>
