<template>
  <div>
    <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading>
    <form
      @submit.prevent="onSubmit"
      enctype="multipart/form-data"
      :novalidate="true"
      class="event-form"
    >
      <b-row>
        <b-col xl="12" class="mx-auto">
          <b-card>
            <h3 class="card-title" slot="header">
              {{ isNew ? 'Tambah Event' : 'Edit Event' }}
            </h3>
            <b-form-group
              label="Nama Event"
              label-for="nama_event"
              :label-cols="3"
            >
              <b-form-input
                id="nama_event"
                name="nama_event"
                v-model="model.nama_event"
                v-validate="'required'"
                data-vv-name="nama_event"
                data-vv-as="Nama Event"
                data-vv-delay="600"
                required
                :class="{ 'is-invalid': errors.has('nama_event') }"
                autocomplete="off"
              >
              </b-form-input>
              <invalid-feedback
                :error="errors.first('nama_event')"
              ></invalid-feedback>
            </b-form-group>

            <b-form-group
              label="Jenis Pemasaran"
              label-for="jenis_pemasaran_id"
              :label-cols="3"
              :feedback="feedback('jenis_pemasaran_id')"
            >
              <v-multiselect
                v-model="model.jenis_pemasaran_id"
                :options="optJenisPemasaran"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                name="jenis_pemasaran_id"
                data-vv-name="jenis_pemasaran_id"
                data-vv-as="Jenis Pemasaran"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('jenis_pemasaran_id') }"
                @search-change="onSearchJenisPemasaran"
                required
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadJenisPemasaran"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <!-- <template slot="beforeList">
                  <li class="multiselect__element lainnya" @click.stop="selectLain">
                    <span data-select="Press enter to select" data-selected="Selected" data-deselect="Press enter to remove" class="multiselect__option">
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template> -->
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
            </b-form-group>
            <b-form-group
              v-if="jenisPemasaranLain"
              label="Jenis Pemasaran"
              label-for="optJenisPemasaran"
              :label-cols="3"
            >
              <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
                <template slot="append">
                  <b-button variant="outline-danger" @click.stop="cancelLain">
                    <i class="fe fe-x"></i> Batal
                  </b-button>
                </template>
                <b-input
                  id="optJenisPemasaran"
                  name="optJenisPemasaran"
                  v-model="model.jenis_pemasaran_id"
                  required
                  autocomplete="off"
                ></b-input>
              </b-input-group>
            </b-form-group>

            <b-form-group
              v-if="!penyelenggaraLain"
              label="Nama Penyelenggara"
              label-for="skpd"
              :label-cols="3"
              :feedback="feedback('skpd')"
            >
              <v-multiselect
                v-model="model.nama_penyelenggara"
                :options="penyelenggara"
                :multiple="false"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="false"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                name="nama_penyelenggara"
                data-vv-name="nama_penyelenggara"
                data-vv-as="Nama Penyelenggara"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('nama_penyelenggara') }"
                @search-change="onSearchPenyelenggara"
                required
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadPenyelenggara"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="beforeList">
                  <li
                    class="multiselect__element lainnya"
                    @click.stop="selectOther"
                  >
                    <span
                      data-select="Press enter to select"
                      data-selected="Selected"
                      data-deselect="Press enter to remove"
                      class="multiselect__option"
                    >
                      <span><strong>Lainnya</strong></span>
                    </span>
                  </li>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('nama_penyelenggara')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              v-if="penyelenggaraLain"
              label="Nama Penyelenggara"
              label-for="penyelenggara"
              :label-cols="3"
            >
              <b-input-group class="mb-2 mr-sm-2 mb-sm-0">
                <template slot="append">
                  <b-button variant="outline-danger" @click.stop="cancelOther">
                    <i class="fe fe-x"></i> Batal
                  </b-button>
                </template>
                <b-input
                  id="penyelenggara"
                  name="penyelenggara"
                  v-model="model.nama_penyelenggara"
                  required
                  autocomplete="off"
                ></b-input>
              </b-input-group>
            </b-form-group>

            <!-- <b-form-group
              label="Upload File Undangan"
              label-for="file"
              description="Maksimum total size 10MB."
              :label-cols="3"
            >
              <b-row>
                <b-col md="12">
                  <b-card v-if="model.has_upload" border-variant="primary" bg-variant="light" class="mb-1 border-radius">
                    <b-button @click.stop="deleteUpload()" variant="danger" class="float-right">
                      <i class="fe fe-trash"></i>
                    </b-button>
                    <a :href="model.file_url">
                      <i class="fe fe-file"></i>
                      {{ model.file_name }}
                    </a>
                    <p class="card-text">({{ model.file_size | formatSize }})</p>
                  </b-card>
                </b-col>
                <b-col md="12">
                  <b-form-file
                    v-if="!model.has_upload"
                    id="file"
                    ref="file"
                    accept="application/pdf"
                    :capture="true"
                    :required="!model.has_upload"
                    v-model="model.file_upload"
                  ></b-form-file>
                </b-col>
              </b-row>
            </b-form-group> -->
            <!-- <b-form-group
              label="Banner Event"
              label-for="image_banner"
              :label-cols="3"
              :feedback="feedback('image_banner')"
            >
              <div class="media">
                <img
                  class="mr-2 img-fluid"
                  width="100"
                  :src="imagePreview"
                  alt
                />
                <div class="media-body">
                  <b-form-file
                    id="image_banner"
                    name="image_banner"
                    ref="imageBannerInput"
                    v-model="model.image_banner"
                    @input="onChangeImage"
                    :placeholder="$t('labels.no_file_chosen')"
                    :state="state('image_banner')"
                    :required="!model.has_image_banner"
                    :title="$t('labels.descriptions.allowed_image_types')"
                    v-b-tooltip.hover
                    v-validate="'required'"
                    data-vv-name="image_banner"
                    data-vv-as="Banner Event"
                    data-vv-delay="600"
                    :class="{'is-invalid': errors.has('image_banner')}"
                    accept="image/*"
                  ></b-form-file>
                </div>
              </div>
              <invalid-feedback :error="errors.first('image_banner')"></invalid-feedback>
            </b-form-group> -->
            <b-form-group
              label="Banner Event"
              label-for="image_banner"
              :label-cols="3"
              :feedback="feedback('image_banner')"
            >
              <b-input class="hide-me" :required="!imagePreview"></b-input>
              <image-cropper
                size="md"
                quality="med"
                :aspect-ratio="1 / 1"
                @process="onProcess"
              >
                <b-img
                  class="image-preview"
                  :src="imagePreview"
                  variant="white"
                ></b-img>
              </image-cropper>
              <small class="text-muted">Rasio gambar 1 : 1</small>
            </b-form-group>
            <b-form-group
              label="Deskripsi Event"
              label-for="deskripsi_event"
              :label-cols="3"
              :feedback="feedback('deskripsi_event')"
              :class="{ 'is-invalid': errors.has('deskripsi_event') }"
            >
            <b-form-textarea
                name="deskripsi_event"
                v-model="model.deskripsi_event"
                :image-upload="false"
                v-validate="'required'"
                data-vv-name="deskripsi_event"
                data-vv-as="Nama Penyelenggara"
                data-vv-delay="600"
              ></b-form-textarea>
              <invalid-feedback
                :error="errors.first('deskripsi_event')"
              ></invalid-feedback>
            </b-form-group>
            <b-row no-gutters>
              <b-col lg="3" md="3" sm="12"> Jadwal </b-col>
              <b-col lg="4" md="4" sm="12">
                <b-form-group
                  label="Mulai Pendaftaran"
                  label-for="pendaftaran_mulai"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-down font-weight-bold"></i>
                      Mulai Pendaftaran</small
                    >
                  </template>
                  <b-input-group>
                    <template v-if="model.pendaftaran_mulai != null">
                      <p-datetimepicker
                        v-if="
                          model.pendaftaran_mulai.id == 444 &&
                            this.$app.profil.skpd.is_skpd == 1
                        "
                        id="pendaftaran_mulai"
                        name="pendaftaran_mulai"
                        :config="configDateMulai14"
                        v-model="model.pendaftaran_mulai"
                        class="col-10"
                        v-validate="'required'"
                        data-vv-name="pendaftaran_mulai"
                        data-vv-as="Mulai Pendaftaran"
                        data-vv-delay="600"
                        :class="{
                          'is-invalid': errors.has('pendaftaran_mulai'),
                        }"
                        required
                      ></p-datetimepicker>
                      <p-datetimepicker
                        v-else-if="
                          model.pendaftaran_mulai.id == 445 &&
                            this.$app.profil.skpd.is_skpd == 1
                        "
                        id="pendaftaran_mulai"
                        name="pendaftaran_mulai"
                        :config="configDateMulai3"
                        v-model="model.pendaftaran_mulai"
                        class="col-10"
                        v-validate="'required'"
                        data-vv-name="pendaftaran_mulai"
                        data-vv-as="Mulai Pendaftaran"
                        data-vv-delay="600"
                        :class="{
                          'is-invalid': errors.has('pendaftaran_mulai'),
                        }"
                        required
                      ></p-datetimepicker>
                      <p-datetimepicker
                        v-else
                        id="pendaftaran_mulai"
                        name="pendaftaran_mulai"
                        :config="configDateMulai"
                        v-model="model.pendaftaran_mulai"
                        class="col-10"
                        v-validate="'required'"
                        data-vv-name="pendaftaran_mulai"
                        data-vv-as="Mulai Pendaftaran"
                        data-vv-delay="600"
                        :class="{
                          'is-invalid': errors.has('pendaftaran_mulai'),
                        }"
                        required
                      ></p-datetimepicker>
                    </template>
                    <template v-else>
                      <p-datetimepicker
                        id="pendaftaran_mulai"
                        name="pendaftaran_mulai"
                        :config="configDateMulai"
                        v-model="model.pendaftaran_mulai"
                        class="col-10"
                        v-validate="'required'"
                        data-vv-name="pendaftaran_mulai"
                        data-vv-as="Mulai Pendaftaran"
                        data-vv-delay="600"
                        :class="{
                          'is-invalid': errors.has('pendaftaran_mulai'),
                        }"
                        required
                      ></p-datetimepicker>
                    </template>

                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('pendaftaran_mulai')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Selesai Pendaftaran"
                  label-for="pendaftaran_selesai"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-up font-weight-bold"></i>
                      Selesai Pendaftaran</small
                    >
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="pendaftaran_selesai"
                      name="pendaftaran_selesai"
                      :config="configDate"
                      v-model="model.pendaftaran_selesai"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="pendaftaran_selesai"
                      data-vv-as="Selesai Pendaftaran"
                      data-vv-delay="600"
                      :class="{
                        'is-invalid': errors.has('pendaftaran_selesai'),
                      }"
                      required
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('pendaftaran_selesai')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
              <b-col lg="5" md="4" sm="12" class="pl-7">
                <b-form-group
                  label="Mulai Event"
                  label-for="jadwal_pelaksanaan_mulai"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-down font-weight-bold"></i>
                      Mulai Event</small
                    >
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pelaksanaan_mulai"
                      name="jadwal_pelaksanaan_mulai"
                      :config="configDateEvent"
                      v-model="model.jadwal_pelaksanaan_mulai"
                      class="col-10"
                      v-validate="'required'"
                      data-vv-name="jadwal_pelaksanaan_mulai"
                      data-vv-as="Jadwal Mulai"
                      data-vv-delay="600"
                      :class="{
                        'is-invalid': errors.has('jadwal_pelaksanaan_mulai'),
                      }"
                      required
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('jadwal_pelaksanaan_mulai')"
                  ></invalid-feedback>
                </b-form-group>
                <b-form-group
                  label="Selesai Event"
                  label-for="jadwal_pelaksanaan_selesai"
                >
                  <template slot="label">
                    <small
                    ><i class="fe fe-chevrons-up font-weight-bold"></i>
                      Selesai Event</small
                    >
                  </template>
                  <b-input-group>
                    <p-datetimepicker
                      id="jadwal_pelaksanaan_selesai"
                      name="jadwal_pelaksanaan_selesai"
                      :config="configDateEvent"
                      v-model="model.jadwal_pelaksanaan_selesai"
                      class="col-10"
                      required
                      v-validate="'required'"
                      data-vv-name="jadwal_pelaksanaan_selesai"
                      data-vv-as="Jadwal Selesai"
                      data-vv-delay="600"
                      :class="{
                        'is-invalid': errors.has('jadwal_pelaksanaan_selesai'),
                      }"
                    ></p-datetimepicker>
                    <b-input-group-append>
                      <b-input-group-text data-toggle>
                        <i class="fe fe-calendar"></i>
                      </b-input-group-text>
                      <b-input-group-text data-clear>
                        <i class="fe fe-x-circle"></i>
                      </b-input-group-text>
                    </b-input-group-append>
                  </b-input-group>
                  <invalid-feedback
                    :error="errors.first('jadwal_pelaksanaan_selesai')"
                  ></invalid-feedback>
                </b-form-group>
              </b-col>
            </b-row>
            <b-form-group
              label="Lokasi Event"
              label-for="lokasi"
              :label-cols="3"
              description="Tempat penyelenggaraan acara"
            >
              <b-form-input
                id="lokasi"
                name="lokasi"
                v-model="model.lokasi"
                required
                v-validate="'required'"
                data-vv-name="lokasi"
                data-vv-as="Lokasi"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('lokasi') }"
                autocomplete="off"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('lokasi')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Jumlah Tenan"
              label-for="jumlah_tenan"
              :label-cols="3"
            >
              <b-form-input
                class="col-3"
                id="jumlah_tenan"
                name="jumlah_tenan"
                v-model="model.jumlah_tenan"
                required
                autocomplete="off"
                v-validate="'required'"
                data-vv-name="jumlah_tenan"
                data-vv-as="Jumlah Tenan"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('jumlah_tenan') }"
                v-mask="'########'"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('jumlah_tenan')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Pembiayaan"
              label-for="pembiayaan"
              :label-cols="3"
            >
              <b-form-select
                v-model="model.pembiayaan"
                :options="optPembiayaan"
                name="pembiayaan"
                required
                v-validate="'required'"
                data-vv-name="pembiayaan"
                data-vv-as="Pembiayaan"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('pembiayaan') }"
                autocomplete="off"
              ></b-form-select>
              <invalid-feedback
                :error="errors.first('pembiayaan')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="Nama Penanggung Jawab"
              label-for="penanggung_jawab"
              :label-cols="3"
              description="Penanggung jawab event"
            >
              <b-form-input
                id="penanggung_jawab"
                name="penanggung_jawab"
                v-model="model.penanggung_jawab"
                required
                v-validate="'required'"
                data-vv-name="penanggung_jawab"
                data-vv-as="Nama Penanggung Jawab"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('penanggung_jawab') }"
                autocomplete="off"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('penanggung_jawab')"
              ></invalid-feedback>
            </b-form-group>
            <b-form-group
              label="No. HP Penanggung Jawab"
              label-for="phone_penanggung_jawab"
              :label-cols="3"
              description="Nomor HP penanggung jawab event"
            >
              <b-form-input
                id="phone_penanggung_jawab"
                name="phone_penanggung_jawab"
                v-model="model.phone_penanggung_jawab"
                required
                autocomplete="off"
                v-validate="'required'"
                data-vv-name="phone_penanggung_jawab"
                data-vv-as="No. HP Penanggung Jawab"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('phone_penanggung_jawab') }"
                v-mask="'#############'"
              ></b-form-input>
              <invalid-feedback
                :error="errors.first('phone_penanggung_jawab')"
              ></invalid-feedback>
            </b-form-group>

            <!-- Start : For Multiselect For Get KASATPEL By SUKU DINAS -->
            <b-form-group
              :label="kasatpelLabel"
              label-for="kasatpel"
              :label-cols="3"
              description="Kasatpel yang memvalidasi event dan peserta event"
            >
              <v-multiselect
                v-model="model.kasatpel"
                :options="kasatpels"
                :option-height="104"
                :multiple="false"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
                name="kasatpel"
                v-validate="'required'"
                data-vv-name="kasatpel"
                data-vv-as="Kasatpel"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('kasatpel') }"
                @search-change="onSearchKasatpel"
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadingKasatpel"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="singleLabel" slot-scope="props">
                  <span class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">
                      {{ props.option.skpd ? props.option.skpd.nama : null }}
                    </div>
                  </span>
                </template>
                <template slot="option" slot-scope="props">
                  <div class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">
                      {{ props.option.skpd ? props.option.skpd.nama : null }}
                    </div>
                  </div>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('kasatpel')"
              ></invalid-feedback>
            </b-form-group>
            <!-- End : For Multiselect For Get KASATPEL By SUKU DINAS -->

            <!-- Start : For Multiselect For Get PENDAMPING By SUKU DINAS  -->
            <b-form-group
              :label="pendampingLabel"
              label-for="pendamping"
              :label-cols="3"
              description="Pendamping penyelenggara event"
            >
              <v-multiselect
                v-model="model.pendamping"
                :options="pendampings"
                :multiple="true"
                :close-on-select="true"
                placeholder=""
                track-by="nama"
                label="nama"
                v-validate="'required'"
                data-vv-name="pendamping"
                data-vv-as="Pendamping"
                data-vv-delay="600"
                :class="{ 'is-invalid': errors.has('pendamping') }"
                @search-change="onSearchPendamping"
              >
                <template slot="loading">
                  <ve-loading
                    :active="loadingPendamping"
                    :is-full-screen="false"
                    spinner="spinner"
                    color="#f46a46"
                    size="35"
                  ></ve-loading>
                </template>
                <template slot="singleLabel" slot-scope="props">
                  <span class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">
                      {{ props.option.skpd ? props.option.skpd.nama : null }}
                    </div>
                  </span>
                </template>
                <template slot="option" slot-scope="props">
                  <div class="option__desc">
                    <div class="option__title">{{ props.option.nama }}</div>
                    <div class="option__small">
                      {{ props.option.skpd ? props.option.skpd.nama : null }}
                    </div>
                  </div>
                </template>
                <template slot="noResult">Data tidak ditemukan</template>
              </v-multiselect>
              <invalid-feedback
                :error="errors.first('pendamping')"
              ></invalid-feedback>
            </b-form-group>
            <!-- End : For Multiselect For Get PENDAMPING By SUKU DINAS -->

            <b-row slot="footer">
              <b-col md class="text-center">
                <b-button
                  @click.stop="$router.go(-1)"
                  exact
                  variant="danger"
                  class="mr-1"
                  size="sm"
                >{{ $t('buttons.back') }}</b-button
                >
                <b-button
                  v-if="this.$app.user.can('Manage Event SKPD')"
                  type="submit"
                  variant="success"
                  size="sm"
                  :disabled="loading"
                >{{ isNew ? 'Simpan' : 'Update' }}</b-button
                >
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
import form from '../../mixins/form'
import _ from 'lodash'
import moment from 'moment'
import ImageCropper from '@/backend/components/ImageCropper'
let URL = window.URL || window.webkitURL

