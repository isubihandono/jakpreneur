<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>
    <b-card>
      <h3 class="card-title" slot="header">Detail Event</h3>
      <b-form-group label="Nama Event" label-for="nama_event" :label-cols="3">
        <b-form-input id="nama_event" name="nama_event" v-model="model.nama_event" readonly></b-form-input>
      </b-form-group>
      <b-form-group label="Nama Penyelenggara" label-for="penyelenggara" :label-cols="3">
        <b-form-input id="penyelenggara" name="penyelenggara" v-model="model.nama_penyelenggara" readonly></b-form-input>
      </b-form-group>
      <b-form-group label="Pendaftaran Event" label-for="jadwal_pendaftaran" :label-cols="3">
        <b-form-input id="jadwal_pendaftaran" name="jadwal_pendaftaran" v-model="model.jadwal_pendaftaran" readonly></b-form-input>
      </b-form-group>
      <b-form-group label="Pelaksanaan Event" label-for="jadwal_pelaksanaan" :label-cols="3">
        <b-form-input id="jadwal_pelaksanaan" name="jadwal_pelaksanaan" v-model="model.jadwal_pelaksanaan" readonly></b-form-input>
      </b-form-group>
      <b-form-group label="Lokasi Event" label-for="lokasi" :label-cols="3">
        <b-form-input id="lokasi" name="lokasi" v-model="model.lokasi" readonly></b-form-input>
      </b-form-group>
      <b-form-group label="Jumlah Tenan" label-for="jumlah_tenan" :label-cols="3">
        <b-form-input id="jumlah_tenan" name="jumlah_tenan" v-model="model.jumlah_tenan" readonly></b-form-input>
      </b-form-group>
      <b-form-group label="Sisa Kuota Tenan" label-for="kuota_tenan_terpakai" :label-cols="3">
        <b-form-input id="sisa_kuota_tenan" name="kuota_tenan_terpakai" v-model="model.sisa_kuota_tenan" readonly></b-form-input>
      </b-form-group>
    </b-card>
  </div>
</template>

<script>
export default {
  name: 'EventDetail',
  props: {
    loading: Boolean,
    model: {}
  }
}
</script>

<style>

</style>
