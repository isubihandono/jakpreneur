<template>
  <div>
    <div class="row">
      <div class="col-md-12 center">
        <div class="hr-title hr-long center">
          <abbr>{{ title }}</abbr>
        </div>
      </div>
    </div>
    <div role="tablist" class="faq">
      <b-card v-for="item in faqs" :key="item.id" no-body class="mb-4">
        <b-card-header header-tag="header" class="p-1" role="tab">
          <b-link block href="#" v-b-toggle="'faq'+item.id" variant="info">
            <strong class="h5 font-weight-bold d-block">{{ item.question }}</strong>
            <fa-icon icon="chevron-right" class="right"></fa-icon>
          </b-link>
        </b-card-header>
        <b-collapse :id="'faq'+item.id" visible accordion="faqs" role="tabpanel">
          <b-card-body class="pt-1 pl-4 pr-4">
            <p v-html="item.answer"></p>
          </b-card-body>
        </b-collapse>
      </b-card>
    </div>
  </div>
</template>

<script>
export default {
  name: 'Faq',
  props: {
    title: {
      type: String,
      default: () => 'Pertanyaan Yang Sering Diajukan'
    },
    faqs: {
      type: Array,
      default: () => [
        {
          id: null,
          question: null,
          answer: null
        }
      ]
    }
  }
}
</script>

<style lang="scss">
  .faq {
    .card {
      border-radius: 15px;
      border: none;
      box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 6px 0px;
      .card-header {
        border-radius: 15px;
        padding: 1.7rem !important;
        background-color: #fff;
        border-bottom: none;

        a {
          &.collapsed {
            color: #f46a46;
            strong {
              color: rgb(87, 86, 86);
              margin-bottom: 0;
            }
          }
          strong {
           transition: all .2s ease-in;
           color: #f46a46;
            margin-bottom: 0;
          }
          svg {
            position: absolute;
            top: 25px;
            right: 30px;
          }
        }
      }
      .card-body {
        p {
          p {
            margin-bottom: 1em;
          }
        }
      }
    }
  }
</style>
