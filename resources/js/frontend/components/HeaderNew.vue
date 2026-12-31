<template>
  <!-- <Header :fixed="true" v-sticky="{ zIndex: 10001, stickyTop: 0, className: 'sticky-buttons' }"> -->
  <Header>
    <template>
      <div id="header-wrap">
        <div class="container">
          <!--Logo-->
          <div id="logo">
            <router-link to="/" class="logo">
              <img src="/assets/pkt/logo-jakpreneur.png" alt="Jakpreneur" />
            </router-link>
          </div>
          <!--End: Logo-->
          <!--Navigation Resposnive Trigger-->
          <div id="mainMenu-trigger">
            <button ref="menu" class="lines-button x" @click="openMenu">
              <span class="lines"></span>
            </button>
          </div>
          <!--end: Navigation Resposnive Trigger-->
          <div id="logoDKI">
            <router-link to="/">
              <img src="/assets/pkt/jakarta-kolaborasi.png" alt="Jakarta Kota Kolaborasi" />
            </router-link>
          </div>
          <!--Navigation-->
          <div id="mainMenu" class="light">
            <div class="container">
              <scrollactive class="nav mr-5">
                <nav class="navbar navbar-expand-lg navbar-light">
                  <ul>
                    <li>
                      <router-link to="/index#header-wrap" @click.native="clickMenu" class="scrollactive-item item-menu">Beranda</router-link>
                    </li>
                    <!-- <li class="dropdown" id="dropdownMenus">
                      <a @click="menuExpand" class="item-menu disabled" style="cursor: pointer;">
                        Informasi
                      </a>
                      <ul class="dropdown-menu" style="">
                        <li>
                          <router-link @click.native="clickMenu" to="/berita/index" class="item-sub-menu">Berita</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/infografis" class="item-sub-menu">Infografis</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/testimoni" class="item-sub-menu">Testimoni</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/edukasi-keuangan" class="item-sub-menu">Edukasi Keuangan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/informasi-keuangan" class="item-sub-menu">Informasi Keuangan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/cek-riwayat-kredit" class="item-sub-menu">Cek Riwayat Credit</router-link>
                        </li>
                      </ul>
                    </li> -->
                    <!-- <li class="dropdown" id="dropdownMenus">
                      <a @click="menuExpand" class="item-menu disabled" style="cursor: pointer;">
                        Fasilitas
                      </a>
                      <ul class="dropdown-menu" style="">
                        <li>
                          <router-link @click.native="clickMenu" to="/cara-daftar" class="item-sub-menu">Pendaftaran</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/pelatihan" class="item-sub-menu">Pelatihan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="i/pendampingan" class="item-sub-menu">Pendampingan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="i/perizinan" class="item-sub-menu">Perizinan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="i/pemasaran" class="item-sub-menu">Pemasaran</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/informasi-keuangan" class="item-sub-menu">Laporan Keuangan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="i/pemodalan" class="item-sub-menu">Pemodalan</router-link>
                        </li>
                      </ul>
                    </li> -->

                    <li>
                      <router-link to="/katalog-peserta?q=" @click.native="clickMenu" class="item-menu">Katalog</router-link>
                    </li>
                    <li>
                      <router-link to="/elearning" class="item-menu">E-Learning</router-link>
                    </li>
                    <li>
                      <router-link to="/acara" @click.native="clickMenu" class="item-menu">Acara</router-link>
                    </li>
                    <li>
                      <router-link to="/f/pelatihan" @click.native="clickMenu" class="item-menu">Pelatihan</router-link>
                    </li>
                    <li class="dropdown" id="dropdownMenus">
                      <a @click="menuExpand" class="item-menu disabled" style="cursor: pointer;">
                        Akses Keuangan
                      </a>
                      <ul class="dropdown-menu" style="">
                        <li>
                          <router-link @click.native="clickMenu" to="/edukasi-keuangan" class="item-sub-menu">Edukasi Keuangan</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/informasi-keuangan" class="item-sub-menu">Informasi Keuangan</router-link>
                        </li>
                        <!-- <li class="dropdown-submenu">
                          <a @click="menuExpand" class="item-menu disabled" style="cursor: pointer;">
                            Informasi Keuangan
                          </a>
                          <ul class="dropdown-menu" style="">
                            <li>
                              <router-link @click.native="clickMenu" to="/info-keuangan-bank-dki" class="item-sub-menu2">Bank DKI</router-link>
                            </li>
                            <li>
                              <router-link @click.native="clickMenu" to="/info-keuangan-pegadaian" class="item-sub-menu2">Pegadaian</router-link>
                            </li>
                            <li>
                              <router-link @click.native="clickMenu" to="/info-keuangan-koin-works" class="item-sub-menu2">KoinWorks</router-link>
                            </li>
                          </ul>
                        </li> -->
                        <li>
                          <router-link @click.native="clickMenu" to="/cek-riwayat-kredit" class="item-sub-menu">Cek Riwayat Credit</router-link>
                        </li>
                      </ul>
                    </li>
                    <!-- <li>
                      <router-link to="/contact-us" class="item-menu">Hubungi Kami</router-link>
                    </li> -->
                    <li class="dropdown">
                      <a @click="menuExpand" class="item-menu disabled" style="cursor: pointer;">
                        Informasi
                      </a>
                      <ul class="dropdown-menu" style="">
                        <li>
                          <router-link @click.native="clickMenu" to="/FAQ" class="item-sub-menu">FAQ</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/cara-daftar" class="item-sub-menu">Cara Daftar</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/contact-us">Hubungi Kami</router-link>
                        </li>
                      </ul>
                    </li>

                    <li class="dropdown" v-if="$app.recruitment">
                      <a @click="menuExpand" class="item-menu disabled" style="cursor: pointer;">
                        Rekrutmen <b-badge pill variant="danger" class="badge-animate">Buka</b-badge>
                      </a>
                      <ul class="dropdown-menu" style="">
                        <li>
                          <router-link @click.native="clickMenu" :to="{name:'rekrutmen_pengumuman'}" class="item-sub-menu mb-3">Pengumuman</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" :to="{name:'rekrutmen_login'}" class="item-sub-menu login-rekrutmen">Login Rekrutmen</router-link>
                        </li>
                        <li>
                          <router-link @click.native="clickMenu" to="/contact-us" class="item-sub-menu">Kontak Bantuan</router-link>
                        </li>
                        <li>
                          <router-link target="_blank" @click.native="clickMenu" to="/pedoman/rekrutmen/pentunjuk-untuk-partisipan.pdf" class="item-sub-menu">Petunjuk Penggunaan</router-link>
                        </li>
                        <li>
                          <router-link target="_blank" @click.native="clickMenu" to="/pedoman/rekrutmen/qna_rekrutmen_pendamping.pdf" class="item-sub-menu">Q&A</router-link>
                        </li>
                      </ul>
                    </li>

                    <li>
                      <router-link
                        @click.native="clickMenu"
                        to="/login"
                        id="menu_masuk"
                        class="menu-masuk"
                      >Masuk</router-link>
                    </li>
                    <li v-if="$app.can_register">
                      <router-link @click.native="clickMenu" to="/daftar" class="menu-daftar">Daftar</router-link>
                    </li>
                  </ul>
                </nav>
              </scrollactive>
            </div>
          </div>
          <!--end: Navigation-->
        </div>
      </div>
    </template>
  </Header>
