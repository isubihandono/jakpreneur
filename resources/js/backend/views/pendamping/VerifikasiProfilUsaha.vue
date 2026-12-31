<!-- eslint-disable vue/html-indent -->
<template>
  <div>
    <filter-datatables v-if="$app.user.is_pimpinan" @onFilter="setArgs">
    </filter-datatables>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Verifikasi Profil Usaha</h3>
        <div class="card-options">
          <b-button
            size="sm"
            variant="success"
            class="btn-pill"
            v-b-tooltip.hover
            title="Refresh Data"
            @click.stop="onRefresh"
          >
            <i class="fe fe-refresh-cw"></i>
          </b-button>
        </div>
      </template>
      <b-datatables
        ref="datasource"
        @context-changed="onContextChanged"
        :args-route="args"
        search-route="admin.profil-usaha.all-data"
        delete-route="admin.katalog-usaha.destroy"
        :length-change="true"
        :paging="true"
        :infos="true"
        :search="true"
        :export-data="false"
        :selected.sync="selected"
      >
        <b-table
          ref="datatable"
          striped
          bordered
          show-empty
          responsive
          no-local-sorting
          :stacked="stacked"
          :empty-text="$t('labels.datatables.no_results')"
          :empty-filtered-text="$t('labels.datatables.no_matched_results')"
          :fields="fields"
          :items="dataLoadProvider"
          sort-by="user_id"
          :sort-desc="true"
          v-model="showedItems"
        >
          <template slot="nomor" slot-scope="row">
            <span>{{ getRowNumber(row.index) }}</span>
          </template>
          <template slot="status" slot-scope="row">
            <template v-if="row.item.verifikasi == 1">
              <b-badge pill variant="success">Terverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.verifikasi == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else>
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
          </template>
          <template slot="peserta" slot-scope="row">
            <template v-if="row.item.peserta">
              <div class="small font-weight-bold">
                {{ row.item.peserta.nama }}
              </div>
              <div class="small">
                {{ row.item.peserta.nik }}
              </div>
            </template>
          </template>
          <template slot="created_at" slot-scope="row">
            <div class="small">
              {{ row.value }}
            </div>
          </template>
          <template slot="harga" slot-scope="row">
            <span v-if="row.item.diskon">
              <!-- <span>Harga Sebelum Diskon </span> -->
              <div class="small mb-1">
                {{ row.item.harga_min | numeral('$0,0.') }}
              </div>
              <b-badge variant="danger">
                Diskon {{ row.item.diskon_value }}%</b-badge
              >
              <div class="font-weight-bold small text-danger">
                Rp. {{ row.item.harga_diskon | numeral('0,0.') }}
              </div>
            </span>
            <span v-else>
              <div class="small">
                Rp. {{ row.item.harga_min | numeral('0,0.') }}
              </div>
            </span>
          </template>
          <template slot="actions" slot-scope="row">
            <b-button
              v-if="$app.user.can('Verifikasi Katalog Peserta')"
              size="sm"
              variant="primary"
              v-b-tooltip.hover
              title="Verifikasi"
              @click="showDialog(row.item)"
              class="mr-1"
            >
              <i class="fe fe-check-circle"></i>
            </b-button>
            <b-button
              v-if="row.item.verifikasi != 1"
              size="sm"
              variant="danger"
              v-b-tooltip.hover
              :title="$t('buttons.delete')"
              @click.stop="onDelete(row.item.id)"
            >
              <i class="fe fe-trash"></i>
            </b-button>
          </template>
        </b-table>
      </b-datatables>

      <b-modal
        v-if="showModal"
        v-model="showModal"
        hide-footer
        hide-header
        size="lg"
        centered
      >
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loading"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <b-tabs class="tabs-prdct" v-if="!loading" v-model="tabIndex">
            <b-tab title="Identitas Pengusaha" id="identitas" active>
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="6">
                    <div class="table-responsive">
                      <table width="100%" class="table table-striped">
                        <tr>
                          <td><h6>NIK</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.nik }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Nama</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.nama }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>NPWP</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.npwp || '-' }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Jenis Kelamin</h6></td>
                          <td>
                            <h6>
                              :
                              {{
                                identitasPengusaha.jenis_kelamin == 1
                                  ? 'Laki-laki'
                                  : 'Perempuan'
                              }}
                            </h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Tempat Lahir</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.tempat_lahir }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Tanggal Lahir</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.tgl_lahir }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Pekerjaan</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.pekerjaan }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Status Kawin</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.status_kawin }}</h6>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </b-col>
                  <b-col lg="6">
                    <div class="table-responsive">
                      <table width="100%" class="table table-striped">
                        <tr>
                          <td><h6>Status Keluarga</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.status_keluarga }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Status Pengusaha</h6></td>
                          <td>
                            <h6>
                              :
                              {{
                                identitasPengusaha.status_pengusaha
                                  ? identitasPengusaha.status_pengusaha
                                      .split('_')
                                      .join(' ')
                                  : '-'
                              }}
                            </h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Disabilitas</h6></td>
                          <td>
                            <h6>
                              :
                              {{
                                identitasPengusaha.disabilitas == 0
                                  ? 'Tidak'
                                  : 'Ya'
                              }}
                            </h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Ponsel</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.ponsel }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Alamat Email</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.email }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Pendidikan Terakhir</h6></td>
                          <td>
                            <h6>: {{ identitasPengusaha.pendidikan }}</h6>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </b-col>
                  <hr />
                </b-row>
                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-end">
                    <b-button variant="outline-primary" @click="tabIndex++">
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>

            <b-tab title="Profil Usaha" id="profil">
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="12" class="mb-5">
                    <div class="prfl-sh--title h5">
                      {{ selectedProfil.nama_lengkap_perusahaan }} ({{
                        selectedProfil.nama_komersil
                      }})
                    </div>
                    <div class="prfl-sh--address small">
                      <span class="district">
                        <h6>
                          {{
                            selectedProfil.alamat_rumah == 1
                              ? selectedProfil.user.profil.kecamatan
                              : selectedProfil.kecamatan
                          }}
                          / <i class="fe fe-map-pin"></i>
                          {{
                            selectedProfil.alamat_rumah == 1
                              ? selectedProfil.user.profil.kabupaten
                              : selectedProfil.kabupaten
                          }}
                        </h6>
                      </span>
                      <div class="my-1">
                        <h6>{{ selectedProfil.jenis_usaha }}</h6>
                      </div>
                    </div>
                  </b-col>
                  <div class="divider"></div>
                  <b-col lg="6">
                    <div class="table-responsive">
                      <table width="100%" class="table table-striped">
                        <tr>
                          <td><h6>NPWP</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.npwp }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>NIB</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.nib || '-' }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Ponsel</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.ponsel }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Email</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.email }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Website Utama</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.website_utama }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Mulai Beroperasi</h6></td>
                          <td>
                            <h6>
                              :
                              {{
                                setLocalDate(selectedProfil.mulai_beroperasi)
                              }}
                            </h6>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </b-col>
                  <b-col lg="6">
                    <div class="table-responsive">
                      <table width="100%" class="table table-striped">
                        <tr>
                          <td><h6>Modal saat pendirian</h6></td>
                          <td>
                            <h6>: Rp {{ selectedProfil.modal_usaha }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Omset per bulan</h6></td>
                          <td>
                            <h6>: Rp {{ selectedProfil.omset }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Jumlah Tenaga Kerja</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.tenaga_kerja }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Status Badan Usaha</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.status_badan_usaha }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Tempat Usaha</h6></td>
                          <td>
                            <h6>: {{ selectedProfil.tempat_usaha }}</h6>
                          </td>
                        </tr>
                      </table>
                    </div>
                  </b-col>
                  <hr />
                  <b-col lg="12">
                    <div class="prfl-sh--websites mt-4">
                      <h6 class="mb-2">Alamat Usaha Online :</h6>
                      <template v-if="model.verifAlamatUsahaOnline.length > 0">
                        <div class="table-responsive">
                          <table class="table table-bordered">
                            <thead>
                              <tr class="bg-gray text-white">
                                <td>Media/Platform</td>
                                <td>Nama</td>
                                <td>Url/Link</td>
                                <td>Verifikasi</td>
                              </tr>
                            </thead>
                            <tbody>
                              <tr
                                v-for="(web,
                                key) in model.verifAlamatUsahaOnline"
                                :key="key"
                              >
                                <td>{{ web.media_pemasaran }}</td>
                                <td>{{ web.nama_usaha }}</td>
                                <td>{{ web.url }}</td>
                                <td>
                                  <b-form-checkbox
                                    v-model="web.verifikasi"
                                    :name="`verif-alamatusaha-online${web.id}`"
                                    class="ml-3"
                                    switch
                                  >
                                    Diterima
                                  </b-form-checkbox>
                                  <!-- Comment textarea -->
                                  <b-form-textarea
                                    class="mt-2"
                                    v-model="web.komentar"
                                    :name="
                                      `komentar-alamatusaha-online${web.id}`
                                    "
                                    placeholder="Komentar"
                                    rows="1"
                                    max-rows="6"
                                  ></b-form-textarea>
                                </td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </template>
                      <template v-else>
                        <div class="text-center alert alert-info">
                          <h6 class="text-center">
                            Tidak memiliki usaha online
                          </h6>
                        </div>
                      </template>
                    </div>
                  </b-col>
                </b-row>
                <hr />
                <b-row>
                  <b-col lg="12">
                    <template v-if="selectedProfil.produk.length > 0">
                      <h6>Produk Usaha</h6>
                      <div
                        class="verif-katalog row"
                        v-for="(produk, indexProduk) in model.verifProduk"
                        :key="indexProduk"
                      >
                        <b-col lg="12">
                          <div class="peserta-wrap">
                            <div class="prdct">
                              <b-col lg="12" class="divider">
                                <div class="row">
                                  <div class="table-responsive">
                                    <table class="table table-striped">
                                      <thead>
                                        <tr class="bg-gray text-white">
                                          <td>Detail Produk</td>
                                          <td>Verifikasi</td>
                                          <td width="40%">Keterangan</td>
                                        </tr>
                                        <tr>
                                          <td>
                                            <h6>{{ produk.nama_produk }}</h6>
                                          </td>
                                          <td>
                                            <b-form-checkbox
                                              v-model="
                                                model.verifNamaProduk[
                                                  indexProduk
                                                ].verifikasi
                                              "
                                              :name="
                                                `verif-namaproduk${produk.nama_produk}`
                                              "
                                              class="ml-3"
                                              
                                            >
                                              Diterima
                                            </b-form-checkbox>
                                          </td>
                                          <td>
                                            <b-form-textarea
                                              class="mt-2"
                                              v-model="
                                                model.verifNamaProduk[
                                                  indexProduk
                                                ].komentar
                                              "
                                              :name="
                                                `komentar-namaproduk${produk.nama_produk}`
                                              "
                                              placeholder="Komentar"
                                              rows="1"
                                              max-rows="6"
                                            ></b-form-textarea>
                                          </td>
                                        </tr>
                                        <!-- Deskripsi Produk -->
                                        <tr>
                                          <td>
                                            <h6>Harga</h6>
                                            <div class="prdct--price">
                                              <span v-if="produk.harga_diskon">
                                                <div class="font-weight-normal">
                                                  <b
                                                    >Harga : Rp.
                                                    {{ produk.harga_asli }}
                                                  </b>
                                                </div>
                                                <b-badge
                                                  variant="danger"
                                                ></b-badge>
                                                Diskon &nbsp;
                                                <b
                                                  >{{ produk.harga_diskon }}
                                                  %
                                                </b>
                                                <div
                                                  class="
                                                    h5
                                                    font-weight-bold
                                                    text-danger
                                                    mb-0
                                                  "
                                                >
                                                  Rp.
                                                  {{
                                                    produk.harga_asli -
                                                      produk.harga_diskon
                                                  }}
                                                </div>
                                              </span>
                                              <span v-else>
                                                <div
                                                  class="h5 font-weight-bold mb-0"
                                                >
                                                  Rp. {{ produk.harga_asli }}
                                                </div>
                                              </span>
                                              <br /><br />
                                              <!-- Deskripsi -->
                                              <h6>Deskripsi Produk</h6>
                                              <div
                                                class="medium prdct--description"
                                                v-html="produk.deskripsi"
                                              ></div>
                                            </div>
                                          </td>
                                          <td>
                                            <b-form-checkbox
                                              v-model="
                                                model.verifDeskripsiProduk[
                                                  indexProduk
                                                ].verifikasi
                                              "
                                              :name="
                                                `verif-deskripsiproduk${produk.nama_produk}`
                                              "
                                              class="ml-3"
                                              
                                            >
                                              Diterima
                                            </b-form-checkbox>
                                          </td>
                                          <td>
                                            <b-form-textarea
                                              class="mt-2"
                                              v-model="
                                                model.verifDeskripsiProduk[
                                                  indexProduk
                                                ].komentar
                                              "
                                              :name="
                                                `komentar-deskripsiproduk${produk.nama_produk}`
                                              "
                                              placeholder="Komentar"
                                              rows="1"
                                              max-rows="6"
                                            ></b-form-textarea>
                                          </td>
                                        </tr>
                                        <tr>
                                          <td colspan="3">
                                            <h6>Gambar Produk</h6>
                                            <template
                                              v-if="produk.foto.length > 0"
                                            >
                                              <div
                                                class="col-md-12 my-1"
                                                v-for="(img, k) in produk.foto"
                                                :key="k"
                                              >
                                                <div
                                                  class="row"
                                                  v-if="img.image_url_large"
                                                >
                                                  <div class="col-md-6">
                                                    <b-img
                                                      class="img-fluid w-70"
                                                      :src="img.image_url_large"
                                                    ></b-img>
                                                  </div>
                                                  <div class="col-md-6">
                                                    <b-form-checkbox
                                                      v-model="
                                                        model.verifProduk[
                                                          indexProduk
                                                        ].foto[k].verifikasi
                                                      "
                                                      :name="
                                                        `verif-foto-produk-${indexProduk}-${k}`
                                                      "
                                                      class="ml-5"
                                                      
                                                    >
                                                      Diterima
                                                    </b-form-checkbox>
                                                    <b-form-textarea
                                                      class="mt-2"
                                                      v-model="
                                                        model.verifProduk[
                                                          indexProduk
                                                        ].foto[k].komentar
                                                      "
                                                      :name="
                                                        `komentar-foto-produk-${indexProduk}-${k}`
                                                      "
                                                      placeholder="Komentar"
                                                      rows="1"
                                                      max-rows="6"
                                                    ></b-form-textarea>
                                                  </div>
                                                </div>
                                              </div>
                                            </template>
                                            <template v-else>
                                              <div
                                                class="alert alert-info text-center"
                                              >
                                                <h6>Belum Upload Foto</h6>
                                              </div>
                                            </template>
                                            <hr />
                                          </td>
                                        </tr>
                                      </thead>
                                    </table>
                                  </div>
                                  <!-- Table Responsive -->
                                </div>
                              </b-col>
                            </div>
                          </div>
                        </b-col>
                      </div>
                    </template>
                  </b-col>
                </b-row>

                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-between">
                    <b-button variant="outline-primary" @click="tabIndex--">
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                    <b-button variant="outline-primary" @click="tabIndex++">
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>

            <b-tab title="Penghargaan">
              <div class="peserta-wrap text-left p-2">
                <template v-if="penghargaan.length > 0">
                  <b-row>
                    <b-col lg="12">
                      <table
                        width="100%"
                        v-for="(penghargaanUsaha,
                        indexPenghargaan) in penghargaan"
                        :key="indexPenghargaan"
                      >
                        <tr>
                          <td><h6>Jenis Penghargaan</h6></td>
                          <td>
                            <h6>: {{ penghargaanUsaha.jenis_penghargaan }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Nama Penghargaan</h6></td>
                          <td>
                            <h6>: {{ penghargaanUsaha.nama_penghargaan }}</h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Pemmberi Penghargaan</h6></td>
                          <td>
                            <h6>
                              : {{ penghargaanUsaha.pemberi_penghargaan }}
                            </h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Tanggal Penghargaan</h6></td>
                          <td>
                            <h6>
                              :
                              {{
                                setLocalDate(
                                  penghargaanUsaha.tanggal_penghargaan
                                )
                              }}
                            </h6>
                          </td>
                        </tr>
                        <tr>
                          <td><h6>Dokumen/lampiran</h6></td>
                          <td>
                            <a
                              :href="penghargaanUsaha.image_url_large"
                              target="_blank"
                              class="btn btn-info"
                              >Lihat Dokumen</a
                            >
                          </td>
                        </tr>
                      </table>
                    </b-col>
                    <hr />
                  </b-row>
                </template>
                <template v-else>
                  <div class="text-center alert alert-info">
                    <h6 class="text-center">Tidak ada data penghargaan</h6>
                  </div>
                </template>
                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-between">
                    <b-button variant="outline-primary" @click="tabIndex--">
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                    <b-button variant="primary" @click="tabIndex++">
                      Rekap Verifikasi <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>

            <b-tab title="Hasil Verifikasi">
              <form @submit.prevent="onSubmit" class="mt-4">
                <b-form-group label="Status Verifikasi" :label-cols="3">
                  <b-form-radio-group
                    id="status"
                    required
                    v-model="model.verifikasi"
                    name="verifikasi"
                    :disabled="$app.user.is_pimpinan ? true : false"
                  >
                    <b-form-radio value="1">Diterima</b-form-radio>
                    <b-form-radio value="2">Ditolak</b-form-radio>
                  </b-form-radio-group>
                </b-form-group>
                <b-form-group label="Catatan Tambahan" label-cols="3">
                  <b-form-textarea
                    id="publish_note"
                    name="publish_note"
                    required
                    v-model="model.publish_note"
                    :rows="3"
                    :max-rows="15"
                    :disabled="$app.user.is_pimpinan ? true : false"
                  ></b-form-textarea>
                </b-form-group>
                <div slot="footer" class="text-right mt-3">
                  <b-button
                    type="submit"
                    variant="success"
                    size="md"
                    class="shadow"
                    :disabled="loading"
                  >
                    <i class="fe fe-check-circle"></i> Verifikasi
                  </b-button>
                </div>
              </form>
            </b-tab>
          </b-tabs>
          <!-- End Tabs -->
        </div>
      </b-modal>

      <!-- Modal Penghargaan -->
      <b-modal
        v-if="showModalRekomendasiPelatihan"
        v-model="showModalRekomendasiPelatihan"
        hide-footer
        hide-header
        size="lg"
        centered
      >
        <div class="pt-3 pb-3 pl-3 pr-3">
          <ve-loading
            :active="loadingRekomendasiPelatihan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <form @submit.prevent="onSubmitRekomendasiPelatihan" class="mt-4">
            <b-form-group label="Kategori Pelatihan" :label-cols="4">
              <b-form-select
                v-model="selectedKategoriPelatihan"
                value-field="id"
                text-field="nama"
                :options="kategoriPelatihan"
                @change="setPilihanPelatihan"
                class="mb-3"
              >
              </b-form-select>
            </b-form-group>
            <b-form-group label="Rekomendasi Pelatihan" :label-cols="4">
              <b-form-select
                v-model="selectedPelatihan"
                value-field="id"
                text-field="nama"
                :options="rekomendasiPelatihan[0].value"
                class="mb-3"
              >
              </b-form-select>
            </b-form-group>
            <input
              type="hidden"
              name="user_id"
              id="user_id"
              v-model="user_id"
            />
            <div slot="footer" class="text-right mt-3">
              <b-button
                type="submit"
                variant="success"
                size="md"
                class="shadow"
                :disabled="loadingRekomendasiPelatihan"
              >
                Simpan
              </b-button>
            </div>
          </form>
        </div>
      </b-modal>
    </b-card>
  </div>
</template>

<script>
import table from '../../mixins/table'

export default {
  name: 'VerifikasiProfilUsaha',
  components: {
    StatistikVerifikasiKatalog: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/kasatpel/StatistikVerifikasiKatalog.vue'
      ),
    FilterDatatables: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/parts/FilterDataTableVerifikasiKatalog.vue'
      )
  },
  filters: {
    capitalize: function(text) {
      if (!text) return ''
      let wordsArray = text.toLowerCase().split(' ')
      let capsArray = []

      wordsArray.forEach(word => {
        capsArray.push(word[0].toUpperCase() + word.slice(1))
      })

      return capsArray.join(' ')
    }
  },
  mixins: [table],
  data() {
    return {
      tabIndex: 1,
      modelName: 'katalog_usaha',
      resourceRoute: 'katalog-usaha',
      loading: false,
      loadingPemasaran: false,
      dataKategoriPemasaran: [],
      showModal: false,
      showModalRekomendasiPelatihan: false,
      args: {},
      fields: [
        { key: 'actions', label: 'Act', class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true,
          class: 'w-20'
        },
        {
          key: 'username',
          label: 'NIK Peserta',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'nama_peserta',
          label: 'Nama Peserta',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'nama_lengkap_perusahaan',
          label: 'Nama Perusahaan',
          sortable: false,
          class: 'text-center'
        },
        {
          key: 'modal_usaha',
          label: 'Modal Usaha',
          class: 'w-13',
          sortable: false
        },
        {
          key: 'mulai_beroperasi',
          label: 'Mulai Beroperasi',
          class: 'w-13'
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true
        }
      ],
      actions: {},
      selectedProfil: {
        alamat_rumah: null,
        alamat_usaha: null,
        created_at: null,
        email: null,
        geotagging: null,
        id: null,
        jenis_usaha: null,
        kabupaten: null,
        kecamatan: null,
        kelurahan: null,
        modal_usaha: null,
        mulai_beroperasi: null,
        nama_komersil: null,
        nama_lengkap_perusahaan: null,
        nib: null,
        no_rt: null,
        no_rw: null,
        npwp: null,
        omset: null,
        operasional_usaha: null,
        ponsel: null,
        produk: [],
        provinsi: null,
        status_badan_usaha: null,
        tempat_usaha: null,
        tenaga_kerja: null,
        updated_at: null,
        user: {
          profil: null
        },
        user_id: null,
        verifikasi: null,
        website_utama: null,
        websites: null
      },
      model: {
        verifikasi: null,
        publish_note: null,
        verifAlamatUsahaOnline: [],
        verifProduk: [],
        verifNamaProduk: [],
        verifDeskripsiProduk: []
      },
      identitasPengusaha: {
        id: null,
        slug_path: null,
        peserta_id: null,
        nama: null,
        jenis_kelamin: null,
        disabilitas: null,
        tgl_lahir: null,
        status_pengusaha: null,
        nik: null,
        npwp: null,
        alamat: null,
        kelurahan: null,
        kabupaten: null,
        kecamatan: null,
        provinsi: null,
        no_rt: null,
        no_rw: null,
        kode_pos: null,
        email: null,
        ponsel: null,
        pendidikan: null
      },
      penghargaan: [],
      selectedImage: null,
      mainImage: null,
      selectedPelatihan: null,
      selectedKategoriPelatihan: null,
      user_id: null,
      loadingRekomendasiPelatihan: false
    }
  },
  mounted() {
    this.$root.$on('bv::modal::hide', (bvEvent, modalId) => {
      this.selectedProfil = {
        alamat_rumah: null,
        alamat_usaha: null,
        created_at: null,
        email: null,
        geotagging: null,
        id: null,
        jenis_usaha: null,
        kabupaten: null,
        kecamatan: null,
        kelurahan: null,
        modal_usaha: null,
        mulai_beroperasi: null,
        nama_komersil: null,
        nama_lengkap_perusahaan: null,
        nib: null,
        no_rt: null,
        no_rw: null,
        npwp: null,
        omset: null,
        operasional_usaha: null,
        ponsel: null,
        produk: [],
        provinsi: null,
        status_badan_usaha: null,
        tempat_usaha: null,
        tenaga_kerja: null,
        updated_at: null,
        user: {
          profil: null
        },
        user_id: null,
        verifikasi: null,
        website_utama: null,
        websites: null
      }
    })
    if (!this.$app.user.can('Verifikasi Katalog Peserta')) {
      this.fields.shift()
    }
  },
  methods: {
    getGambarSlide(gambar) {
      return gambar.map(img => {
        return img.image
      })
    },
    setPilihanPelatihan() {
      let filter = _.filter(this.kategoriPelatihan, [
        'id',
        this.selectedKategoriPelatihan
      ])
      this.rekomendasiPelatihan = filter
    },
    setLocalDate(param) {
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      }
      return new Date(param).toLocaleDateString('id-ID', options)
    },
    async showDialog(item) {
      // this.fetchKategoriPemasaran()
      this.showModal = true
      this.loading = true
      this.fetchPenghargaanUsaha(item.user_profil_id)
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.profil-usaha.view_profil`, {
            profil_usaha: item.id
          })
        )
        this.selectedProfil = data.data
        // set state verifikasi alamat usaha online
        this.model.verifAlamatUsahaOnline = data.data.alamat_usaha_online
        this.model.verifProduk = data.data.produk

        // set state identias pengusaha
        this.identitasPengusaha = data.data.user.profil

        // set verifNamaProduk
        this.model.verifNamaProduk = data.data.produk.map(function(item) {
          return {
            verifikasi: item.status
          }
        })

        this.model.verifDeskripsiProduk = data.data.produk.map(function(item) {
          return {
            verifikasi: item.status
          }
        })

        this.loading = false
      } catch (error) {
        this.loading = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    async showDialogRekomendasiPelatihan(item) {
      this.showModalRekomendasiPelatihan = true
      this.user_id = item.user_id
    },
    async fetchPenghargaanUsaha(item) {
      this.$http
        .get(`/api/penghargaan/usaha/${item}`)
        .then(response => {
          this.penghargaan = response.data.data
        })
        .catch(error => {
          this.$app.error(error)
        })
    },
    async onSubmit() {
      this.loading = true

      let formData = this.$app.objectToFormData(this.model)
      formData.append('_method', 'PATCH')

      try {
        let action = this.$app.route('admin.profil-usaha.verify_profil', {
          profil_usaha: this.selectedProfil.id
        })
        let { data } = await this.$http.post(action, formData)
        this.loading = false

        this.showModal = false
        this.onContextChanged()
        this.model = {
          verifikasi: null,
          publish_note: null,
          verifAlamatUsahaOnline: [],
          verifProduk: []
        }
        this.$app.noty[data.status](data.message)
      } catch (error) {
        this.loading = false
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    async onSubmitRekomendasiPelatihan() {
      this.loadingRekomendasiPelatihan = true
      let formData = {
        kategori_pelatihan: this.selectedKategoriPelatihan,
        pelatihan: this.selectedPelatihan,
        user_id: this.user_id
      }

      try {
        let action = this.$app.route('admin.profil-usaha.rekomendasi-pelatihan')
        let { data } = await this.$http.post(action, formData)
        this.loadingRekomendasiPelatihan = false

        this.selectedPelatihan = null
        this.showModalRekomendasiPelatihan = false
        this.onContextChanged()
        this.$app.noty[data.status](data.message)
      } catch (error) {
        this.loadingRekomendasiPelatihan = false
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }

        if (error.response.status === 419) {
          this.$app.error('auth session has expire, refreshing the page...')
          windows.location.href = '/login'
          return
        }
        this.$app.error(error)
      }
    },
    onRefresh() {
      this.onContextChanged()
    },
    getGambar(image = null) {
      if (!_.isEmpty(this.selectedProfil.images)) {
        let images = this.selectedProfil.images.map(img => {
          return img.image
        })

        if (image != null) images.unshift(image.image)
        return images
      } else {
        return null
      }
    },
    clickImage(img) {
      this.selectedImage = img
      this.mainImage = img.image
    },
    setArgs(val) {
      this.args = val
      this.onRefresh()
    }
  }
}
</script>

<style lang="scss">
.lightbox,
.lightbox__thumbnail {
  width: 100%;
  height: 100%;
  z-index: 9999 !important;
}
.lightbox__thumbnail {
  img {
    border-radius: 10px;
    overflow: hidden;
    width: 100px !important;
    height: auto;
  }
}

.tabs-prdct {
  .nav-tabs {
    .nav-link {
      border-radius: 10px 10px 0 0;
      &.active {
        color: #f46a46;
        font-weight: bold;
        border-radius: 10px 10px 0 0;
      }
    }
  }

  .tab-content {
    border: 1px solid rgba(0, 40, 100, 0.12);
    border-radius: 0 0 10px 10px;
    .tab-pane {
      padding: 0.5rem;
    }
  }
}

.verif-katalog {
  overflow-x: hidden;
  overflow-y: auto;
  padding: 0.4rem 0 0.5rem 0;
  .peserta-wrap {
    padding: 0.3rem;
    .psrt {
      margin: 0.15rem;
      padding: 0.68rem;
      border: 1px solid #ececec;
      border-radius: 10px;
    }
    .prdct {
      &--image-large {
        margin-bottom: 0.4rem;
        img {
          width: 90px;
          border-radius: 10px;
        }
      }
      &--image-small {
        img {
          width: 35px;
          border-radius: 10px;
        }
      }
      &--price {
        margin-top: 0.5rem;
      }
      &--title {
        font-size: 1rem;
        font-weight: 600;
        line-height: 1.05;
        margin-bottom: 0.66em;
      }
      &--description {
        max-height: 235px;
        overflow-x: hidden;
        overflow-y: auto;

        &:hover {
          &::-webkit-scrollbar {
            background-color: rgba(230, 230, 230, 0.8);
            &:hover {
              background-color: rgba(230, 230, 230, 1);
            }
          }
          &::-webkit-scrollbar-track {
            box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
            background-color: rgba(230, 230, 230, 0.8);

            &:hover {
              background-color: rgba(230, 230, 230, 1);
            }
          }
          &::-webkit-scrollbar-thumb {
            box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.1);
            background-color: rgba(115, 115, 115, 0.3);

            &:hover {
              background-color: rgba(115, 115, 115, 0.5);
            }
          }
        }

        &::-webkit-scrollbar {
          width: 0.45rem;
          background-color: rgba(230, 230, 230, 0);

          &:hover {
            background-color: rgba(230, 230, 230, 0);
          }
        }

        &::-webkit-scrollbar-track {
          border-radius: 3rem;
          background-color: rgba(230, 230, 230, 0);

          &:hover {
            background-color: rgba(230, 230, 230, 0);
          }
        }

        &::-webkit-scrollbar-thumb {
          border-radius: 3rem;
          background-color: rgba(115, 115, 115, 0);

          &:hover {
            background-color: rgba(115, 115, 115, 0);
          }
        }

        p {
          max-height: 225px;
          overflow-x: hidden;
          overflow-y: auto;
        }
      }
    }
    .small-img-rounded {
      width: 54px;
      border-radius: 12px;
      margin-top: 3px;
      border: 2px solid #fff;

      &:hover {
        cursor: pointer;
      }
    }
  }
  .divider {
    border-left: 1px solid #ececec;
  }
}
.w-20 {
  width: 20%;
}
.w-13 {
  width: 13%;
}
.w-10 {
  width: 10%;
}
</style>
