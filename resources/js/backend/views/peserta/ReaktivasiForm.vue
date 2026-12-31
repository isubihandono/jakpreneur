<template>
  <div>
    <!-- <ve-loading
      :active="loading"
      :is-full-screen="false"
      spinner="spinner"
      color="#f46a46"
      size="65"
    ></ve-loading> -->

    <b-form>
      <b-row class="justify-content-center pendaftaran">
        <b-col xl="12">
          <b-card>
            <b-form-group :label-cols="12" id="have-usaha">
              <template slot="label">
                <h3>Update Data Profil Usaha/Reaktivasi</h3>
              </template>
            </b-form-group>

            <WizardStep
              :steps="pages"
              :current-step="currentStep"
              ref="wizardStep"
            >
            </WizardStep>

            <keep-alive>
              <component
                :is="formStepReaktivasi"
                :model="model"
                :selected-page="currentStep"
                :pages="pages"
                :page-name="pageName"
                @have-usaha="haveUsaha"
              ></component>
            </keep-alive>

            <b-row slot="footer">
              <b-col :class="isPopup ? 'text-center' : ''">
                <b-button
                  type="button"
                  variant="success"
                  class="float-left mr-1"
                  v-if="currentStep !== firstStep"
                  size="md"
                  @click="prevPage()"
                ><i class="fe fe-chevron-left"></i> Sebelumnya</b-button
                >
                <b-button
                  type="button"
                  variant="success"
                  class="float-right mr-1"
                  v-if="currentStep !== lastStep"
                  size="md"
                  @click="nextPage()"
                >Selanjutnya <i class="fe fe-chevron-right"></i
                ></b-button>
                <b-button
                  type="button"
                  variant="success"
                  v-if="currentStep === lastStep"
                  size="md"
                  class="float-right"
                  @click="onSubmitReaktivasi()"
                >Simpan</b-button
                >
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </b-form>
  </div>
</template>

<script>
import FormStepReaktivasi from '../parts/FormStepReaktivasi'
import WizardStep from '../../components/Plugins/stepper/WizardStep'
import { Validator } from 'vee-validate'

