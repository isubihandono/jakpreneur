<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col sm="12">
          <b-card class="m-0">
            <template slot="header">
              <h3 class="card-title px-0">
                <i class="fe fe-eye"></i>
                Detail Pengajuan Pendampingan Nomor #{{ item.id }}
              </h3>
            </template>
            <b-row>
              <b-col sm="12" class="text-center">
                <b-img
                  rounded
                  thumbnail
                  fluid
                  :src="item.peserta.photo"
                ></b-img>
                <h6 class="p-2">{{ item.peserta.nama }}</h6>
              </b-col>
              <b-col sm="12">
                <b-form-group :label-cols="4">
                  <template slot="label">
                    Tanggal Permohonan <span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <p class="rounded border px-3 py-2">
                        {{ item.pendampingan.created_at }}
                      </p>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group :label-cols="4">
                  <template slot="label">
                    Jenis Pendampingan<span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <p class="rounded border px-3 py-2">
                        {{ _.get(item, 'pendampingan.jenis.nama') }}
                      </p>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group :label-cols="4">
                  <template slot="label">
                    Keterangan Permohonan<span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <p class="rounded border px-3 py-2">
                        {{ _.get(item, 'pendampingan.deskripsi') }}
                      </p>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group :label-cols="4">
                  <template slot="label">
                    Status<span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <b-badge
                        pill
                        v-if="item.pendampingan.status == 'menunggu'"
                        class="text-uppercase p-2 shadow btn-bitbucket"
                      >
                        Menunggu
                      </b-badge>
                      <b-badge
                        pill
                        v-if="item.pendampingan.status == 'ditindaklanjuti'"
                        class="text-uppercase p-2 shadow btn-green"
                      >
                        Sudah ditindaklanjuti
                      </b-badge>
                      <b-badge
                        pill
                        v-if="item.pendampingan.status == 'selesai'"
                        class="text-uppercase p-2 shadow btn-grey"
                      >
                        Selesai
                      </b-badge>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group :label-cols="4">
                  <template slot="label">
                    Tindaklanjut Pendamping<span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <p class="rounded border px-3 py-2">
                        {{ _.get(item, 'deskripsi') }}
                      </p>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group :label-cols="4">
                  <template slot="label">
                    Tanggal Ditindaklanjuti <span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <p class="rounded border px-3 py-2">
                        {{ _.get(item, 'created_at') }}
                      </p>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group label-for="rating" :label-cols="4">
                  <template slot="label">
                    Rating Kepuasan Pendampingan<span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <star-rating
                        :rating="parseInt(item.rating)"
                        :read-only="true"
                        :increment="1"
                        :show-rating="false"
                      ></star-rating>
                    </b-col>
                  </b-row>
                </b-form-group>
                <b-form-group label-for="saran" :label-cols="4">
                  <template slot="label">
                    Kritik dan Saran<span class="float-right">:</span>
                  </template>
                  <b-row>
                    <b-col md="12">
                      <p class="rounded border px-3 py-2">
                        {{ _.get(item, 'saran') }}
                      </p>
                    </b-col>
                  </b-row>
                </b-form-group>
              </b-col>
            </b-row>
            <b-row slot="footer">
              <b-col md>
                <b-button
                  @click.stop="$emit('cancelled', true)"
                  exact
                  class="float-right"
                  variant="danger"
                  size="sm"
                >
                  Tutup
                </b-button>
              </b-col>
            </b-row>
          </b-card>
        </b-col>
      </b-row>
    </form>
  </div>
</template>

<script>
// import { createNamespacedHelpers } from 'vuex'
// const pendampinganStore = createNamespacedHelpers('pendampinganrequest')
import StarRating from 'vue-star-rating'

export default {
  name: 'PendampinganResponseShow',
  components: {
    StarRating,
  },
  props: {
    item: {
      type: Object,
      default: () => {}
    }
  }
}
</script>

<style scoped>
.badge-required {
  border: 1px solid #f46a46 !important;
  background: #fff !important;
  color: #f46a46 !important;
}
</style>