</template>

<script>
// import '../../vendor/polo/css/parts/header.css'

const TIMEOUT = 1

export default {
  name: 'WebHeaderNew',
  methods: {
    openMenu(e) {
      if (document.body.classList.contains('mainMenu-open')) {
        document.body.classList.remove('mainMenu-open')
        document.getElementById('mainMenu').style.maxHeight = '0'
      } else {
        var hh = document.getElementById('header').clientHeight
        var wh = window.innerHeight
        document.body.classList.add('mainMenu-open')
        document.getElementById('mainMenu').style.maxHeight = wh - hh + 'px'
      }
      if (e.target.parentElement.classList.contains('toggle-active')) {
        e.target.parentElement.classList.remove('toggle-active')
      } else {
        e.target.parentElement.classList.add('toggle-active')
      }
    },
    clickMenu(e) {
      document.body.classList.remove('mainMenu-open')
      document.getElementById('mainMenu').style.maxHeight = '0'
      this.$refs.menu.classList.remove('toggle-active')
    },
    menuExpand(e){
      if (e.target.parentElement.classList.contains('hover-active')) {
        e.target.parentElement.classList.remove('hover-active');
      } else {
        e.target.parentElement.classList.add('hover-active')
      }
    }
  }
}
</script>

<style>
#header.dark #mainMenu nav ul > li.dropdown > ul.dropdown-menu > li > a {
    color: #eeeeee !important;
}
#header.dark #mainMenu nav > ul > li .dropdown-menu {
  background-color: #1e1e1c;
}
#mainMenu nav > ul > li .dropdown-submenu::before{
  content: "\E92D" !important;
  font-family: 'feather' !important;
  font-size: 16px;
  opacity: 0.6;
  position: relative;
  right: 2px;
  color: #262626;
  -webkit-transition: .3s ease;
  transition: .3s ease;
  -webkit-transform: none !important;
  transform: rotate(-90deg) !important;
  float: right;
}
#header #mainMenu:not(.menu-overlay) nav > ul > li.dropdown ul.dropdown-menu li.dropdown-submenu.hover-active::before{
  color: #1DD8A3 !important;
  font-weight: bolder;
  -webkit-transform: rotate(180deg) !important;
  transform: rotate(180deg) !important;
}
#header #header-wrap #logoDKI {
  float: right;
  font-size: 28px;
  position: relative;
  transition: all 0.4s ease-in-out;
  height: 70px;
}
#header #header-wrap #logoDKI a > img {
  padding: 15px;
  vertical-align: inherit;
  transition: all 0.4s ease-in-out;
  height: 120px;
  width: auto;
  margin-top: 10px;
}
#mainMenu nav > ul > li > a.item-menu:before, #mainMenu nav > ul > li > a.item-menu:after{
  content: "";
  position: absolute;
  bottom: -1px;
  width: 0px;
  height: 3px;
  margin: 2px 0 0;
  transition: all 0.2s ease-in-out;
  transition-duration: .3s;
  opacity: 0;
  background-color: #f46a46;
}
#mainMenu nav > ul > li > a.item-menu:before {
  left: 50%;
}
#mainMenu nav > ul > li > a.item-menu:after {
  right: 50%;
}
#mainMenu nav > ul > li:hover .item-menu:before, #mainMenu nav > ul > li:hover .item-menu:after {
  width: 40%;
  opacity: 1;
}
#mainMenu nav > ul > li:hover .active:before, #mainMenu nav > ul > li:hover .active:after {
  opacity: 0;
}
#mainMenu nav > ul > li > a.menu-daftar {
  width: 83px;
  height: 30px;
  border-radius: 50rem;
  background-color: #f46a46;
  color: #fff !important;;
  box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease 0s;
  border: solid 1px #f46a46 !important;
  /* border: none !important; */
  margin-left: .3rem;
}

