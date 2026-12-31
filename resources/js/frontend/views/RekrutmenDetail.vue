<template>
  <div class="rekrutmen-detail">
    <template v-if="$app.recruitment">
      <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
      <section class="pt-3 pb-2">
        <div class="container">
          <div class="page-title text-center" style="width: 100%;">
            <h2 class="jakpreneur-color mt-2 mb-2">DETIL PENGUMUMAN REKRUTMEN PENDAMPING PKT</h2>
          </div>
        </div>
      </section>
      <section id="page-content" class="page-title-center">
        <b-container fluid>
          <div class="mx-5">
            <b-row>
              <b-col lg="6" sm="12" md="12">
                <b-card header-text-variant="white" header-bg-variant="orange-pkt">
                  <template slot="header">
                    <h4 class="card-title text-white float-left" v-text="model.nama"></h4>
                    <b-button
                      v-if="model.status_registrasi == 'Buka'"
                      @click="doConfirm()"
                      size="sm"
                      variant="warning"
                      style="margin: 0; color: rgb(244, 106, 70); font-weight: bold; background-color: #f9ed69;"
                      class="btn btn-pill btn-round float-right"
                    >Mendaftar</b-button>
                  </template>
                  <b-form-group label="Nama SKPD" class="font-weight-bold" horizontal :label-cols="3">
                    <p class="border rounded p-2 font-weight-normal">{{ namaSkpd }}</p>
                  </b-form-group>
                  <b-form-group
                    label="Isi Pengumuman"
                    class="font-weight-bold"
                    horizontal
                    :label-cols="3"
                  >
                    <p class="border rounded p-2 font-weight-normal" v-html="model.isi"></p>
                  </b-form-group>
                  <b-form-group label="Keterangan" class="font-weight-bold" horizontal :label-cols="3">
                    <p class="border rounded p-2 font-weight-normal" v-html="model.keterangan"></p>
                  </b-form-group>
                  <!-- <b-form-group label="File Pengumuman" class="font-weight-bold" horizontal :label-cols="3">
                <b-card v-if="model.has_upload" border-variant="primary" bg-variant="light">
                  <a :href="model.file_url" target="_blank">
                    <fa-icon icon="file-pdf" size="6x" class="p-2"></fa-icon>
                  </a>
                  <p class="card-text">({{ model.file_size | formatSize }})</p>
                </b-card>
                  </b-form-group>-->
                  <hr />
                  <h3 class="card-title">Jadwal dan Tahapan Seleksi</h3>
                  <div class="table-responsive">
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
                      :items="model.tahapan"
                      sort-by="urutan"
                      :sort-desc="false"
                    >
                      <template slot="nomor" slot-scope="row">
                        <span>{{ getRowNumber(row.index) }}</span>
                      </template>
                      <template slot="nama" slot-scope="row">
                        <span v-text="row.value"></span>
                      </template>
                      <template slot="keterangan" slot-scope="row">
                        <p v-html="row.item.keterangan"></p>
                      </template>
                      <template slot="tgl_mulai" slot-scope="row">{{ row.value | formatDate }}</template>
                      <template slot="tgl_selesai" slot-scope="row">{{ row.value | formatDate }}</template>
                      <template slot="tgl_pengumuman" slot-scope="row">{{ row.value | formatDate }}</template>
                      <template slot="aktif" slot-scope="row">
                        <c-switch :checked="row.value" :disabled="true"></c-switch>
                      </template>
                      <template slot="file" slot-scope="row">
                        <a
                          v-if="row.item.has_upload"
                          :href="row.item.file_url"
                          :title="row.item.file_name"
                          role="button"
                          target="_blank"
                        >
                          <fa-icon icon="file-pdf" size="4x" class="p-2"></fa-icon>
                          <p>({{ row.item.file_size | formatSize }})</p>
                        </a>
                      </template>
                    </b-table>
                  </div>
                </b-card>
              </b-col>
              <b-col lg="6" sm="12" md="12">
                <span v-html="model.file_viewer"></span>
              </b-col>
            </b-row>
          </div>
        </b-container>
        <b-modal
          id="modal-confirm"
          size="md"
          title="Konfirmasi"
          centered
          hide-footer
          no-close-on-backdrop
          v-model="showChoice"
        >
          <div class="text-center pl-2 pr-2">
            <h5 class="mb-3 font-weight-normal" style="line-height:20px">Jika NIK Anda sudah pernah terdaftar di Jakpreneur sebelumnya Silahkan klik Login, Jika belum silahkan klik Daftar.</h5>
            <b-row class="btn-groupped">
              <b-col lg="10" class="mx-auto">
                <b-button pill block variant="outline-jakpreneur" @click="doLogin()">Masuk</b-button>
              </b-col>
              <b-col lg="10" class="mx-auto">
                <b-button pill block variant="jakpreneur" @click="goDaftar()" class="mt-2 mb-4">Daftar</b-button>
              </b-col>
            </b-row>
            <div class="mb-3 text-muted"><i>Pendamping eksisting <strong>diwajibkan</strong> untuk mendaftar kembali menggunakan NIK</i></div>
          </div>
        </b-modal>
      </section>
    </template>
    <template v-else>
      <section id="page-content" class="page-title-center">
        <b-container>
          <div class="text-center pb-4">
            <error-message
              code="Mohon maaf"
              message="Saat ini, Rekrutment Pendamping Jakpreneur belum di buka"
              :font-size="20"
              image="/assets/jakpreneur/male-mask.png"
              :image-size="95"
            ></error-message>
          </div>
        </b-container>
      </section>
    </template>
  </div>
