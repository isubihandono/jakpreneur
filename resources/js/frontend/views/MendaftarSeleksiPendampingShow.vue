<template>
  <div v-cloak>
    <section v-if="masihBukaPendafataran" class="fullscreen daftar" style="height: auto;">
      <div class="container container-fullscreen">
        <ve-loading :active="registering || loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
        <transition name="zoom" appear>
          <MendaftarSeleksiPendamping class="plan" @onRegister="registering = $event" :sid="sid"></MendaftarSeleksiPendamping>
        </transition>
      </div>
    </section>
    <section v-else class="fullscreen daftar" style="height: auto;">
      <p class="display-4 p-4 text-center">
        Pendafataran Seleksi tersebut sudah ditutup!
        <br />Untuk informasi coba hubungi SKPD penyelenggara seleksi.
      </p>
    </section>
  </div>
</template>

<script>
import '../../vendor/polo/css/parts/form.css'

export default {
  name: 'MendaftarSeleksiPendampingShow',
  props: ['sid'], //rekrutmen seleksi slug_path
  data() {
    return {
      registering: false,
      loading: false,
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
    }
  },
  computed: {
    //cek apakah seleksi tersebut masih buka pendaftarn
    masihBukaPendafataran() {
      if (this.model.id == null) return true;//agar tidak nampil v-else saat belum ada data
      return this.model.status_registrasi == 'Buka'
    }
  },
  created () {
    this.fetchData()
  },
  methods: {
    async fetchData() {
      this.loading = true
      try {
        let routing = this.$app.route('api.rekrutmen-seleksi.show', {
          record: this.sid
        })
        let { data } = await this.$http.get(routing)
        Object.keys(data).forEach(key => {
          if (key in this.model) {
            this.model[key] = data[key]
          }
        })
      } catch (error) {
        this.$app.error(error)
      }

      this.loading = false
      return false
    }
  }
}
</script>

<style scoped>
.daftar {
  padding-top: 25px;
}

.plan {
  box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
  padding-bottom: 0;
  transition: all 0.3s ease;
}

@media (max-width: 768px) {
  .daftar {
    padding-top: 20px;
  }
}
</style>
