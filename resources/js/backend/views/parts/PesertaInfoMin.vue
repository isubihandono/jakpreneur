<template>
  <div>
    <b-card class="text-dark b-radius shadow" body-class="pl-4 pr-4 pt-3 pb-3">
      <b-form-group label="NIK/Nomor KTP" :label-cols="3" horizontal class="mb-1">
        <b-form-input plaintext class="font-weight-bold" :value="model.nik"></b-form-input>
      </b-form-group>
      <b-form-group label="Nama Lengkap" :label-cols="3" horizontal class="mb-1">
        <b-form-input plaintext class="font-weight-bold" :value="model.nama"></b-form-input>
      </b-form-group>
      <b-form-group label="Kelompok Sasaran" :label-cols="3" horizontal class="mb-1">
        <b-form-input plaintext class="font-weight-bold" :value="model.kelompok_sasaran"></b-form-input>
      </b-form-group>
      <b-form-group v-if="model.pelatihan" label="Pelatihan" :label-cols="3" horizontal class="mb-1">
        <b-form-input plaintext class="font-weight-bold" :value="model.pelatihan"></b-form-input>
      </b-form-group>
      <b-form-group label="Status" :label-cols="3" horizontal class="mb-1">
        <b-badge
          class="p-2"
          :variant="model.is_pkt ? 'success' : 'primary'"
          pill
        >
          {{ model.is_pkt ? 'Peserta Jakpreneur' : 'Peserta 2018' }}
        </b-badge>
      </b-form-group>
    </b-card>
  </div>
</template>

<script>
import form from '../../mixins/form'

export default {
  name: 'PesertaIndikator',
  mixins: [form],
  props: {
    model: {
      type: Object,
      default: function() {
        return {
          nik: '',
          nama: '',
          kelompok_sasaran: '',
          pelatihan: '',
        }
      }
    }
  },
}
</script>

<style>
.bg-windy {
  background: #16222A;  /* fallback for old browsers */
  background: -webkit-linear-gradient(to right, #16222A, #3A6073);  /* Chrome 10-25, Safari 5.1-6 */
  background: linear-gradient(to right, #16222A, #3A6073); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
}
.b-radius {
  border-radius: 1rem;
}
</style>