</template>

<script>
export default {
  name: 'RekrutmenDetail',
  props: ['id'],
  data() {
    return {
      loading: false,
      showChoice: false,
      model: {
        id: null,
        slug_path: null,
        skpd: null,
        nama: null,
        isi: null,
        keterangan: null,
        tgl_published: null,
        tgl_unpublished: null,
        file_upload: null,
        has_upload: false,
        file_name: null,
        file_size: null,
        file_url: null,
        file_viewer: null,
        tahapan: null,
        status_registrasi: null
      },
      stacked: false,
      fields: [],
      fields_buka: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama',
          label: 'Nama Tahapan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center nowrap',
          sortable: true
        },
        {
          key: 'tgl_pengumuman',
          label: 'Tanggal Pengumuman',
          class: 'text-center nowrap',
          sortable: true
        }
      ],
      fields_tutup: [
        { key: 'nomor', label: 'No', class: 'text-right' },
        {
          key: 'nama',
          label: 'Nama Tahapan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'keterangan',
          label: 'Keterangan',
          class: 'text-left w2',
          sortable: false
        },
        {
          key: 'tgl_mulai',
          label: 'Tanggal Mulai',
          class: 'text-left',
          sortable: true
        },
        {
          key: 'tgl_selesai',
          label: 'Tanggal Selesai',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'tgl_pengumuman',
          label: 'Tanggal Pengumuman',
          class: 'text-center',
          sortable: true
        },
        {
          key: 'file',
          label: 'File Pengumuman',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'jumlah_partisipan',
          label: 'Jumlah Partisipan',
          class: 'text-center',
          sortable: false
        },
        {
          key: 'jumlah_lulus',
          label: 'Jumlah Lulus',
          class: 'text-center',
          sortable: false
        }
      ]
    }
  },
  computed: {
    namaSkpd: function() {
      return this.model.skpd ? this.model.skpd.nama : ''
    }
  },
  created() {
    this.fetchData()
  },
  methods: {
    // Our method to GET results from a Laravel endpoint
    async fetchData() {
      this.loading = true
      try {
        let routing = this.$app.route('api.rekrutmen-seleksi.show', {
          record: this.id
        })
        let { data } = await this.$http.get(routing)
        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
          }
        })
        if (this.model.status_registrasi == 'Buka') {
          this.fields = this.fields_buka
        } else {
          this.fields = this.fields_tutup
        }
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
    },
    getRowNumber(index) {
      return index + 1
    },
    async doDaftar() {
      this.showConfirmation = true
    },
    async doLogin() {
      try {
        let routing = this.$app.route('admin.rekrutmen-seleksi.mendaftar', {
          record: this.id
        })
        let redirectTo = 'rekrutmen-seleksi/mendaftar/'+this.id

        this.$router.push({ name: 'rekrutmen_login', query: { redirect: redirectTo } })
      } catch (error) {
        this.$app.error(error)
      }
    },
    async goDaftar() {
      try {
        this.$router.push({ name: 'rekrutmen_register',params:{sid:this.id} })
      } catch (error) {
        this.$app.error(error)
      }
    },
    async doForget() {
      // this.showConfirmation = true
    },
    async doConfirm() {
      try {
        let choice = await this.$app.swal({
          title: 'Apakah anda yakin?',
          html: 'Pelamar hanya diperkenankan melamar satu kali!<br>Apakah Anda yakin akan melamar ke <br><strong>'+this.model.skpd.nama+'</strong>',
          type: 'question',
          showCloseButton: false,
          showCancelButton: true,
          confirmButtonText: 'Ya, Yakin',
          confirmButtonColor: '#f1c40f',
          cancelButtonText: 'Tidak',
          cancelButtonColor: '#fa4659',
        })

        if (choice.value) {
          this.showChoice = true
        } else {
          if (choice.dismiss == 'cancel') {
            this.$app.swal.close
          } else {
            this.$app.swal.close
          }
        }
      } catch (e) {
        this.$app.error(e)
      }
    },
    async doMendaftar() {
      //emulasikan ajax call
      try {
        let routing = this.$app.route('admin.rekrutmen-seleksi.mendaftar', {
          record: this.id
        })
        let redirectTo = 'rekrutmen-seleksi/mendaftar/'+this.id
        //jika belum login maka arahkan agar login terlebih dahulu
        if (this.isEmptyObject(this.$app.user)) {
          let pilih = await this.$app.swal({
            title:
              'Untuk dapat mendaftar seleksi anda harus login. Jika belum punya login anda dapat mendaftar terlebih dahulu.',
            type: 'info',
            showCloseButton: true,
            showCancelButton: true,
            confirmButtonText: 'Login',
            cancelButtonColor: '#f1c40f',
            cancelButtonText: 'Daftar',
            confirmButtonColor: '#467fcf'
          })
          if (pilih.value) {
            this.$router.push({ name: 'login', query: { redirect: redirectTo } })
          } else {
            if (pilih.dismiss == 'cancel') {
              this.$router.push({ name: 'rekrutmen_register',params:{sid:this.id} })
            } else {
              this.$app.swal.close
            }
          }
        } else {
          this.$router.replace(routing.toString())
        }

        // let reg = await this.$http.get(routing)

        // this.$router.push({ path: '/login' })
      } catch (error) {
        this.$app.error(error)
      }
    }
  }
}
</script>

<style scoped>
.bg-orange-pkt {
  background-color: rgb(244, 106, 70);
}
.nowrap {
  white-space: nowrap;
}
</style>

<style lang="scss">
.rekrutmen-detail {
  font-family: "Raleway", "Helvetica", "Arial", sans-serif !important;
}
.modal-content {
  border: none !important;
  border-radius: 15px !important;

  .modal-header {
    background: transparent !important;
    border-bottom: none;
  }
}
.btn-groupped {
  button {
    text-transform: none !important;
    font-size: 1rem;
  }
}
.outline-btn {
  background: #fff !important;
  color: #26B8F3 !important;
  text-shadow: none !important;

  &:hover {
    background: #26B8F3 !important;
    color: #fff !important;
    border-color: #26B8F3 !important;
  }
}
</style>
