<template>
  <div>
    <form>
      <b-row class="justify-content-center">
        <b-col xl="12">
          <b-card class="m-0">
            <template slot="header">
              <h3 class="card-title px-0">
                <i class="fe fe-eye"></i>
                Detail Pengajuan Pendampingan Nomor #{{ item.id }}
              </h3>
            </template>
            <b-form-group :label-cols="4">
              <template slot="label">
                Tanggal Permohonan <span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p class="rounded border px-3 py-2">{{ item.created_at }}</p>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="4">
              <template slot="label">
                Jenis Pendampingan<span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p class="rounded border px-3 py-2">{{ _.get(item, 'jenis.nama') }}</p>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="4">
              <template slot="label">
                Keterangan Permohonan<span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p class="rounded border px-3 py-2">{{ _.get(item, 'deskripsi') }}</p>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="4">
              <template slot="label">
                Tindaklanjut Pendamping<span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p v-if="item.response != null" class="rounded border px-3 py-2">{{ _.get(item, 'response.deskripsi') }}</p>
                  <p v-else class="rounded border px-3 py-2 text-muted font-italic">Belum ada tindaklanjut!</p>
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
                    v-if="item.status == 'menunggu'"
                    class="text-uppercase p-2 shadow btn-bitbucket"
                  >
                    Menunggu
                  </b-badge>
                  <b-badge
                    pill
                    v-if="item.status == 'ditindaklanjuti'"
                    class="text-uppercase p-2 shadow btn-green"
                  >
                    Sudah ditindaklanjuti
                  </b-badge>
                  <b-badge
                    pill
                    v-if="item.status == 'selesai'"
                    class="text-uppercase p-2 shadow btn-grey"
                  >
                    Selesai
                  </b-badge>
                </b-col>
              </b-row>
            </b-form-group>
            <b-form-group :label-cols="4">
              <template slot="label">
                Tanggal Ditindaklanjuti <span class="float-right">:</span>
              </template>
              <b-row>
                <b-col md="12">
                  <p v-if="item.response != null" class="rounded border px-3 py-2">{{ _.get(item,'response.created_at') }}</p>
                  <p v-else class="rounded border px-3 py-2 text-muted font-italic">-</p>
                </b-col>
              </b-row>
            </b-form-group>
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

export default {
  name: 'PendampinganRequestShow',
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
