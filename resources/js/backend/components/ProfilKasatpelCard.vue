<template>
  <div class="container" style="min-width: 440px;">
    <div class="row">
      <div class="col-12 p-0">
        <div class="card mb-0 p-1">
          <div class="card-block">
            <div class="row">
              <div class="col-md-4 col-sm-4 text-center">
                <img
                  class="btn-md"
                  :src="avatar"
                  alt
                  style="border-radius:50%;"
                />
              </div>
              <div class="col-md-8 col-sm-8 text-left">
                <h2 class="card-title" style="text-indent: -66px; margin-left: 66px;"><strong>{{ nama }}</strong></h2>
                <div class="card-text">
                  <strong>NRK:</strong> {{ nrk }}
                </div>
                <div class="card-text">
                  <strong>Email:</strong> {{ email }}
                </div>
                <div class="card-text">
                  <strong>Telepon:</strong> {{ telepon }}
                </div>
                <div class="card-text" v-if="skpd">
                  <strong>SKPD:</strong> {{ skpd }}
                </div>
                <div class="card-text" v-if="tahun">
                  <strong>Tahun Aktif:</strong> {{ tahun }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ProfilKasatpelCard',
  props: {
    pid: {
      type: Number,
      required: true
    },
    nama: {
      type: String,
      default: ''
    },
    nrk: {
      type: String,
      default: ''
    },
    telepon: {
      type: String,
      default: ''
    },
    email: {
      type: String,
      default: ''
    },
    kode: {
      type: String,
      default: ''
    },
    skpd: {
      type: String,
      default: ''
    },
    tahun: {
      type: String,
      default: ''
    }
  },
  data() {
    return {
      avatar: null,
    }
  },
  created() {
    this.getAvatar(this.pid);
  },
  methods: {
    async getAvatar(id) {
      let { data } = await this.$http.get(this.$app.route(`admin.kasatpel.avatar`,{kasatpel: id}))
      this.avatar = data
      // Vue.set(this.avatar, id, data)
    }
  }
}
</script>

<style lang="scss" scoped>
.btn {
  border-radius: 0;
}
.btn-md {
  border-width: 0;
  outline: none;
  border-radius: 0;
  box-shadow: 2px 2px 2px rgba(0, 0, 0, 0.6);
  cursor: pointer;
}
</style>