export default {
  name: 'EventForm',
  components: { ImageCropper },
  mixins: [form],
  data() {
    let vm = this
    // console.log({data: vm.$app.profil});
    return {
      loading: false,
      loadingKasatpel: false,
      loadingPendamping: false,
      loadPenyelenggara: false,
      loadJenisPemasaran: false,
      penyelenggaraLain: false,
      jenisPemasaranLain: false,
      listPath: '/event',
      modelName: 'record',
      image_banner: null,
      selectedJenis: 3,
      configDate: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function (selectedDates, dateStr, instance) {
          instance.close()
        },
      },
      configDateEvent: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function (selectedDates, dateStr, instance) {
          instance.close()
        },
      },
      configDateMulai: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function (selectedDates, dateStr, instance) {
          instance.close()
        },
      },
      configDateMulai3: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function (selectedDates, dateStr, instance) {
          instance.close()
        },
        enable: [
          {
            from: this.addDays(-1),
            to: this.addDays(3650),
          },
        ],
      },
      configDateMulai14: {
        wrap: true,
        time_24hr: true,
        enableTime: true,
        // dateFormat: 'd-m-Y H:i',
        onChange: function (selectedDates, dateStr, instance) {
          instance.close()
        },
        enable: [
          {
            from: this.addDays(7),
            to: this.addDays(3650),
          },
        ],
      },
      optPembiayaan: [
        { value: '', text: '-- Pilih Pembiayaan --' },
        { value: 'apbd', text: 'APBD' },
        { value: 'apbn', text: 'APBN' },
        { value: 'swasta', text: 'Swasta' },
      ],
      optJenisPemasaran: [],
      kasatpels: [],
      pendampings: [],
      pendampingsDinas: [],
      penyelenggara: [],
      image: null,
      imagePreview: null,
      model: {
        nama_event: '',
        nama_penyelenggara: '',
        pendaftaran_mulai: '',
        pendaftaran_selesai: '',
        jadwal_pelaksanaan_mulai: '',
        jadwal_pelaksanaan_selesai: '',
        jenis_pemasaran_id: '',
        lokasi: '',
        jumlah_tenan: '',
        pembiayaan: '',
        penanggung_jawab: '',
        phone_penanggung_jawab: '',
        created_by: '',
        has_upload: false,
        file_upload: null,
        file_name: null,
        file_size: null,
        file_url: null,
        kasatpel: '',
        deskripsi_event: '',
        pendamping: '',
        image_banner: null,
        image: null,
        thumbnail_image_path: null,
        has_image_banner: false,
      },
      pendampingLabel: 'Pendamping',
      kasatpelLabel: 'Kasatpel',
    }
  },
  watch: {
    image: function (n, o) {
      if (n) {
        this.imagePreview = n.inputURL
      }
    },
    'model.pendaftaran_selesai': function (n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'YYYY-MM-DD')
      if (this.isEmptyObject(this.model.pendaftaran_mulai)) {
        this.setMulaiPendaftaran(n)
        this.setSelesaiPendaftaran(n)
        return
      }
      if (tgl.isBefore(moment(this.model.pendaftaran_mulai, 'YYYY-MM-DD'))) {
        this.setSelesaiPendaftaran(o)
        this.$app.alert.warning(
          'Selesai Pendaftaran Harus Lebih Akhir dari Mulai Pendaftaran!'
        )
      } else {
        this.setSelesaiPendaftaran(n)
      }
    },
    'model.pendaftaran_mulai': function (n, o) {
      if (this.pending || this.loading) return
      if (this.isEmptyObject(this.model.pendaftaran_selesai)) {
        this.setMulaiPendaftaran(n)
        this.setSelesaiPendaftaran(n)
        return
      }
      if (
        moment(n, 'YYYY-MM-DD').isAfter(
          moment(this.model.pendaftaran_selesai, 'YYYY-MM-DD')
        )
      ) {
        this.setMulaiPendaftaran(o)
        this.$app.alert.warning(
          'Mulai Pendaftaran Harus Lebih Awal dari Selesai Pendaftaran!'
        )
      } else {
        this.setMulaiPendaftaran(n)
      }
    },
    'model.jadwal_pelaksanaan_selesai': function (n, o) {
      if (this.pending || this.loading) return
      let tgl = moment(n, 'YYYY-MM-DD')
      if (this.isEmptyObject(this.model.jadwal_pelaksanaan_mulai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }
      if (
        tgl.isBefore(moment(this.model.jadwal_pelaksanaan_mulai, 'YYYY-MM-DD'))
      ) {
        this.setSelesai(o)
        this.$app.alert.warning(
          'Selesai Event Harus Lebih Akhir dari Tanggal Mulai!'
        )
      } else {
        this.setSelesai(n)
      }
    },
    'model.jadwal_pelaksanaan_mulai': function (n, o) {
      if (this.pending || this.loading) return

      if (
        moment(n, 'YYYY-MM-DD').isBefore(
          moment(this.model.pendaftaran_selesai, 'YYYY-MM-DD')
        )
      ) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Mulai Event Harus Lebih Akhir dari Selesai Pendaftaran!'
        )
        return
      }

      if (this.isEmptyObject(this.model.jadwal_pelaksanaan_selesai)) {
        this.setMulai(n)
        this.setSelesai(n)
        return
      }

      if (
        moment(n, 'YYYY-MM-DD').isAfter(
          moment(this.model.jadwal_pelaksanaan_selesai, 'YYYY-MM-DD')
        )
      ) {
        this.setMulai(o)
        this.$app.alert.warning(
          'Mulai Event Harus Lebih Awal dari Tanggal Selesai!'
        )
      } else {
        this.setMulai(n)
      }
    },
    pendampings(n) {
      if (n && !this.isNew) {
        let pendampingid = this.model.pendamping.split(',')
        let result = _.map(pendampingid, function (o) {
          return _.filter(n, { id: Number(o) }).pop()
        })
        // console.log({result});
        this.model.pendamping = result
      }
    },

    kasatpels(n) {
      if (n && !this.isNew) {
        let kasatpelid = this.model.kasatpel
        this.model.kasatpel = _.filter(n, { id: Number(kasatpelid) }).pop()
      }
    },
  },
  async created() {
    if (this.isNew) {
      this.imagePreview = '/images/placeholder-landscape.png'
    }
  },
  methods: {
    async onProcess(result) {
      this.image = result
    },
    addDays(days) {
      var date = new Date()
      date.setDate(date.getDate() + days)
      return date
    },
    onChangeImage(e) {
      if (!e) return
      if (!URL) return
      this.imagePreview = URL.createObjectURL(e)
    },
    onModelChanged() {
      this.imagePreview = this.model.has_image_banner
        ? this.model.image_banner
        : '/images/placeholder-landscape.png'
    },
    async fetchData() {
      this.loading = true
      try {
        if (!this.isNew) {
          let { data } = await this.$http.get(
            this.$app.route(`admin.event.show`, {
              [this.modelName]: this.id,
            })
          )

          Object.keys(data).forEach((key) => {
            if (key in this.model) {
              this.model[key] = data[key]
            }
          })
        }
        await this.onSearchKasatpel(null, true)
        await this.onSearchPendamping(null, true)
        await this.onSearchPenyelenggara(null, true)
        await this.onSearchJenisPemasaran(null, true)

        if (!this.isNew) {
          await this.getPenyelenggara(this.model.nama_penyelenggara)
          await this.getJenisPemasaran(this.model.jenis_pemasaran_id)
          // console.log({'ah': this.model.jenis_pemasaran_id});

          this.onModelChanged()
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    getPenyelenggara(data) {
      if (data) {
        this.$http
          .get(
            this.$app.route('admin.event-stakeholder.search-skpd', {
              search: data,
            })
          )
          .then((res) => {
            let penyelenggara = res.data.items.map((el) => {
              return {
                kode: el.kode,
                nama: el.nama,
              }
            })

            if (penyelenggara.length) {
              this.model.nama_penyelenggara = penyelenggara.pop()
            } else {
              this.penyelenggaraLain = true
              this.model.nama_penyelenggara = data
            }
          })
          .catch((error) => {})
          .finally(() => {
            this.loadPenyelenggara = false
          })
      }
    },

    getJenisPemasaran(data) {
      if (data) {
        this.$http
          .get(this.$app.route('admin.event.jenis_pemasaran', { search: data }))
          .then((res) => {
            let optJenisPemasaran = res.data.map((el) => {
              return {
                id: el.id,
                nama: el.nama,
              }
            })
            if (optJenisPemasaran.length) {
              this.model.jenis_pemasaran_id = optJenisPemasaran.pop()
            } else {
              this.jenisPemasaranLain = true
              this.model.jenis_pemasaran_id = data
            }
          })
          .catch((error) => {})
          .finally(() => {
            this.loadJenisPemasaran = false
          })
      }
    },
    async beforeSubmit() {
      this.model.created_by = this.model.created_by.nrk

      this.model.kasatpel = {
        id: this.model.kasatpel.id,
        nrk: this.model.kasatpel.nrk,
        nama: this.model.kasatpel.nama,
      }

      this.model.pendamping = _.map(this.model.pendamping, function (item) {
        return {
          id: item.id,
          nrk: item.nrk,
          nama: item.nama,
        }
      })
    },
    async onSubmit() {
      let isSuccess = await this.$validator.validate()
      if (!isSuccess) return false

      if (!this.isNew) {
        this.beforeSubmit()
      }

      this.loading = true

      let router = this.$router
      let action = this.isNew
        ? this.$app.route('admin.event.store')
        : this.$app.route('admin.event.update', {
            [this.modelName]: this.id,
          })
      let formData = this.$app.objectToFormData(this.model)
      // console.log(this.image);

      if (!this.isNew) {
        formData.append('_method', 'PATCH')
      }

      if (this.image) {
        formData.append(
          'image_banner',
          this.image.output,
          this.image.output.name
        )
      }

      try {
        let { data } = await this.$http.post(action, formData)

        this.$app.noty[data.status](data.message)
        if (data.status == 'success') {
          // router.push({name: 'event_stakeholder', params: {id: data.data.slug_path}})
          router.go(-1)
        } else {
          router.go(-1)
        }
      } catch (e) {
        // Validation errors
        if (e.response.status === 422) {
          this.validation = e.response.data
          return
        }
        // session expire errors
        if (e.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          window.location.href = '/login'
          return
        }
        this.$app.error(e)
      }
    },
    deleteFileUpload() {
      this.$refs.upload.reset()
      this.model.file_url = null
      this.model.image_url = null
      this.model.has_upload = false
    },
    onSearchKasatpel(search, loading) {
      this.searchKasatpel(loading, search, this)
    },
    searchKasatpel: _.debounce((loading, search, vm) => {
      let condition =
        !vm.$app.user.is_super_admin &&
        vm.$app.profil.skpd.is_skpd == 1 &&
        vm.$app.profil.skpd.active == 0
      let route = condition ? 'searchKasatpelDinas' : 'searchkasatpel'
      vm.kasatpelLabel = condition ? 'Kasatpel Dinas' : 'Kasatpel'
      let cari = search === true ? null : search
      vm.loadingKasatpel = true
      vm.$http
        .get(vm.$app.route(`admin.event.${route}`, { search: cari }))
        .then((res) => {
          vm.kasatpels = res.data.items
          return res.data.items
        })
        .catch((error) => {})
        .finally(() => {
          vm.loadingKasatpel = false
        })
    }, 350),
    startSearchKasatpel() {
      this.onSearchKasatpel('', () => {})
    },
    onSearchPendamping(search, loading) {
      this.searchPendamping(loading, search, this)
    },
    searchPendamping: _.debounce((loading, search, vm) => {
      let condition =
        !vm.$app.user.is_super_admin &&
        vm.$app.profil.skpd.is_skpd == 1 &&
        vm.$app.profil.skpd.active == 0
      let route = condition ? 'searchPendampingDinas' : 'searchpendamping'
      vm.pendampingLabel = condition ? 'Pendamping Dinas' : 'Pendamping'
      let cari = search === true ? null : search
      vm.loadingPendamping = true
      vm.$http
        .get(vm.$app.route(`admin.event.${route}`, { search: cari }))
        .then((res) => {
          vm.pendampings = res.data.items
          return res.data.items
        })
        .catch((error) => {})
        .finally(() => {
          vm.loadingPendamping = false
        })
    }, 350),
    startSearchPendamping() {
      this.onSearchPendamping('', () => {})
    },
    onSearchPenyelenggara(search, loading) {
      // loading(true)
      this.searchPenyelenggara(loading, search, this)
    },
    searchPenyelenggara: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadPenyelenggara = true
      vm.$http
        .get(
          vm.$app.route('admin.event-stakeholder.search-skpd', { search: cari })
        )
        .then((res) => {
          vm.penyelenggara = res.data.items
          return res.data.items
        })
        .catch((error) => {})
        .finally(() => {
          // loading(false)
          vm.loadPenyelenggara = false
        })
    }, 350),
    startSearchPenyelenggara() {
      this.onSearchPenyelenggara('', () => {})
    },
    onSearchJenisPemasaran(search, loading) {
      // loading(true)
      this.searchJenisPemasaran(loading, search, this)
    },
    searchJenisPemasaran: _.debounce((loading, search, vm) => {
      let cari = search === true ? null : search
      vm.loadJenisPemasaran = true
      vm.$http
        .get(vm.$app.route('admin.event.jenis_pemasaran', { search: cari }))
        .then((res) => {
          vm.optJenisPemasaran = res.data
          return res.data
        })
        .catch((error) => {})
        .finally(() => {
          // loading(false)
          vm.loadJenisPemasaran = false
        })
    }, 350),
    startSearchJenisPemasaran() {
      this.onSearchJenisPemasaran('', () => {})
    },
    async selectOther() {
      this.model.nama_penyelenggara = ''
      this.penyelenggaraLain = true
    },
    async selectLain() {
      this.model.jenis_pemasaran_id = ''
      this.jenisPemasaranLain = true
    },
    async cancelOther() {
      this.model.nama_penyelenggara = ''
      this.penyelenggaraLain = false
    },
    async cancelLain() {
      this.model.jenis_pemasaran_id = ''
      this.jenisPemasaranLain = false
    },
    setSelesai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.jadwal_pelaksanaan_selesai = tgl
      })
    },
    setMulai(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.jadwal_pelaksanaan_mulai = tgl
      })
    },
    clearMulai() {
      let vm = this
      vm.model.jadwal_pelaksanaan_mulai = null
    },
    clearSelesai() {
      let vm = this
      vm.model.jadwal_pelaksanaan_selesai = null
    },
    setSelesaiPendaftaran(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.pendaftaran_selesai = tgl
      })
    },
    setMulaiPendaftaran(tgl) {
      let vm = this
      this.$nextTick(() => {
        vm.model.pendaftaran_mulai = tgl
      })
    },
    clearMulaiPendaftaran() {
      let vm = this
      vm.model.pendaftaran_mulai = null
    },
    clearSelesaiPendaftaran() {
      let vm = this
      vm.model.pendaftaran_selesai = null
    },
  },
}
</script>