#mainMenu nav > ul > li > a.menu-daftar:hover {
  color: #fff !important;
  background-color: #2ee59d;
  border: solid 1px #2ee59d !important;
  /* border: none !important; */
}

#mainMenu nav > ul > li > a.active {
  width: 83px;
  height: 30px;
  border-radius: 50rem;
  font-weight: 600;
  transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

#mainMenu nav > ul > li > a:hover {
  color: rgba(244, 105, 70, 0.856) !important;
  text-decoration: none !important;
}
#mainMenu nav > ul > li > a.active:hover {
  text-decoration: none !important;
}
#mainMenu nav > ul > li:hover > .menu-daftar {
  color: #fff !important;
}
#mainMenu nav > ul > li:hover > .menu-masuk {
  color: rgba(255, 255, 255, 1) !important;
  border: solid 1px rgba(244, 105, 70, 0) !important;
  background-color: rgba(244, 105, 70, 1) !important;
  /* box-shadow: 0 0 .5px 0 rgba(244, 105, 70, 0.856) inset, 0 0 .5px 0 rgba(244, 105, 70, 0.856); */
}
#mainMenu nav > ul > li > a.menu-masuk {
  color: rgba(244, 105, 70, 0.856) !important;
  width: 83px;
  height: 30px;
  border-radius: 50rem !important;
  border: solid 1px rgba(244, 105, 70, 0) !important;
  box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease 0s;
  margin-left: .5rem !important;
  background-color: rgba(244, 105, 70, 0.1) !important;
}

header {
  /* color: white !important;
  width: 1920px;
  height: 949.4px;
  border: solid 1px #707070; */
  background-color: rgba(255, 255, 255, 0.54);
}