export default {
  name: 'ReaktivasiForm',
  components: {
    // ProfilMencariKerja,
    // ProfilMeningkatkanUsaha,
    FormStepReaktivasi,
    WizardStep,
  },
  props: {
    isPopup: {
      type: Boolean,
      default: false,
    },
  },
  provide() {
    return {
      ['getParentValidator']: this.$validator,
    }
  },
  data() {
    return {
      loading: false,
      formStepReaktivasi: FormStepReaktivasi,
      //   haveUsaha: true,
      currentStep: 1,
      pageName: 'Peserta',

      pages: [
        {
          id: 1,
          title: 'Identitas Usaha',
          icon: 'fe-codepen',
        },
        {
          id: 2,
          title: 'Identitas Pengusaha',
          icon: 'fe-user',
        },
        // {
        //   id: 3,
        //   title: 'Izin dan Standarisasi Usaha',
        //   icon: 'fe-trending-up',
        // },
        {
          id: 3,
          title: 'Penghargaan Yang Dimiliki',
          icon: 'fe-book-open',
        },
        // {
        //   id: 5,
        //   title: 'Bahan Baku Penolong',
        //   icon: 'fe-book-open'
        // },
        // {
        //   id: 6,
        //   title: 'Produksi',
        //   icon: 'fe-book-open'
        // },
        // {
        //   id: 7,
        //   title: 'Data Tenaga Kerja',
        //   icon: 'fe-book-open'
        // },
        // {
        //   id: 8,
        //   title: 'Proses Produksi',
        //   icon: 'fe-book-open'
        // },
        // {
        //   id: 9,
        //   title: 'Kemitraan',
        //   icon: 'fe-book-open'
        // },
        // {
        //   id: 10,
        //   title: 'Laporan Keuangan Usaha',
        //   icon: 'fe-book-open'
        // },
        // {
        //   id: 11,
        //   title: 'Pembinaan Yang Pernah Diterima',
        //   icon: 'fe-book-open'
        // },
      ],

      model: {
        peserta_id: null,
        alamat_usaha: {
          // id: null,
          // slug_path: null,
          // peserta_id: null,
          // nama_usaha: null,
          jenis_usaha: null,
          status_badan_usaha: null,
          nama_lengkap_perusahaan: null,
          nama_komersil: null,
          nib: null,
          modal_usaha: null,
          total_omset: null,
          tenaga_kerja: null,
          npwp: null,
          mulai_beroperasi: null,
          tempat_usaha: null,
          alamat_usaha: null,
          kelurahan: null,
          kabupaten: null,
          kecamatan: null,
          provinsi: null,
          no_rt: null,
          no_rw: null,
          geotagging: null,
          email: null,
          ponsel: null,
          website_utama: null,
          alamat_rumah: false,
          websites: [{ id: null, jenis: null, url: null }],
          katalog_produks: [
            {
              nama_produk: null,
              deskripsi:null,
              hargaAsli:0,
              harga:0,
              hasDiskon: false,
              diskonIsManual: false,
              diskonPersen: null,
              diskon:null,
              foto_produk: [
                { id: null, file: null },
                { id: null, file: null },
                { id: null, file: null },
                { id: null, file: null },
                { id: null, file: null },
              ],
            },
          ],
          photos: [
            [
              { image_url: null },
              { image_url: null },
              { image_url: null },
              { image_url: null },
              { image_url: null },
            ]
          ],
          images: [],
        },
        identitas_pengusaha: {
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
          whatsapp: null,
          pendidikan: null,
        },
        // izin_standarisasi_usaha: {
        //   pmdn: null,
        //   pirt: null,
        //   bpom: null,
        //   imb: null,
        //   lokasi: null,
        //   gangguan: null,
        //   daftar_perusahaan: null,
        //   jasa_keuangan: null,
        //   koordinat: null,
        //   tdp: null,
        //   lh: null,
        //   esdm: null,
        //   ketengarakerjaan: null,
        //   simpan_pinjam: null,
        //   pupr: null,
        //   transportasi: null,
        //   kesehatan: null,
        //   //
        //   sni: null,
        //   halal: null,
        //   uji_produk: null,
        //   haccp: null,
        //   merek: null,
        //   mitigasi_kebencanaan: null,
        //   iso_9001: null,
        //   iso_22000: null,
        //   iso_14001: null,
        // },
        penghargaan: [{
          jenis: null,
          pemberi: null,
          nama: null,
          tanggal: null,
          dokumen:null,
        }],
        //Blok VI
        bahan_baku: {
          sumber_pembelian: {
            bahan_baku_utama: [
              {
                kuantitas: null,
                satuan: null,
                nilai: null,
                nama_pemasok: null,
                no_telp_pemasok: null,
              },
            ],
            bahan_baku_lainnya: [
              {
                kuantitas: null,
                satuan: null,
                nilai: null,
                nama_pemasok: null,
                no_telp_pemasok: null,
              },
            ],
            bahan_penolong: [
              {
                kuantitas: null,
                satuan: null,
                nilai: null,
                nama_pemasok: null,
                no_telp_pemasok: null,
              },
            ],
            jumlah: null,
          },

          sumber_bahan_baku_skala_usaha: {
            usaha_mikro: {
              jumlah_persen: null,
              jumlah: null,
            },
            usaha_kecil: {
              jumlah_persen: null,
              jumlah: null,
            },
            usaha_menengah: {
              jumlah_persen: null,
              jumlah: null,
            },
            usaha_besar: {
              jumlah_persen: null,
              jumlah: null,
            },
            jumlah: null,
          },

          sumber_bahan_baku_wilayah: {
            dalam_kelurahan: null,
            dalam_kecamatan: null,
            dalam_kota: null,
            dalam_provinsi: null,
            dalam_provinsi_lain: null,
            luar_negeri: [
              {
                kode_negara: null,
                nama_negara: null,
                jumlah_persen: null,
              },
            ],
            jumlah: null,
          },
        },
        produksi: {
          produksi_not_g: {
            data: [
              {
                nama_produk: null,
                kuantitas: null,
                satuan: null,
                nilai_total: null,
              },
            ],
            jumlah: null,
          },
          penjualan_pembelian: {
            nilai_penjualan: null,
            nilai_pembelian: null,
            komisi: null,
            pendapatan_jasa: null,
            laba_kotor: null,
          },
          pendapatan: {
            operasional: null,
            nonoperasional: null,
            subsidi_usaha: null,
            subsidi_fiskal: null,
          },
          pemasaran_produk: {
            rumah_tangga: null,
            usaha_mikro: null,
            usaha_kecil: null,
            usaha_menengah: null,
            usaha_besar: null,
            pemerintah: null,
            jumlah: null,
          },
          pemasaran_produk_wilayah: {
            dalam_kelurahan: null,
            dalam_kecamatan: null,
            dalam_kota: null,
            dalam_provinsi: null,
            dalam_provinsi_lain: null,
            luar_negeri: [
              {
                kode_negara: null,
                nama_negara: null,
                jumlah_persen: null,
              },
            ],
            jumlah: null,
          },
          penjualan: {
            dalam_negeri: null,
            luar_negeri: null,
          },
          metode_pemasaran: {
            digital: null,
            nondigital: null,
            perantara: null,
            vendor_pemerintah_pusat: null,
            vendor_pemerintah_kota: null,
            lainnya: null,
            lain: [{ data: null }],
          },
        },
        tenaga_kerja: {
          jumlah: {
            yang_dibayar: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            yang_tidak_dibayar: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            total: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
          },
          //Pendidikan
          pendidikan: {
            tidak_sd: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            sd: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            smp: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            sma: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            diploma: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            sarjana: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            magister: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            doktor: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            total: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
          },
          //Balas Jasa pekerja
          balas_jasa: {
            upah: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
            insentif_lainnya: {
              non_disabel: {
                laki_laki: null,
                perempuan: null,
              },
              disabel: {
                laki_laki: null,
                perempuan: null,
              },
              total: null,
            },
          },
          jumlah_kerja: {
            dalam_setahun: null,
            rata_rata_perjam: null,
            rata_rata_perhari: null,
          },
        },
        proses_produksi: {
          penggunaan_teknologi: null,
          sarana: {
            gedung: null,
            gudang: null,
            lantai_jemur: null,
            kendaraan: null,
            mesin: null,
            peralatan: null,
          },
        },
        kemitraan: {
          data: [
            {
              kemitraan: null,
              nama: null,
              alamat: null,
              telepon: null,
              kode_lingkup: null,
              kode_pola: null,
            },
          ],
        },
        keuangan: {
          laporan: null,
          pendapatan: {
            omzet: null,
            operasional: null,
            nonoperasional: null,
            subsidi_usaha: null,
            subsidi_fiskal: null,
          },
          pajak_penghasilan: {
            pph_25: null,
            pph_final: null,
          },
          pengeluaran_umum: {
            bbm: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            batubara: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            lpg: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            biomass: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            pelumas: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            bahan_bakar_lainnya: [
              {
                nama: null,
                satuan: null,
                volume: null,
                nilai: null,
              },
            ],
            //
            listrik: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            gas: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            air: {
              satuan: null,
              volume: null,
              nilai: null,
            },
            telepon: {
              volume: null,
              nilai: null,
            },
            atk: {
              volume: null,
              nilai: null,
            },
            kemasan: {
              volume: null,
              nilai: null,
            },
            admin_bank: {
              volume: null,
              nilai: null,
            },
            nilai_subkontrak: {
              volume: null,
              nilai: null,
            },
            //
            angkutan: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            pembelian_suku_cadang: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            perjalanan_dinas: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            penelitian_pengembangan: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            biaya_jasa: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            bunga_pinjaman: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            bunga_mobilisasi: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            sewa_bangunan: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            sewa_kendaraan: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            pendidikan: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            pajak_barang_jasa: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            penyusutan: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            eksplorasi: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            csr: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            biaya_lainnya: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
            jumlah: {
              nilai_lalu: null,
              nilai_bulan_lalu: null,
            },
          },
          aset: {
            //Asset
            lancar: {
              t_2020: null,
              t_2021: null,
            },
            tetap: {
              t_2020: null,
              t_2021: null,
            },
            porto: {
              t_2020: null,
              t_2021: null,
            },
            pinjam_lancar: {
              t_2020: null,
              t_2021: null,
            },
            pinjam_tidak_lancar: {
              t_2020: null,
              t_2021: null,
            },
            modal_ekuitas: {
              t_2020: null,
              t_2021: null,
            },
            penambahan_barang_modal: {
              t_2020: null,
              t_2021: null,
            },
          },
          //
          anggota_koperasi: null,
          koperasi_diikuti: null,
          //
          pekerjaan_lain: null,
          jenis_pekerjan: null,
        },
        pembinaan: {
          bantuan: {
            teknis_produksi: null,
            pemasaran: null,
            pembiayaan: null,
            ekspor: null,
            digitalisasi: null,
            manajemen: null,
            standarisasi: null,
            hki: null,
            mitigasi: null,
          },
          penyelenggara_bantuan: {
            usaha_sendiri: null,
            pemerintah: null,
            swasta: null,
            lsm: null,
            lainnya: null,
          },
          bantuan_modal: {
            modal_produksi: null,
            pemasaran: null,
            ekspor: null,
            digitalisasi: null,
            standarisasi: null,
            hki: null,
          },
          penyelenggara_bantuan_modal: {
            usaha_sendiri: null,
            pemerintah: null,
            swasta: null,
            lsm: null,
            lainnya: null,
          },
          kebutuhan: {
            aspek_teknis_produksi: null,
            aspek_pemodalan: null,
            aspek_pemasaran: null,
            aspek_lainnya: null,
          },
        },
        // kelompok_sasaran: null,
        // pelatihan: null,
        // antrian: null,

        // pernyataan: 'not_accepted',
        punya_usaha: true,
        is_have_usaha: true,
        haveOmset: false,
        haveAsset: false,
        haveTenagaKerja: false,

        // profil_usaha: {
        //   keterangan: null,
        //   alamat_usaha: null,
        //   kelurahan: null,
        //   kabupaten: null,
        //   kecamatan: null,
        //   provinsi: null,
        //   no_rt: null,
        //   no_rw: null,
        //   geotagging: null,
        //   bantuans: null,
        //   bantuan: null,
        //   bantuan_desc: null,

        // },

        katalog_usaha: {
          id: null,
          peserta_id: null,
          peserta_kelompok_sasaran_id: null,
          profil_usaha_id: null,
          nama_produk: null,
          foto_produk: [
            { id: null, file: null },
            { id: null, file: null },
            { id: null, file: null },
            { id: null, file: null },
            { id: null, file: null },
          ],
          images: [],
          harga_min: 0,
          keterangan: null,
          status: true,
          diskon: false,
          fielddiskon: 0,
          harga_diskon: 0,
        },
      },
      data: []
    }
  },
  computed: {
    firstStep: function () {
      return _.first(this.pages).id
    },
    lastStep: function () {
      return _.last(this.pages).id
    },
    doneStep: function () {
      return _.last(this.pages).id
    },
  },
  watch: {
  },
  async created() {
    await this.fetchDataPeserta()
  },
  methods: {
    onBack() {
      vm.$router.push('/peserta/reaktivasi')
    },

    //Batas Old
    haveUsaha(variable) {
      this.model.is_have_usaha = variable
      this.$refs.wizardStep.haveUsaha(variable)
      //   this.model.kelompok_sasaran = variable ? this.filterKs(3) : this.filterKs(2)
    },
    // filterKs(ks) {
    //   return _.filter(this.kelompokSasaran, {'id': ks}).pop()
    // },
    async nextPage() {
      const vm = this
      if(vm.currentStep == '1'){
        let isValidProfilUsaha = await this.$validator.validateAll()
        if(!isValidProfilUsaha) return false
        // console.log("Update Alamat Usaha")
        vm.currentStep = vm.currentStep + 1
        await this.postProfilUsaha(vm.model.alamat_usaha);
      } else if(vm.currentStep == '2') {
        let isValidIdentitasPengusaha = await this.$validator.validateAll()
        if(!isValidIdentitasPengusaha) return false
        vm.currentStep = vm.currentStep + 1
        // console.log("Identitas Pengsaha")
        await this.postIdentitasPengusaha(vm.model.identitas_pengusaha)
      } else if(vm.currentStep == '3') {
        vm.currentStep = vm.currentStep + 1
        // console.log("Identitas Pengsaha")
        // await this.postIdentitasPengusaha(vm.model.identitas_pengusaha)
      }
      this.$emit('loading', false)
      this.loading = false
      // else if(vm.currentStep == '4'){
      //   console.log(vm.model.izin_standarisasi_usaha)
      //   console.log("Standarisasi Usaha")
      // }
      //   let error = vm.$validator.validateAll()
      //   error.then(result => {
      //     if(result) {
      //       if(vm.currentStep) {
      //         // vm.currentStep = vm.lastStep
      //         vm.currentStep = vm.currentStep+1
      //         const name = _.filter(vm.pages, ['id', vm.currentStep]).pop();
      //         vm.pageName = name.title
      //       }
      //     }
      //   })
    },
    async postProfilUsaha(dataModelUsaha){
      // this.loading = true
      // let isValid = await this.$validator.validateAll()
      // console.log(isValid)
      // return
      // if (!isValid) return false
      try {
        let frm = new FormData()
        let formData = this.$app.objectToFormData(dataModelUsaha, frm)
        formData.append('data', this.data)

        let { data } = await this.$http
          .post(this.$app.route('api.profilusaha.update', {
              user_id: this.$app.user.id,
            }), formData)
          .catch(error => {
            this.loading = false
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
          .finally(() => {
            this.loading = false
          })

        // console.log(data)

      } catch (error) {
        this.$app.error(error)
      }
    },
    async postIdentitasPengusaha(dataModelProfilPeserta){
      this.loading = true
      this.$emit('loading', true)

      let action = this.$app.route('api.profilpeserta.update', {
        user_id: this.$app.user.profil.id,
      })

      let formData = this.$app.objectToFormData(dataModelProfilPeserta)
      formData.append('_method', 'PATCH')

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false
        this.$emit('loading', false)

        // this.$app.noty[data.status](data.message)
      } catch (error) {
        this.loading = false
        this.$emit('loading', false)
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }
        this.$app.error(error)
      }
    },
    async prevPage() {
      if (this.currentStep != this.firstStep) {
        this.currentStep = this.currentStep - 1
        const name = await _.filter(this.pages, ['id', this.currentStep]).pop()
        this.pageName = name.title
      }

      if(this.currentStep == '4'){
        // console.log(vm.model.penghargaan)
        // console.log("Penghargaan")
      }
    },

    async fetchDataPeserta() {
      let peserta = this.$app.user.is_peserta
        ? this.$app.user.profil.slug_path
        : this.peserta
      this.model.peserta_id = peserta
    },

    async onSubmitReaktivasi() {
      this.loading = true
      this.$emit('loading', true)

      await this.postPenghargaanUsaha(this.model.penghargaan)

      //Update Reaktivasi
      let response = await this.$http.get(this.$app.route('api.reaktivasi.update_form', {
        user_id : this.$app.user.id}))
        .catch(error => {
        })
        .finally(() => {
        })


      if(response.data.valid == true){

        this.loading = false
        this.$emit('loading', false)

        let result = await this.$app.swal({
          title: 'Terima Kasih',
          text: 'Selamat Anda Berhasil Melakukan Reaktivasi',
          type: 'success',
          showCancelButton: false,
          confirmButtonColor: '#39d2dd',
          confirmButtonText: 'Menuju Dashboard',
          allowOutsideClick: false
        })

        if (result) {
          this.$router.push('/peserta/beranda')
        }
      }
    },

    async postPenghargaanUsaha(dataModelPenghargaan){
      this.loading = true
      this.$emit('loading', true)

      let action = this.$app.route('api.penghargaanusaha.store', {
        user_id: this.$app.user.profil.id,
      })

      let formData = this.$app.objectToFormData(dataModelPenghargaan)

      try {
        let { data } = await this.$http.post(action, formData)
        this.loading = false
        this.$emit('loading', false)

        // this.$app.noty[data.status](data.message)
      } catch (error) {
        this.loading = false
        this.$emit('loading', false)
        if (error.response.status === 422) {
          this.validation = error.response.data
          return
        }
        this.$app.error(error)
      }
    },
  },
}
</script>

<style>
@media (max-width: 734px) {
  .tooltip {
    display: none;
  }
  .tooltip-arrow {
    display: none;
  }
}
</style>
<style lang="scss">
#kelompok_sasaran {
  label {
    cursor: pointer;
  }
}

.wizard {
  .wizard-item {
    padding: 2rem;
  }
}

#pendaftaran-peserta {
  @media (min-width: 1280px) {
    .modal-xl {
      max-width: 1140px !important;
    }
  }
  // @media (min-width: 576px) {
  //   padding-left: 0 !important;
  //   .modal-dialog {
  //     max-width: 550px;
  //   }
  // }
}
</style>
