<template>
  <div class="contents mt-5 mb-2 pt-3">
    <div class="mt-n3 mb-0 text-center">
      <h2 class="mb-0 text-uppercase jakpreneur-color">{{ title }}</h2>
    </div>
    <b-row class="pinned-other" no-gutters>
      <b-col cols="12" lg="6" class="pinned">
        <div class="img-wrapper ripple">
          <b-img :src="items.pinned.image" fluid></b-img>
        </div>
      </b-col>
      <b-col cols="12" lg="6" class="others">
        <b-row>
          <template v-for="(item, key) in items.others">
            <b-col cols="6" lg="6" :key="key" class="item-other ripple">
              <div class="img-wrapper">
                <b-img :src="item.image" fluid></b-img>
              </div>
            </b-col>
          </template>
        </b-row>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: 'CloseLoop',
  data() {
    return {
      title: 'Closeloop',
      items: {
        pinned: {
          image: 'https://via.placeholder.com/500&hash=8B7BCDC2'
        },
        others: [
          {image: 'https://via.placeholder.com/400&hash=8B7BCDC20'},
          {image: 'https://via.placeholder.com/400&hash=8B7BCDC21'},
          {image: 'https://via.placeholder.com/400&hash=8B7BCDC22'},
          {image: 'https://via.placeholder.com/400&hash=8B7BCDC23'},
        ]
      }
    }
  }
}
</script>

<style lang="scss">
  .pinned-other {
    margin: 2rem 0;
    .pinned {
      .img-wrapper {
        margin: .8rem .4rem .2rem .4rem;
        border-radius: 0.8rem;
        background: var(--dark);
        img {
          border-radius: 0.6rem;
          object-fit: contain;
          object-position: center;
          height: 100%;
        }
      }
    }
    .others {
      padding-left: 1.5rem;
      .item-other {
        padding: .7rem;
        .img-wrapper {
          border-radius: 0.8rem;
          background: var(--dark);
          img {
            border-radius: 0.6rem;
            object-fit: contain;
            object-position: center;
            height: 100%;
          }
        }
      }
    }
  }
</style>
