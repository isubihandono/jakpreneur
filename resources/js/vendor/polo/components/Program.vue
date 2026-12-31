<template>
  <section id="program">
    <div class="container">
      <div class="heading">
        <h2>{{ title }}</h2>
        <span class="lead">{{ description }}</span>
      </div>
      <div class="row team-members">
        <ProgramItem v-for="(item,index) in programs" :key="index" :program="item"></ProgramItem>
      </div>
    </div>
  </section>
</template>

<script>
import ProgramItem from './ProgramItem'

export default {
  name: 'Program',
  props: {
      title: {
        type: String,
        default: ()=>{
          'TENTUKAN PILIHANMU DI PKT'
        }
      },
      description: {
        type: String,
        default: ()=>{
          `Pilihan Program PKT dibagi menjadi 3 jenis sesuai dengan
          kebutuhan dari masing-masing  peserta agar program bisa berjalan optimal
          `
        }
      },
      programs: Array
  },
  components: {
    ProgramItem
  }
}
</script>
