<template>
  <div class="sticky-sidebar">
    <nav class="floating-menu minimize">
      <ul class="main-menu" v-for="(socmed, key) in socmeds" :key="key">
        <li>
          <a
            :href="socmed.url"
            class="ripple d-flex justify-content-center align-items-center"
            target="_blank"
            v-b-tooltip.hover.left
            :title="socmed.label"
          >
            <fa-icon :icon="['fab', socmed.icon]" :size="socmed.size"></fa-icon>
          </a>
        </li>
      </ul>
      <div class="menu-bg"></div>
    </nav>
  </div>
</template>

<script>
export default {
  name: 'FloatingMenu',
  data() {
    return {
      socmeds: [
        {
          label: 'Facebook',
          url: 'https://www.facebook.com/profile.php?id=100080971861072',
          icon: 'facebook',
          size: '2x'
        },
        {
          label: 'Instagram',
          url: 'https://www.instagram.com/jakpreneur',
          icon: 'instagram',
          size: '2x'
        },
        {
          label: 'Tiktok',
          url: 'https://www.tiktok.com/@jakpreneur_',
          icon: 'tiktok',
          size: '2x'
        },
        {
          label: 'Youtube',
          url: 'https://www.youtube.com/channel/UC2MYjAgYMviUJp_F1PUXLhQ',
          icon: 'youtube',
          size: '2x'
        }
      ]
    }
  }
}
</script>

<style lang="scss">
.floating-menu {
  border-radius: .8rem;
  z-index: 999;
  padding-top: 10px;
  padding-bottom: 10px;
  position: fixed;
  display: inline-block;
  top: 50%;
  -webkit-transform: translateY(-50%);
  -ms-transform: translateY(-50%);
  transform: translateY(-50%);
  right: -3.66rem;
  box-shadow: rgba(0, 0, 0, 0.2) 0px 1px 6px 0px;
  transition: all ease-in .6s;

  &:hover {
    right: 0;
    height: auto;
    cursor: pointer;

    .main-menu {
      padding-left: 0;
    }
  }

  .main-menu {
    margin: 0;
    padding-left: 0;
    list-style: none;

    li {
      margin: .2rem;
      a {
        display: block;
        color: #fff;
        margin: .15rem .1rem .8rem .3rem;
        border-radius: 50%;
        position: relative;
        -webkit-transition: none;
        -o-transition: none;
        transition: none;
        transition: all ease-in .3s;
        background: rgba(244, 244, 244, .3);
        transform: scale(.96);
        width: 36px;
        height: 36px;
        svg {
          transform: scale(.88);
        }

        &:hover {
          background: rgba(244, 244, 244, .3);
          transform: scale(1.12);
        }
      }
    }
  }

  .menu-bg {
    background: rgb(249, 100, 62);
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 1rem 0 0 1rem;
    z-index: -1;
    top: 0;
    left: 0;
    -webkit-transition: .1s;
    -o-transition: .1s;
    transition: .1s
  }

  &:hover {
    &::before {
      right: -3.8rem;
    }
  }

  &::after {
    content: '';
    width: 100%;
    height: 100px;
    background: transparent;
    transition: all ease-out .15s;
    position: absolute;
    border-radius: 1rem 0 0 1rem;
    right: 30px;
    top: 25%;
  }
  &::before {
    content: '';
    width: 100px;
    height: 100px;
    background: rgb(249, 100, 62);
    transition: all ease-out .25s;
    position: absolute;
    border-radius: 1.5rem;
    right: -3rem;
    top: 25%;
    transform: rotate(45deg);
  }
}

</style>