<style>
.style-chooser .dropdown-toggle {
  border-radius: 0.2rem !important;
  line-height: 1.5 !important;
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
}
.multiselect__clear {
  position: absolute;
  right: 41px;
  height: 40px;
  width: 40px;
  display: block;
  cursor: pointer;
  z-index: 2;
}
.multiselect__select:before {
  z-index: 1 !important;
}
.multiselect__clear:before,
.multiselect__clear:after {
  content: '';
  display: block;
  position: absolute;
  width: 3px;
  height: 16px;
  background: #aaa;
  top: 12px;
  right: 4px;
  z-index: 1 !important;
}
.multiselect__clear:before {
  transform: rotate(45deg);
}
.multiselect__clear:after {
  transform: rotate(-45deg);
}
.tags-input {
  max-width: 100% !important;
}
.tags-input .ti-input {
  border: 1px solid rgba(0, 40, 100, 0.12) !important;
  border-radius: 3px !important;
}
.hide-me {
  display: none;
}
.lainnya:hover {
  background: #41b883;
  outline: none;
  color: #fff;
}
</style>

<style lang="scss">
.multiselect {
  &.is-invalid {
    .multiselect__tags {
      border: 1px solid #cd201f;
    }
  }
}

.is-invalid {
  .custom-file-label {
    border: 1px solid #cd201f;
  }
  .ck {
    &.ck-editor {
      border: 1px solid #cd201f;
      border-radius: 3px;
    }
    &.ck-toolbar,
    &.ck-editor__editable_inline {
      border: none;
    }
  }
}

.ck {
  &.ck-toolbar {
    border-color: rgba(0, 40, 100, 0.12);
  }
  &.ck-editor__editable_inline {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__main > .ck-editor__editable:not(.ck-focused) {
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
  &.ck-editor__editable:not(.ck-editor__nested-editable).ck-focused {
    box-shadow: none;
    border-color: rgba(0, 40, 100, 0.12);
    border-top: none;
  }
}

@mixin option__desc {
  .option__desc {
    .option__small {
      margin-top: 0.1rem;
      font-size: 0.65rem;
      color: var(--secondary);
    }
  }
}
.multiselect__single {
  @include option__desc;
}
.multiselect__element {
  .multiselect__option {
    @include option__desc;
    &--highlight {
      .option__desc {
        .option__small {
          color: var(--white);
        }
      }
    }
  }
}
.event-form {
  .image-preview {
    border-radius: 0.35rem;
    margin: 0.7rem 0;
    width: 200px;
    height: auto;
    transition: ease-in-out 0.3s;
    img {
      border-radius: 0.35rem;
      width: 350px;
      height: auto;
      &.image-cover {
        object-fit: cover;
        object-position: right top;
      }
    }
  }
}
</style>
