<template>
  <ul class="timeline p-0">
    <li
      class="timeline-item"
      v-for="(timeline, index) in timelines"
      :key="index"
    >
      <div class="timeline-icon">{{ index + 1 }}</div>
      <h4>
        {{ timeline.label }}
      </h4>
      <table width="100%">
        <tr>
          <td colspan="3">
            {{ timeline.tanggal }}
          </td>
        </tr>
        <tr>
          <td width="20%">Nomor Surat</td>
          <td width="80%">: {{ timeline.nomor_surat }}</td>
          <!-- <td width="80%">:12345</td> -->
        </tr>
        <tr>
          <td width="20%">Catatan</td>
          <td width="80%">: {{ timeline.catatan || '-' }}</td>
          <!-- <td width="80%">:Tindak Lanjuti</td> -->
        </tr>
        <tr>
          <td width="20%">Status</td>
          <td width="80%">: {{ timeline.status || '-' }}</td>
        </tr>
      </table>
    </li>
  </ul>
</template>

<script>
export default {
  name: 'Timeline',
  props: {
    timelines: Array
  },
  methods: {}
}
</script>

<style scoped>
.timeline {
  list-style-type: none;
  position: relative;
}
.timeline:before {
  content: '';
  position: absolute;
  left: 16px;
  height: 100%;
  z-index: 2;
  top: 0;
  bottom: 0;
  border-left: 3px dashed #e3e6f0;
}
.timeline .timeline-item {
  margin: 3rem 2rem 3rem 5rem;
  white-space: pre-line;
}
.timeline .timeline-item > h4 {
  margin-bottom: 0;
}
.timeline .timeline-item .timeline-item-date {
  font-size: 0.9rem;
  margin-bottom: 5px;
}
.timeline .timeline-item .timeline-item-image {
  border-radius: 5px;
  overflow: hidden;
  margin-bottom: 30px;
}
.timeline .timeline-item .timeline-item-image img {
  width: 100%;
  height: auto;
}
.timeline .timeline-item .timeline-icon {
  background-color: #2250fc;
  position: absolute;
  border-radius: 50%;
  left: 0;
  width: 35px;
  height: 35px;
  z-index: 3;
  color: #fff;
  text-align: center;
  padding: 5px;
  font-size: 18px;
}
.timeline .timeline-item .timeline-icon i {
  margin-top: 1px;
}

.timeline-item > p {
  font-size: 1rem;
  margin: 0;
  font-style: normal;
  font-weight: 400;
  text-transform: none;
  line-height: 1.7;
  letter-spacing: 0;
  color: #777;
  font-family: poppins, sans-serif;
}
</style>