#mainMenu nav > ul > li > a {
  text-transform: none !important;
}
/* .login-rekrutmen {
  border-radius: 25px;
  border: solid 2px #f46a46 !important;
  box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease 0s;
  padding: 5px !important;
  margin: 10px 25px !important;
  line-height: 15px !important;
  text-align: center !important;
}
.login-rekrutmen:hover {
  border-radius: 25px !important;
} */


/* Mobile Version */

@media (max-width: 991.98px) {
  .mainMenu-open header {
    z-index: 2;
  }
  .dropdown > ul{
    margin-left: -2%;
  }
  .dropdown-content {
    visibility: visible;
    opacity: 1;
    position: static;
    box-shadow: none;
    margin-bottom: 5px;
  }
  #header.dark .dropdown-content a {
    color: #fff !important;
  }
  .header-transparent .dropdown-content a {
    background-color: #fff;
    color: black;
  }

  .dropdown-content a {
    line-height: 40px;
    background-color: #1e1e1c;
    color: #fff;
  }

  #header #header-wrap #logoDKI {
    margin-top: -90px;
    display: none;
  }

  #header #header-wrap .logo {
    margin-top: -10px;
  }

  #mainMenu nav > ul > li > a.menu-daftar {
    width: 100%;
    border-radius: 50rem !important;
    text-align: center;
    color: #ffffff !important;
    margin-top: 10px;
    height: 100% !important;
  }

  #mainMenu nav > ul > li > a.menu-masuk {
    width: 100%;
    height: 100%;
    border-radius: 50rem !important;
    color: #f46a46 !important;
    border: solid 1px #f46a46 !important;
    text-align: center;
  }

  #mainMenu nav > ul > li > a.active.item-menu {
    width: 145px;
    /* padding: 12px !important; */
    border-radius: 5px !important;
    height: 100%;
    text-align: left;
    margin-bottom: 3px;
    color: rgb(244, 106, 70) !important;
    /* background-color: rgb(244, 106, 70); */
    z-index: 99;
  }
  #mainMenu nav > ul > li > a.item-menu:before {
    opacity: 0 !important;
  }
  #mainMenu nav > ul > li > a.item-menu:after {
    opacity: 0 !important;
  }

  #mainMenu nav > ul > li .dropdown-submenu::before{
    content: "\E92D" !important;
    font-family: 'feather' !important;
    font-size: 16px;
    opacity: 0.6;
    position: relative;
    right: 2px;
    color: #262626;
    -webkit-transition: .3s ease;
    transition: .3s ease;
    -webkit-transform: none !important;
    transform: none !important;
    float: right;
  }
 }
</style>
<style lang="scss">
  $mobile-color: #1DD8A3;
  .dropdown {
    .badge-animate {
      padding: 4px 6px;
      animation: shake-animation 4.72s ease infinite;
      transform-origin: 50% 50%;
    }
  }

  #header {
    #mainMenu:not(.menu-overlay) {
      nav > ul > li.dropdown::before {
        // line-height: 40px;
        content: "\E92D" !important;
        font-family: 'feather' !important;
        font-size: 16px;
        opacity: 0.6;
        position: relative;
        right: 2px;
        color: #262626;
        -webkit-transition: .3s ease;
        transition: .3s ease;
        -webkit-transform: none !important;
        transform: none !important;
        float: right;
      }
      // #mainMenu nav > ul > li > a.active.item-menu
      nav {
        >ul {
          >li {
            &.dropdown {
              &.hover-active {
                &::before {
                  color: $mobile-color !important;
                  font-weight: bolder;
                  transform: rotate(180deg) !important;
                }
              }
            }
            >a {
              @include for-size(phone-only) {
                &:hover {
                  color: $mobile-color !important;
                }
                &.menu-masuk {
                  border: solid 1px $mobile-color !important;
                  color: $mobile-color !important;
                  background-color: var(--white) !important;
                  &.active {
                    background-color: var(--white) !important;
                  }
                }
                &.menu-daftar {
                  border: solid 1px $mobile-color !important;
                  background-color: $mobile-color;
                  &.active {
                    color: var(--white) !important;
                  }
                }
                &.active {
                  &.item-menu {
                    color: $mobile-color !important;
                  }
                }
              }
            }
          }
        }
      }
    }
  }
</style>
