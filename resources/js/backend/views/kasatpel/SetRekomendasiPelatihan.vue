<!-- eslint-disable vue/html-indent -->
<template>
  <div>
    <div id="dashboard-verifikasi" class="dashboard-jakpreneur">
      <b-row>
        <b-col lg="3" md="3" sm="12">
          <b-card class="card--orange" @click="FilterStatus('all')">
            <div
              class="
                d-flex
                justify-content-start
                align-content-center align-items-center
              "
            >
              <div :class="`dashb-icon dashb-icon--orange`" @click="FilterStatus('all')">
                <fa-icon icon="user"></fa-icon>
              </div>
              <div class="pl-3 align-self-center flex-grow-1">
                <div class="content-dashboard">
                  <div class="total-peserta mb-0">
                    {{ statistikData.total_peserta }} <span class="title-suffix">Orang</span>
                  </div>
                </div>
                <div class="title small text-white">Jumlah Peserta</div>
              </div>
              <h3 class="mb-0">
                <i class="fe fe-arrow-right"></i>
              </h3>
            </div>
          </b-card>
        </b-col>
        <b-col lg="9" md="9" sm="12">
          <b-card>
            <b-row no-gutters>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('satu')"
                > 
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon text-info">
                    <fa-icon icon="store-alt"></fa-icon>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="content-dashboard">
                      <div class="total-peserta mb-0">
                        {{ statistikData.peserta_sudah_punya_usaha }} <span class="title-suffix">Punya Usaha</span>
                      </div>
                    </div>
                    <div class="title small">Total</div>
                  </div>
                </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('dua')"
                >  
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon dashb-icon--gray">
                    <fa-icon icon="check"></fa-icon>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="content-dashboard">
                      <div class="total-peserta mb-0">
                        {{ statistikData.peserta_terverifikasi }} <span class="title-suffix">Punya Usaha</span>
                      </div>
                    </div>
                    <div class="title small">Sudah Terverifikasi</div>
                  </div>
                </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('tiga')"
                > 
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon dashb-icon--gray">
                    <fa-icon icon="times"></fa-icon>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="content-dashboard">
                      <div class="total-peserta mb-0">
                        {{ statistikData.peserta_belum_verifikasi }} <span class="title-suffix">Punya Usaha</span>
                      </div>
                    </div>
                    <div class="title small">Belum Terverifikasi</div>
                  </div>
                </div>
                </b-button>
              </b-col>
            </b-row>
            <hr />
            <b-row no-gutters class="mt-5">
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('empat')"
                > 
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon dashb-icon--gray">
                    <fa-icon icon="store-alt"></fa-icon>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="content-dashboard">
                      <div class="total-peserta mb-0">{{ statistikData.peserta_tidak_punya_usaha }} <span class="title-suffix">Tidak Punya Usaha</span></div>
                    </div>
                    <div class="title small">Total</div>
                  </div>
                </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('lima')"
                >  
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon dashb-icon--gray">
                    <fa-icon icon="check"></fa-icon>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="content-dashboard">
                      <div class="total-peserta mb-0">{{ statistikData.sudah_rekomendasi }} <span class="title-suffix">Sudah direkomendasi</span></div>
                    </div>
                  </div>
                </div>
                </b-button>
              </b-col>
              <b-col lg="4" md="4" sm="6">
                <b-button
                  variant="outline-secondary w-75 p-3 mb-1 success"
                  @click="FilterStatus('enam')"
                >  
                <div class="d-flex justify-content-start align-content-center">
                  <div class="dashb-icon dashb-icon--gray">
                    <fa-icon icon="times"></fa-icon>
                  </div>
                  <div class="pl-3 align-self-center flex-grow-1">
                    <div class="content-dashboard">
                      <div class="total-peserta mb-0">{{ statistikData.belum_rekomendasi }} <span class="title-suffix">Belum direkomendasi</span></div>
                    </div>
                  </div>
                </div>
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </div>
    <filter-datatables v-if="$app.user.is_pimpinan" @onFilter="setArgs">
    </filter-datatables>
    <b-card>
      <template slot="header">
        <h3 class="card-title">Profil Peserta</h3>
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
        search-route="admin.profil-usaha.get-rekomendasi-pelatihan"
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
            <template v-if="row.item.id && row.item.verifikasi == 1">
              <b-badge pill variant="success">Terverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.id && row.item.verifikasi == 2">
              <b-badge pill variant="danger">Ditolak</b-badge>
            </template>
            <template v-else-if="row.item.id && row.item.verifikasi == null">
              <b-badge pill variant="secondary">Belum Diverifikasi</b-badge>
            </template>
            <template v-else-if="row.item.id == null">
              <b-badge pill variant="warning">Belum Punya Usaha</b-badge>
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
          <template slot="kategori_pelatihan" slot-scope="row">
            <div class="small" v-if="row.item.rekomendasi">
              <ol>
                <li v-for="(rekomendasi, index) in row.item.rekomendasi" :key="index">
                  {{ rekomendasi.kategori_pelatihan }} - {{ rekomendasi.nama_pelatihan }}
                </li>
              </ol>
            </div>
            <b-badge v-else pill variant="secondary">Belum Ada Rekomendasi</b-badge>
          </template>
          <template slot="jenis_usaha" slot-scope="row">
            <div class="small" v-if="row.item.jenis_usaha">
              {{ row.item.jenis_usaha }}
            </div>
            <p v-else>-</p>
          </template>
          <template slot="mulai_beroperasi" slot-scope="row">
            <div class="small" v-if="row.item.jenis_usaha">
              {{ row.item.mulai_beroperasi }}
            </div>
            <p v-else>-</p>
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
           <!-- <template v-if="row.item.id && row.item.verifikasi"> -->
              <template v-if="row.item.id ">  
              <b-button
                size="sm"
                variant="info"
                v-b-tooltip.hover
                title="Rekomendasi Peserta"
                @click="showDialog(row.item)"
                class="mr-1"
              >
                <i class="fe fe-edit"></i>
              </b-button>
              <a
               
                :href="urlDownload(row.item)"
                target="_blank"
                class="btn btn-sm btn-success mr-1"
                title="Download PDF"
              >
                <i class="fe fe-file"></i>
              </a>
            </template>
            <!-- download pdf -->
            <template v-else-if="row.item.id == null">
              <b-button
                size="sm"
                variant="info"
                v-b-tooltip.hover
                title="Rekomendasi Peserta"
                @click="showDialogNoUsaha(row.item)"
                class="mr-1"
              >
                <i class="fe fe-edit"></i>
              </b-button>
              <a
                :href="urlDownload(row.item)"
                target="_blank"
                class="btn btn-sm btn-success mr-1"
                title="Download PDF"
              >
                <i class="fe fe-file"></i>
              </a>
            </template>
            <small v-else></small>
          </template>
        </b-table>
      </b-datatables>
      <b-modal
        v-if="showModal"
        v-model="showModal"
        hide-footer
        size="xl"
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
          <ve-loading
            :active="loadingRekomendasiPelatihan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <b-tabs class="tabs-prdct" v-if="!loading" v-model="tabIndex">
            
            <b-tab title="Identitas Pengusaha" active>
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="6">
                    <table width="100%">
                      <tr>
                        <td><h6>NIK</h6></td>
                        <td>
                          <h6>: {{ identitasPengusaha.id }}</h6>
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
                  </b-col>
                  <b-col lg="6">
                    <table width="100%">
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
                              identitasPengusaha.status_pengusaha ? identitasPengusaha.status_pengusaha
                                .split('_')
                                .join(' ') : '-'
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
                          <h6>: {{ identitasPengusaha.ponsel }}</h6>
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
                  </b-col>
                  <hr />
                </b-row>
                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-end">
                   
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex++"
                    >
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
            <b-tab title="Profil Usaha">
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
                    <table width="100%">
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
                            {{ setLocalDate(selectedProfil.mulai_beroperasi) }}
                          </h6>
                        </td>
                      </tr>
                    </table>
                  </b-col>
                  <b-col lg="6">
                    <table width="100%">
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
                  </b-col>
                  <hr />
                  <b-col lg="12">
                    <div class="prfl-sh--websites mt-4">
                      <h6 class="mb-2">Alamat Usaha Online :</h6>
                      <template v-if="model.verifAlamatUsahaOnline.length > 0">
                        <ol>
                          <li
                            class="mb-1"
                            v-for="(web, key) in model.verifAlamatUsahaOnline"
                            :key="key"
                          >
                            {{ web.media_pemasaran }} - {{ web.nama_usaha }} -
                            {{ web.url }}
                          </li>
                        </ol>
                      </template>
                      <template v-else> - </template>
                    </div>
                  </b-col>
                </b-row>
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
                                <div class="prdct--title">
                                  {{ produk.nama_produk }}
                                </div>
                                <div class="prdct--price">
                                  <span v-if="produk.harga_diskon">
                                    <div class="font-weight-normal">
                                      {{ produk.harga_asli }}
                                    </div>
                                    <b-badge variant="danger"></b-badge>Diskon{{
                                      produk.harga_diskon
                                    }}
                                    %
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
                                        produk.harga_asli - produk.harga_diskon
                                      }}
                                    </div>
                                  </span>
                                  <span v-else>
                                    <div class="h5 font-weight-bold mb-0">
                                      Rp. {{ produk.harga_asli }}
                                    </div>
                                  </span>
                                </div>
                                <div class="peserta-wrap">
                                  <div class="prdct text-left">
                                    <div class="prdct--item h6">
                                      Deskripsi Produk
                                    </div>
                                    <div
                                      class="small prdct--description"
                                      v-html="produk.deskripsi"
                                    ></div>
                                  </div>
                                </div>
                              </b-col>
                              <div class="row">
                                <div
                                  class="col-md-12 my-1"
                                  v-for="(img, k) in produk.foto"
                                  :key="k"
                                >
                                  <b-img
                                    class="img-fluid w-25"
                                    :src="img.image_url_large"
                                  ></b-img>
                                </div>
                              </div>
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
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex--"
                    >
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex++"
                    >
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
            
            <b-tab title="Riwayat Pembinaan">
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="12">
                    <b-card>
                      <div class="pelatihan mb-n3">
                        <div class="jakpreneur-color h4 mb-4">Pelatihan</div>
                        <riwayat-pelatihan :user_id="user_profil_id"></riwayat-pelatihan>
                      </div>
                      <div class="pendampingan mb-n3">
                        <div class="jakpreneur-color h4 mb-4">Pendampingan</div>
                        <riwayat-pendampingan :user_id="user_profil_id"></riwayat-pendampingan>
                      </div>
                      <div class="perizinan mb-n3">
                        <div class="jakpreneur-color h4 mb-4">Perizinan</div>
                        <riwayat-perizinan :user_id="user_profil_id"></riwayat-perizinan>
                      </div>
                      <div class="pemasaran mb-5">
                        <div class="jakpreneur-color h4 mb-4">Pemasaran</div>
                        <riwayat-pemasaran :user_id="user_profil_id"></riwayat-pemasaran>
                      </div>
                      <div class="laporan-keuangan">
                        <div class="jakpreneur-color h4 mb-4">
                          Pelaporan Keuangan
                        </div>
                        <riwayat-laporan-keuangan :user_id="user_profil_id"></riwayat-laporan-keuangan>
                      </div>

                    </b-card>
                   
                    
                  </b-col>
                  <hr />
                </b-row>
                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-between">
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex--"
                    >
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex++"
                    >
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
            <b-tab title="Penghargaan">
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="12">
                    <table
                      width="100%"
                      v-for="(
                        penghargaanUsaha, indexPenghargaan
                      ) in penghargaan"
                      :key="indexPenghargaan"
                    >
                      <tr>
                        <td style="width:30%"><h8>Jenis Penghargaan</h8></td>
                        <td>
                          <h8>: {{ penghargaanUsaha.jenis_penghargaan }}</h8>
                        </td>
                      </tr>
                      <tr>
                        <td style="width:30%"><h8>Nama Penghargaan</h8></td>
                        <td>
                          <h8>: {{ penghargaanUsaha.nama_penghargaan }}</h8>
                        </td>
                      </tr>
                      <tr>
                        <td style="width:30%"><h8>Pemmberi Penghargaan</h8></td>
                        <td>
                          <h8>: {{ penghargaanUsaha.pemberi_penghargaan }}</h8>
                        </td>
                      </tr>
                      <tr>
                        <td style="width:30%"><h8>Tanggal Penghargaan</h8></td>
                        <td>
                          <h8>
                            :
                            {{
                              setLocalDate(penghargaanUsaha.tanggal_penghargaan)
                            }}
                          </h8>
                        </td>
                      </tr>
                      <tr>
                        <td style="width:30%"><h8>Dokumen/lampiran</h8></td>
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
                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-between">
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex--"
                    >
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex++"
                    >
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
            <b-tab title="Rekomendasi Peserta">
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="12">
                   
                    <form @submit.prevent="onSubmitRekomendasiPelatihan(true)" class="mt-4">
                      <h6>Rekomendasi Peserta</h6>
                      <b-row
                        v-for="(rekomendasi, index) in model.rekomendasi"
                        :key="index"
                        class="mb-3"
                      >
                        <b-col cols="12" lg="12">
                          <b-form-group label="Kategori" :label-cols="4">
                            <b-form-select
                              v-model="rekomendasi.selectedKategoriPelatihan"
                              value-field="id"
                              text-field="nama"
                              :options="rekomendasi.kategoriPelatihan"
                              @change="setPilihanPelatihan(index)"
                              class="mb-3"
                            >
                            </b-form-select>
                          </b-form-group>
                        </b-col>
                        <b-col cols="12" lg="12">
                          <b-form-group label="Rekomendasi" :label-cols="4">
                            <b-form-select
                              v-model="rekomendasi.selectedPelatihan"
                              value-field="id"
                              text-field="nama"
                              :options="rekomendasi.rekomendasiPelatihan"
                              class="mb-3"
                            >
                            </b-form-select>
                          </b-form-group>
                          <input
                            type="hidden"
                            name="user_id"
                            id="user_id"
                            v-model="rekomendasi.user_id"
                          />
                        </b-col>
                        <b-col v-if="lebihDariSatu" cols="1" lg="1">
                          <b-button
                            pill
                            variant="danger"
                            class="mt-6"
                            size="sm"
                            v-b-tooltip.hover
                            title="Hapus"
                            @click="removeRekomendasi(rekomendasi)"
                          >
                            <i class="fe fe-trash"></i>
                          </b-button>
                        </b-col>
                      </b-row>
                      <b-badge
                        pill
                        variant="success"
                        size="md"
                        @click="addRekomendasi"
                        class="btn-add-market mt-2"
                        style="cursor: pointer;"
                      >
                        <i class="fe fe-plus"></i> Tambah Rekomendasi
                      </b-badge>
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
                  </b-col>
                  <hr />
                </b-row>
                <hr />
                
                <b-row>
                  <b-card>
                      <template slot="header">
                      <h6 style="color: #95BDFF;">Daftar Rekomendasi</h6>
                      <div class="card-options"></div>
                      </template>
                      <b-datatables
                      ref="datasource"
                      @context-changed="onContextChanged"
                      :args-route="args"
                      search-route="admin.dashboard.list-reaktivasi"
                      :length-change="true"
                      :paging="false"
                      :infos="true"
                      :search="false"
                      :export-data="false"
                      :selected.sync="selected"
                      >
                      </b-datatables>
                  </b-card>
                </b-row>
                <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-start">
                    <b-button
                      variant="outline-primary"
                      @click="tabIndex--"
                    >
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
          </b-tabs>
          <hr />
        </div>
      </b-modal>
      <b-modal
        v-if="showModalNoUsaha"
        v-model="showModalNoUsaha"
        hide-footer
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
          <ve-loading
            :active="loadingRekomendasiPelatihan"
            :is-full-screen="false"
            spinner="spinner"
            color="#f46a46"
            size="65"
          ></ve-loading>
          <b-tabs class="tabs-prdct" v-if="!loading" v-model="tabIndexNoUsaha">
            <b-tab title="Identitas Pengusaha" active>
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="6">
                    <table width="100%">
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
                  </b-col>
                  <b-col lg="6">
                    <table width="100%">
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
                              identitasPengusaha.status_pengusaha ? identitasPengusaha.status_pengusaha
                                .split('_')
                                .join(' ') : '-'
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
                          <h6>: {{ identitasPengusaha.ponsel }}</h6>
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
                  </b-col>
                  <hr />
                </b-row>
                 <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-end">
                    <b-button
                      variant="outline-primary"
                      @click="tabIndexNoUsaha++"
                    >
                      Selanjutnya <i class="fe fe-arrow-right"></i>
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
            <b-tab title="Rekomendasi Peserta">
              <div class="peserta-wrap text-left p-2">
                <b-row>
                  <b-col lg="12">
                    <form @submit.prevent="onSubmitRekomendasiPelatihan(false)" class="mt-4">
                      <h6>Rekomendasi Peserta</h6>
                      <b-row
                        v-for="(rekomendasi, index) in model.rekomendasiBelumPunyaUsaha"
                        :key="index"
                        class="mb-3"
                      >
                        <b-col cols="12" lg="12">
                          <b-form-group label="Kategori" :label-cols="4">
                            <b-form-select
                              v-model="rekomendasi.selectedKategoriPelatihan"
                              value-field="id"
                              text-field="nama"
                              :options="rekomendasi.kategoriPelatihan"
                              @change="setPilihanPelatihan(index, false)"
                              class="mb-3"
                            >
                            </b-form-select>
                          </b-form-group>
                        </b-col>
                        <b-col cols="12" lg="12">
                          <b-form-group label="Rekomendasi" :label-cols="4">
                            <b-form-select
                              v-model="rekomendasi.selectedPelatihan"
                              value-field="id"
                              text-field="nama"
                              :options="rekomendasi.rekomendasiPelatihan"
                              class="mb-3"
                            >
                            </b-form-select>
                          </b-form-group>
                          <input
                            type="hidden"
                            name="user_id"
                            id="user_id"
                            v-model="rekomendasi.user_id"
                          />
                        </b-col>
                        <b-col v-if="lebihDariSatuBelumPunyaUsaha" cols="1" lg="1">
                          <b-button
                            pill
                            variant="danger"
                            class="mt-6"
                            size="sm"
                            v-b-tooltip.hover
                            title="Hapus"
                            @click="removeRekomendasi(rekomendasi, false)"
                          >
                            <i class="fe fe-trash"></i>
                          </b-button>
                        </b-col>
                      </b-row>
                      <b-badge
                        pill
                        variant="success"
                        size="md"
                        @click="addRekomendasi(false)"
                        class="btn-add-market mt-2"
                        style="cursor: pointer;"
                      >
                        <i class="fe fe-plus"></i> Tambah Rekomendasi
                      </b-badge>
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
                  </b-col>
                </b-row>
                 <b-card-footer>
                  <!-- Button Prev & Next Step -->
                  <div class="d-flex justify-content-start">
                    <b-button
                      variant="outline-primary"
                      @click="tabIndexNoUsaha--"
                    >
                      <i class="fe fe-arrow-left"></i> Sebelumnya
                    </b-button>
                  </div>
                </b-card-footer>
              </div>
            </b-tab>
          </b-tabs>
          <hr />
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
      ),
    RiwayatPelatihan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPelatihanRekomendasi'
      ),
    RiwayatPendampingan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPendampinganRekomendasi'
      ),  
    RiwayatPerizinan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPerizinan'
      ),  
    RiwayatPemasaran: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemasaran'
      ),
    RiwayatLaporanKeuangan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatLaporanKeuanganRekomendasi'
      ),
    RiwayatPemodalan: () =>
      import(
        /* webpackChunkName: "backend-peserta" */ '@/backend/views/peserta/riwayat-pembinaan/RiwayatPemodalan'
      )  
  },
  filters: {
    capitalize: function (text) {
      if (!text) return ''
      let wordsArray = text.toLowerCase().split(' ')
      let capsArray = []
      wordsArray.forEach((word) => {
        capsArray.push(word[0].toUpperCase() + word.slice(1))
      })
      return capsArray.join(' ')
    },
  },
  mixins: [table],
  data() {
    return {
      tabIndex: 1,
      tabIndexNoUsaha: 1,
      modelName: 'katalog_usaha',
      resourceRoute: 'katalog-usaha',
      loading: false,
      loadingPemasaran: false,
      dataKategoriPemasaran: [],
      showModal: false,
      showModalNoUsaha: false,
      showModalRekomendasiPelatihan: false,
      args: {},
      fields: [
        { key: 'actions', label: 'Act', class: 'nowrap' },
        // { key: 'checkbox' },
        { key: 'nomor', label: '#' },
        {
          key: 'nik',
          label: 'NIK',
          sortable: true,
          class: '',
        },
        {
          key: 'nama_peserta',
          label: 'Nama Peserta',
          sortable: false,
          class: '',
        },
        {
          key: 'ponsel',
          label: 'Ponsel',
          sortable: false,
          class: 'text-center',
        },
        {
          key: 'email',
          label: 'Email',
          sortable: false,
          class: '',
        },
        {
          key: 'jenis_usaha',
          label: 'Jenis Usaha',
          sortable: true,
          class: 'w-20',
        },
        {
          key: 'mulai_beroperasi',
          label: 'Mulai Beroperasi',
          class: 'w-13',
        },
        {
          key: 'status',
          label: 'Status',
          class: 'text-center',
          sortable: true,
        },
        {
          key: 'kategori_pelatihan',
          label: 'Rekomendasi Peserta',
          class: 'text-left',
          sortable: true,
        },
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
          profil: null,
        },
        user_id: null,
        verifikasi: null,
        website_utama: null,
        websites: null,
      },
      model: {
        rekomendasi: [
          {
            selectedKategoriPelatihan: null,
            selectedPelatihan: null,
            user_id: null,
            kategoriPelatihan: [
              { id: 'PELATIHAN LANJUTAN', nama: 'PELATIHAN LANJUTAN' },
              { id: 'PENDAMPINGAN', nama: 'PENDAMPINGAN' },
              { id: 'PERIZINAN', nama: 'PERIZINAN' },
              { id: 'PEMASARAN', nama: 'PEMASARAN' },
              { id: 'PELAPORAN KEUANGAN', nama: 'PELAPORAN KEUANGAN' },
              { id: 'PERMODALAN', nama: 'PERMODALAN' },
            ],
            dataRekomendasiPelatihan: [
              {
                idKategori: 'PELATIHAN LANJUTAN',
                value: [
                  { id: 'Pelatihan Membatik', nama: 'Pelatihan Membatik' },
                  {
                    id: 'Pelatihan Menjahit Lanjutan',
                    nama: 'Pelatihan Menjahit Lanjutan',
                  },
                  {
                    id: 'Pelatihan Menghias Kue',
                    nama: 'Pelatihan Menghias Kue',
                  },
                  {
                    id: 'Pelatihan Desain Kemasan',
                    nama: 'Pelatihan Desain Kemasan',
                  },
                  {
                    id: 'Pelatihan Teknis Engangement Customer',
                    nama: 'Pelatihan Teknis Engangement Customer',
                  },
                  {
                    id: 'Pelatihan Story Telling Produk/Usaha',
                    nama: 'Pelatihan Story Telling Produk/Usaha',
                  },
                  {
                    id: 'Pelatihan Pencatatan Laporan Keuangan Digital',
                    nama: 'Pelatihan Pencatatan Laporan Keuangan Digital',
                  },
                  { id: 'Pelatihan Perpajakan', nama: 'Pelatihan Perpajakan' },
                  {
                    id: 'Pelatihan Standar Keamanan Pangan',
                    nama: 'Pelatihan Standar Keamanan Pangan',
                  },
                ],
              },
              {
                idKategori: 'PENDAMPINGAN',
                value: [
                  {
                    id: 'Pendampingan Sertifikasi Halal',
                    nama: 'Pendampingan Sertifikasi Halal',
                  },
                  {
                    id: 'Pendampingan Sertifikat PIRT',
                    nama: 'Pendampingan Sertifikat PIRT',
                  },
                  { id: 'Pendampingan HAKI', nama: 'Pendampingan HAKI' },
                  {
                    id: 'Pelatihan Desain Kemasan',
                    nama: 'Pelatihan Desain Kemasan',
                  },
                  {
                    id: 'Fasilitasi Foto Produk',
                    nama: 'Fasilitasi Foto Produk',
                  },
                  {
                    id: 'Fasilitasi Desain Kemasan',
                    nama: 'Fasilitasi Desain Kemasan',
                  },
                  {
                    id: 'Pendampingan Pendirian Perusahaan Perseorangan',
                    nama: 'Pendampingan Pendirian Perusahaan Perseorangan',
                  },
                  {
                    id: 'Pendampingan Pendaftaran E-Order',
                    nama: 'Pendampingan Pendaftaran E-Order',
                  },
                  {
                    id: 'Pendampingan Administrasi Perpajakan (Pembuatan NPWP, Laporan SPT Masa dan SPT Tahunan)',
                    nama: 'Pendampingan Administrasi Perpajakan (Pembuatan NPWP, Laporan SPT Masa dan SPT Tahunan)',
                  },
                ],
              },
              {
                idKategori: 'PERIZINAN',
                value: [
                  {
                    id: 'Fasilitasi Pembuatan NIB',
                    nama: 'Fasilitasi Pembuatan NIB',
                  },
                  {
                    id: 'Fasilitasi Halal gratis',
                    nama: 'Fasilitasi Halal gratis',
                  },
                  {
                    id: 'Fasilitasi HAKI gratis',
                    nama: 'Fasilitasi HAKI gratis',
                  },
                  {
                    id: 'Fasilitasi PIRT gratis',
                    nama: 'Fasilitasi PIRT gratis',
                  },
                  {
                    id: 'Fasilitasi MD Gratis',
                    nama: 'Fasilitasi MD Gratis',
                  },
                ],
              },
              {
                idKategori: 'PEMASARAN',
                value: [
                  {
                    id: 'Fasilitasi Bazar tingkat Kecamatan',
                    nama: 'Fasilitasi Bazar tingkat Kecamatan',
                  },
                  {
                    id: 'Fasilitasi Bazar tingkat Wilayah/Kota/Provinsi',
                    nama: 'Fasilitasi Bazar tingkat Wilayah/Kota/Provinsi',
                  },
                  {
                    id: 'Fasilitasi Bazar Tingkat Nasional/Internasional',
                    nama: 'Fasilitasi Bazar Tingkat Nasional/Internasional',
                  },
                  {
                    id: 'Fasilitasi Kerjasama dengan Minimarket/Supermarket',
                    nama: 'Fasilitasi Kerjasama dengan Minimarket/Supermarket',
                  },
                ],
              },
              {
                idKategori: 'PELAPORAN KEUANGAN',
                value: [
                  {
                    id: 'Fasilitasi kerjasama dengan Aplikator Keuangan',
                    nama: 'Fasilitasi kerjasama dengan Aplikator Keuangan',
                  },
                ],
              },
              {
                idKategori: 'PERMODALAN',
                value: [
                  {
                    id: 'Fasilitasi Pinjaman KUR',
                    nama: 'Fasilitasi Pinjaman KUR',
                  },
                  {
                    id: 'Fasilitasi Bantuan Pemerintah Untuk Usaha Mikro',
                    nama: 'Fasilitasi Bantuan Pemerintah Untuk Usaha Mikro',
                  },
                ],
              },
            ],
            rekomendasiPelatihan: [],
          },
        ],
        rekomendasiBelumPunyaUsaha: [
          {
            selectedKategoriPelatihan: null,
            selectedPelatihan: null,
            user_id: null,
            kategoriPelatihan: [
              { id: 'PELATIHAN  DASAR HARD SKILL', nama: 'PELATIHAN  DASAR HARD SKILL' },
              { id: 'PELATIHAN DASAR SOFT SKILL', nama: 'PELATIHAN DASAR SOFT SKILL' }
            ],
            dataRekomendasiPelatihan: [
              {
                idKategori: 'PELATIHAN  DASAR HARD SKILL',
                value: [
                  { id: 'Pelatihan Makanan dan Minuman', nama: 'Pelatihan Makanan dan Minuman' },
                  {
                    id: 'Pelatihan Menjahit Dasar',
                    nama: 'Pelatihan Menjahit Dasar',
                  },
                  {
                    id: 'Pelatihan Kerajinan',
                    nama: 'Pelatihan Kerajinan',
                  },
                  {
                    id: 'Pelatihan Service Handphone',
                    nama: 'Pelatihan Service Handphone',
                  },
                  {
                    id: 'Pelatihan Salon',
                    nama: 'Pelatihan Salon',
                  },
                  {
                    id: 'Pelatihan Menyablon',
                    nama: 'Pelatihan Menyablon',
                  },
                ],
              },
              {
                idKategori: 'PELATIHAN DASAR SOFT SKILL',
                value: [
                  {
                    id: 'Mindset Kewirausahaan',
                    nama: 'Mindset Kewirausahaan',
                  },
                  {
                    id: 'Manajemen Kewirausahaan (basic)',
                    nama: 'Manajemen Kewirausahaan (basic)',
                  },
                  { id: 'Teknis Pemasaran Digital', nama: 'Teknis Pemasaran Digital' },
                  {
                    id: 'Teknis Promosi Produk/ jasa secara Konvensional dan Digital (Whatsapp, IG, Tiktok)',
                    nama: 'Teknis Promosi Produk/ jasa secara Konvensional dan Digital (Whatsapp, IG, Tiktok)',
                  }
                ],
              }
            ],
            rekomendasiPelatihan: [],
          },
        ],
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
        pendidikan: null,
      },
      penghargaan: [],
      selectedImage: null,
      mainImage: null,
      selectedPelatihan: null,
      selectedKategoriPelatihan: null,
      user_id: null,
      loadingRekomendasiPelatihan: false,
      statistikData: {
        total_peserta:0,
        peserta_sudah_punya_usaha:0,
        peserta_tidak_punya_usaha:0,
        peserta_terverifikasi:0,
        peserta_belum_verifikasi:0,
        sudah_rekomendasi:0,
        belum_rekomendasi:0
      }
    }
  },
  computed: {
    lebihDariSatu() {
      if (this.model.rekomendasi.length > 1) return true
      return false
    },
    lebihDariSatuBelumPunyaUsaha() {
      if (this.model.rekomendasiBelumPunyaUsaha.length > 1) return true
      return false
    }
  },
  mounted() {
    if (!this.$app.user.can('Verifikasi Katalog Peserta')) {
      this.fields.shift()
    }
    this.fetchDataStatistik()
  },
  methods: {
    resetRekomenasi(isHaveUsaha = true) {
      if(isHaveUsaha) {
        this.model.rekomendasi = [{
          selectedKategoriPelatihan: null,
          selectedPelatihan: null,
          user_id: null,
          kategoriPelatihan: [
            { id: 'PELATIHAN LANJUTAN', nama: 'PELATIHAN LANJUTAN' },
            { id: 'PENDAMPINGAN', nama: 'PENDAMPINGAN' },
            { id: 'PERIZINAN', nama: 'PERIZINAN' },
            { id: 'PEMASARAN', nama: 'PEMASARAN' },
            { id: 'PELAPORAN KEUANGAN', nama: 'PELAPORAN KEUANGAN' },
            { id: 'PERMODALAN', nama: 'PERMODALAN' },
          ],
          dataRekomendasiPelatihan: [
            {
              idKategori: 'PELATIHAN LANJUTAN',
              value: [
                { id: 'Pelatihan Membatik', nama: 'Pelatihan Membatik' },
                {
                  id: 'Pelatihan Menjahit Lanjutan',
                  nama: 'Pelatihan Menjahit Lanjutan',
                },
                { id: 'Pelatihan Menghias Kue', nama: 'Pelatihan Menghias Kue' },
                {
                  id: 'Pelatihan Desain Kemasan',
                  nama: 'Pelatihan Desain Kemasan',
                },
                {
                  id: 'Pelatihan Teknis Engangement Customer',
                  nama: 'Pelatihan Teknis Engangement Customer',
                },
                {
                  id: 'Pelatihan Story Telling Produk/Usaha',
                  nama: 'Pelatihan Story Telling Produk/Usaha',
                },
                {
                  id: 'Pelatihan Pencatatan Laporan Keuangan Digital',
                  nama: 'Pelatihan Pencatatan Laporan Keuangan Digital',
                },
                { id: 'Pelatihan Perpajakan', nama: 'Pelatihan Perpajakan' },
                {
                  id: 'Pelatihan Standar Keamanan Pangan',
                  nama: 'Pelatihan Standar Keamanan Pangan',
                },
              ],
            },
            {
              idKategori: 'PENDAMPINGAN',
              value: [
                {
                  id: 'Pendampingan Sertifikasi Halal',
                  nama: 'Pendampingan Sertifikasi Halal',
                },
                {
                  id: 'Pendampingan Sertifikat PIRT',
                  nama: 'Pendampingan Sertifikat PIRT',
                },
                { id: 'Pendampingan HAKI', nama: 'Pendampingan HAKI' },
                {
                  id: 'Pelatihan Desain Kemasan',
                  nama: 'Pelatihan Desain Kemasan',
                },
                {
                  id: 'Fasilitasi Foto Produk',
                  nama: 'Fasilitasi Foto Produk',
                },
                {
                  id: 'Fasilitasi Desain Kemasan',
                  nama: 'Fasilitasi Desain Kemasan',
                },
                {
                  id: 'Pendampingan Pendirian Perusahaan Perseorangan',
                  nama: 'Pendampingan Pendirian Perusahaan Perseorangan',
                },
                {
                  id: 'Pendampingan Pendaftaran E-Order',
                  nama: 'Pendampingan Pendaftaran E-Order',
                },
                {
                  id: 'Pendampingan Administrasi Perpajakan (Pembuatan NPWP, Laporan SPT Masa dan SPT Tahunan)',
                  nama: 'Pendampingan Administrasi Perpajakan (Pembuatan NPWP, Laporan SPT Masa dan SPT Tahunan)',
                },
              ],
            },
            {
              idKategori: 'PERIZINAN',
              value: [
                {
                  id: 'Fasilitasi Pembuatan NIB',
                  nama: 'Fasilitasi Pembuatan NIB',
                },
                {
                  id: 'Fasilitasi Halal gratis',
                  nama: 'Fasilitasi Halal gratis',
                },
                { id: 'Fasilitasi HAKI gratis', nama: 'Fasilitasi HAKI gratis' },
                { id: 'Fasilitasi PIRT gratis', nama: 'Fasilitasi PIRT gratis' },
                {
                  id: 'Fasilitasi MD Gratis',
                  nama: 'Fasilitasi MD Gratis',
                },
              ],
            },
            {
              idKategori: 'PEMASARAN',
              value: [
                {
                  id: 'Fasilitasi Bazar tingkat Kecamatan',
                  nama: 'Fasilitasi Bazar tingkat Kecamatan',
                },
                {
                  id: 'Fasilitasi Bazar tingkat Wilayah/Kota/Provinsi',
                  nama: 'Fasilitasi Bazar tingkat Wilayah/Kota/Provinsi',
                },
                {
                  id: 'Fasilitasi Bazar Tingkat Nasional/Internasional',
                  nama: 'Fasilitasi Bazar Tingkat Nasional/Internasional',
                },
                {
                  id: 'Fasilitasi Kerjasama dengan Minimarket/Supermarket',
                  nama: 'Fasilitasi Kerjasama dengan Minimarket/Supermarket',
                },
              ],
            },
            {
              idKategori: 'PELAPORAN KEUANGAN',
              value: [
                {
                  id: 'Fasilitasi kerjasama dengan Aplikator Keuangan',
                  nama: 'Fasilitasi kerjasama dengan Aplikator Keuangan',
                },
              ],
            },
            {
              idKategori: 'PERMODALAN',
              value: [
                {
                  id: 'Fasilitasi Pinjaman KUR',
                  nama: 'Fasilitasi Pinjaman KUR',
                },
                {
                  id: 'Fasilitasi Bantuan Pemerintah Untuk Usaha Mikro',
                  nama: 'Fasilitasi Bantuan Pemerintah Untuk Usaha Mikro',
                },
              ],
            },
          ],
          rekomendasiPelatihan: [],
        }]
      } else {
        this.model.rekomendasiBelumPunyaUsaha = [{
          selectedKategoriPelatihan: null,
          selectedPelatihan: null,
          user_id: null,
          kategoriPelatihan: [
            { id: 'PELATIHAN  DASAR HARD SKILL', nama: 'PELATIHAN  DASAR HARD SKILL' },
            { id: 'PELATIHAN DASAR SOFT SKILL', nama: 'PELATIHAN DASAR SOFT SKILL' }
          ],
          dataRekomendasiPelatihan: [
            {
              idKategori: 'PELATIHAN  DASAR HARD SKILL',
              value: [
                { id: 'Pelatihan Makanan dan Minuman', nama: 'Pelatihan Makanan dan Minuman' },
                {
                  id: 'Pelatihan Menjahit Dasar',
                  nama: 'Pelatihan Menjahit Dasar',
                },
                {
                  id: 'Pelatihan Kerajinan',
                  nama: 'Pelatihan Kerajinan',
                },
                {
                  id: 'Pelatihan Service Handphone',
                  nama: 'Pelatihan Service Handphone',
                },
                {
                  id: 'Pelatihan Salon',
                  nama: 'Pelatihan Salon',
                },
                {
                  id: 'Pelatihan Menyablon',
                  nama: 'Pelatihan Menyablon',
                },
              ],
            },
            {
              idKategori: 'PELATIHAN DASAR SOFT SKILL',
              value: [
                {
                  id: 'Mindset Kewirausahaan',
                  nama: 'Mindset Kewirausahaan',
                },
                {
                  id: 'Manajemen Kewirausahaan (basic)',
                  nama: 'Manajemen Kewirausahaan (basic)',
                },
                { id: 'Teknis Pemasaran Digital', nama: 'Teknis Pemasaran Digital' },
                {
                  id: 'Teknis Promosi Produk/ jasa secara Konvensional dan Digital (Whatsapp, IG, Tiktok)',
                  nama: 'Teknis Promosi Produk/ jasa secara Konvensional dan Digital (Whatsapp, IG, Tiktok)',
                }
              ],
            }
          ],
          rekomendasiPelatihan: [],
        }]
      }
    },
    addRekomendasi(isHaveUsaha = true) {
      if(isHaveUsaha) {
        this.model.rekomendasi.push({
          selectedKategoriPelatihan: null,
          selectedPelatihan: null,
          user_id: null,
          kategoriPelatihan: [
            { id: 'PELATIHAN LANJUTAN', nama: 'PELATIHAN LANJUTAN' },
            { id: 'PENDAMPINGAN', nama: 'PENDAMPINGAN' },
            { id: 'PERIZINAN', nama: 'PERIZINAN' },
            { id: 'PEMASARAN', nama: 'PEMASARAN' },
            { id: 'PELAPORAN KEUANGAN', nama: 'PELAPORAN KEUANGAN' },
            { id: 'PERMODALAN', nama: 'PERMODALAN' },
          ],
          dataRekomendasiPelatihan: [
            {
              idKategori: 'PELATIHAN LANJUTAN',
              value: [
                { id: 'Pelatihan Membatik', nama: 'Pelatihan Membatik' },
                {
                  id: 'Pelatihan Menjahit Lanjutan',
                  nama: 'Pelatihan Menjahit Lanjutan',
                },
                { id: 'Pelatihan Menghias Kue', nama: 'Pelatihan Menghias Kue' },
                {
                  id: 'Pelatihan Desain Kemasan',
                  nama: 'Pelatihan Desain Kemasan',
                },
                {
                  id: 'Pelatihan Teknis Engangement Customer',
                  nama: 'Pelatihan Teknis Engangement Customer',
                },
                {
                  id: 'Pelatihan Story Telling Produk/Usaha',
                  nama: 'Pelatihan Story Telling Produk/Usaha',
                },
                {
                  id: 'Pelatihan Pencatatan Laporan Keuangan Digital',
                  nama: 'Pelatihan Pencatatan Laporan Keuangan Digital',
                },
                { id: 'Pelatihan Perpajakan', nama: 'Pelatihan Perpajakan' },
                {
                  id: 'Pelatihan Standar Keamanan Pangan',
                  nama: 'Pelatihan Standar Keamanan Pangan',
                },
              ],
            },
            {
              idKategori: 'PENDAMPINGAN',
              value: [
                {
                  id: 'Pendampingan Sertifikasi Halal',
                  nama: 'Pendampingan Sertifikasi Halal',
                },
                {
                  id: 'Pendampingan Sertifikat PIRT',
                  nama: 'Pendampingan Sertifikat PIRT',
                },
                { id: 'Pendampingan HAKI', nama: 'Pendampingan HAKI' },
                {
                  id: 'Pelatihan Desain Kemasan',
                  nama: 'Pelatihan Desain Kemasan',
                },
                {
                  id: 'Fasilitasi Foto Produk',
                  nama: 'Fasilitasi Foto Produk',
                },
                {
                  id: 'Fasilitasi Desain Kemasan',
                  nama: 'Fasilitasi Desain Kemasan',
                },
                {
                  id: 'Pendampingan Pendirian Perusahaan Perseorangan',
                  nama: 'Pendampingan Pendirian Perusahaan Perseorangan',
                },
                {
                  id: 'Pendampingan Pendaftaran E-Order',
                  nama: 'Pendampingan Pendaftaran E-Order',
                },
                {
                  id: 'Pendampingan Administrasi Perpajakan (Pembuatan NPWP, Laporan SPT Masa dan SPT Tahunan)',
                  nama: 'Pendampingan Administrasi Perpajakan (Pembuatan NPWP, Laporan SPT Masa dan SPT Tahunan)',
                },
              ],
            },
            {
              idKategori: 'PERIZINAN',
              value: [
                {
                  id: 'Fasilitasi Pembuatan NIB',
                  nama: 'Fasilitasi Pembuatan NIB',
                },
                {
                  id: 'Fasilitasi Halal gratis',
                  nama: 'Fasilitasi Halal gratis',
                },
                { id: 'Fasilitasi HAKI gratis', nama: 'Fasilitasi HAKI gratis' },
                { id: 'Fasilitasi PIRT gratis', nama: 'Fasilitasi PIRT gratis' },
                {
                  id: 'Fasilitasi MD Gratis',
                  nama: 'Fasilitasi MD Gratis',
                },
              ],
            },
            {
              idKategori: 'PEMASARAN',
              value: [
                {
                  id: 'Fasilitasi Bazar tingkat Kecamatan',
                  nama: 'Fasilitasi Bazar tingkat Kecamatan',
                },
                {
                  id: 'Fasilitasi Bazar tingkat Wilayah/Kota/Provinsi',
                  nama: 'Fasilitasi Bazar tingkat Wilayah/Kota/Provinsi',
                },
                {
                  id: 'Fasilitasi Bazar Tingkat Nasional/Internasional',
                  nama: 'Fasilitasi Bazar Tingkat Nasional/Internasional',
                },
                {
                  id: 'Fasilitasi Kerjasama dengan Minimarket/Supermarket',
                  nama: 'Fasilitasi Kerjasama dengan Minimarket/Supermarket',
                },
              ],
            },
            {
              idKategori: 'PELAPORAN KEUANGAN',
              value: [
                {
                  id: 'Fasilitasi kerjasama dengan Aplikator Keuangan',
                  nama: 'Fasilitasi kerjasama dengan Aplikator Keuangan',
                },
              ],
            },
            {
              idKategori: 'PERMODALAN',
              value: [
                {
                  id: 'Fasilitasi Pinjaman KUR',
                  nama: 'Fasilitasi Pinjaman KUR',
                },
                {
                  id: 'Fasilitasi Bantuan Pemerintah Untuk Usaha Mikro',
                  nama: 'Fasilitasi Bantuan Pemerintah Untuk Usaha Mikro',
                },
              ],
            },
          ],
          rekomendasiPelatihan: [],
        })
      } else {
        this.model.rekomendasiBelumPunyaUsaha.push({
          selectedKategoriPelatihan: null,
          selectedPelatihan: null,
          user_id: null,
          kategoriPelatihan: [
            { id: 'PELATIHAN  DASAR HARD SKILL', nama: 'PELATIHAN  DASAR HARD SKILL' },
            { id: 'PELATIHAN DASAR SOFT SKILL', nama: 'PELATIHAN DASAR SOFT SKILL' }
          ],
          dataRekomendasiPelatihan: [
            {
              idKategori: 'PELATIHAN  DASAR HARD SKILL',
              value: [
                { id: 'Pelatihan Makanan dan Minuman', nama: 'Pelatihan Makanan dan Minuman' },
                {
                  id: 'Pelatihan Menjahit Dasar',
                  nama: 'Pelatihan Menjahit Dasar',
                },
                {
                  id: 'Pelatihan Kerajinan',
                  nama: 'Pelatihan Kerajinan',
                },
                {
                  id: 'Pelatihan Service Handphone',
                  nama: 'Pelatihan Service Handphone',
                },
                {
                  id: 'Pelatihan Salon',
                  nama: 'Pelatihan Salon',
                },
                {
                  id: 'Pelatihan Menyablon',
                  nama: 'Pelatihan Menyablon',
                },
              ],
            },
            {
              idKategori: 'PELATIHAN DASAR SOFT SKILL',
              value: [
                {
                  id: 'Mindset Kewirausahaan',
                  nama: 'Mindset Kewirausahaan',
                },
                {
                  id: 'Manajemen Kewirausahaan (basic)',
                  nama: 'Manajemen Kewirausahaan (basic)',
                },
                { id: 'Teknis Pemasaran Digital', nama: 'Teknis Pemasaran Digital' },
                {
                  id: 'Teknis Promosi Produk/ jasa secara Konvensional dan Digital (Whatsapp, IG, Tiktok)',
                  nama: 'Teknis Promosi Produk/ jasa secara Konvensional dan Digital (Whatsapp, IG, Tiktok)',
                }
              ],
            }
          ],
          rekomendasiPelatihan: [],
        })
      }
    },
    removeRekomendasi(item, isHaveUsaha = true) {
      if(isHaveUsaha){
        let index = this.model.rekomendasi.indexOf(item)
        this.model.rekomendasi.splice(index, 1)
      } else {
        let index = this.model.rekomendasiBelumPunyaUsaha.indexOf(item)
        this.model.rekomendasiBelumPunyaUsaha.splice(index, 1)
      }
    },
    setPilihanPelatihan(index, isHaveUsaha = true) {
      if(isHaveUsaha) {
        let filter = _.find(
          this.model.rekomendasi[index].dataRekomendasiPelatihan,
          ['idKategori', this.model.rekomendasi[index].selectedKategoriPelatihan]
        )
        this.model.rekomendasi[index].rekomendasiPelatihan = filter.value
      } else {
         let filter = _.find(
          this.model.rekomendasiBelumPunyaUsaha[index].dataRekomendasiPelatihan,
          ['idKategori', this.model.rekomendasiBelumPunyaUsaha[index].selectedKategoriPelatihan]
        )
        this.model.rekomendasiBelumPunyaUsaha[index].rekomendasiPelatihan = filter.value
      }
    },
    setLocalDate(param) {
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      }
      return new Date(param).toLocaleDateString('id-ID', options)
    },
    async showDialog(item) {
      // this.fetchKategoriPemasaran()
      this.showModal = true
      this.loading = true
     
      this.user_id = item.user_id
      this.user_profil_id = item.user_profil_id
      this.fetchPenghargaanUsaha(item.user_profil_id)
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.profil-usaha.view_profil`, {
            profil_usaha: item.id,
          })
        )
        this.selectedProfil = data.data
        // set state verifikasi alamat usaha online
        this.model.verifAlamatUsahaOnline = data.data.alamat_usaha_online
        this.model.verifProduk = data.data.produk
        // set state identias pengusaha
        this.identitasPengusaha = data.data.user.profil
        this.loading = false
      } catch (error) {
        this.loading = false
        if (typeof error.response !== 'undefined') {
          this.$app.error(error.response.message)
        }
      }
    },
    async showDialogNoUsaha(item) {
      this.showModalNoUsaha = true
      this.loading = true
      this.user_id = item.user_id
      try {
        let { data } = await this.$http.get(
          this.$app.route(`admin.profil-usaha.view-profil-peserta`, {
            id: item.user_id,
          })
        )
        this.identitasPengusaha = data.data.profil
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
        .then((response) => {
          this.penghargaan = response.data.data
        })
        .catch((error) => {
          this.$app.error(error)
        })
    },
    async FilterStatus(message) {
      this.args = { status: message }
      this.onContextChanged()
    },
    async onSubmitRekomendasiPelatihan(isHaveUsaha = true) {
      this.loadingRekomendasiPelatihan = true
      let formData = this.$app.objectToFormData(this.model)
      formData.append(`user_id`, this.user_id)
      formData.append(`is_have_usaha`, isHaveUsaha)
      try {
        let action = this.$app.route('admin.profil-usaha.rekomendasi-pelatihan')
        let { data } = await this.$http.post(action, formData)
        this.loadingRekomendasiPelatihan = false
        this.selectedPelatihan = null
        this.showModal = false
        this.showModalNoUsaha = false
        isHaveUsaha ? this.resetRekomenasi() : this.resetRekomenasi(false);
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
      // if (!this.$app.user.is_pimpinan) this.$refs.statistikKatalog.refresh()
      this.onContextChanged()
    },
    setArgs(val) {
      // console.log(val);
      // if (val) {
      this.args = val
      // console.log(this.args);
      // }
      this.onRefresh()
    },
    urlDownload(row) {
      return `${this.$app.frontend}/download/profil-peserta/${row.user_id}`
    },
    async fetchDataStatistik() {
      this.loading = true
      this.$http.get(
        route('admin.dashboard.statistik-rekomendasi-peserta')
      ).then(data => {
        this.statistikData = data.data
      }).catch(error => {
        this.$app.error(error)
      }).finally(()=> this.loading = false)
    },
  },
  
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
.dashboard-jakpreneur {
  .dashb-icon {
    position: relative;
    overflow: hidden;
    &.slashed-right {
      &::before {
        position: absolute;
        bottom: 0;
        left: -18px;
        content: '';
        height: 100%;
        width: 100%;
        border-right: 5.5px solid rgb(220, 220, 220);
        transform: skew(45deg);
      }
    }
    &.slashed-left {
      &::after {
        position: absolute;
        bottom: 0;
        left: -18px;
        content: '';
        height: 100%;
        width: 100%;
        border-right: 5.5px solid rgb(220, 220, 220);
        transform: skew(-45deg);
      }
    }
    &--gray {
      color: rgb(195, 195, 195);
    }
    &--gray-light {
      color: rgb(220, 220, 220);
    }
  }
}
#dashboard-verifikasi {
  .card {
    &--orange {
      color: var(--white);
      background: rgba(var(--brand-color), 0.85);
    }
  }
  .dashboard-content {
    margin-top: 0.8rem;
    .data-group {
      padding: 0.4rem 0;
      font-size: 0.9rem;
      .can-detail {
        color: var(--primary);
        &:hover {
          // text-decoration: underline;
          font-weight: 500;
          cursor: pointer;
        }
      }
      .total {
        font-weight: 600;
      }
    }
  }
}
</style>
