<template>
  <div>
    <footer id="footer" class="width-max">
      <!-- <div class="footer-content">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-md-4">
              <div class="icon-box effect small clean">
                <div class="icon">
                  <a href="#"><i class="fe fe-clock"></i></a>
                </div>
                <h3>Hari Kerja</h3>
                <p><strong>Senin - Jumat</strong>
                  <br>07:30 - 16:00</p>
                <p><strong>Sabtu - Minggu</strong>
                  <br>09:00 - 17:00</p>
              </div>
            </div>
            <div class="col-md-4">
              <div class="icon-box effect small clean">
                <div class="icon">
                  <a href="#"><i class="fe fe-map-pin"></i></a>
                </div>
                <h3>Lokasi</h3>
                <p><strong>Alamat:</strong>
                  <br> Jl. Medan Merdeka Sel. No.8-9, RT.11/RW.2, Gambir, Kecamatan Gambir
                  <br> Daerah Khusus Ibukota, Kota Jakarta Pusat, 10110
                  <br>
                  <br>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div> -->
      <div class="copyright-content">
        <div class="container">
          <div class="jakarta-plus text-right mb-4 mt-4">
            <b-img src="/assets/jakpreneur/plusjakarta-logo-black.svg" width="120px"></b-img>
          </div>
          <div class="row">
            <div class="col-lg-6">
              <div class="social-icons social-icons-colored">
                <span>Cari kami di berbagai sosial media :</span>
                <ul>
                  <!-- <li class="social-rss"><a href="#"><i class="fa fa-rss"></i></a></li> -->
                  <!-- <li class="social-facebook">
                    <a href="https://web.facebook.com/DKIJakarta/">
                      <fa-icon :icon="['fab', 'facebook-square']"></fa-icon>
                    </a></li>
                  <li class="social-twitter">
                    <a href="https://twitter.com/DKIJakarta">
                      <fa-icon :icon="['fab', 'twitter']"></fa-icon>
                    </a></li> -->
                  <!-- <li class="social-vimeo"><a href="#"><i class="fa fa-instagram"></i></a></li> -->
                  <li class="social-youtube">
                    <a href="https://www.youtube.com/channel/UC2MYjAgYMviUJp_F1PUXLhQ">
                      <fa-icon :icon="['fab', 'youtube']"></fa-icon>
                    </a></li>
                  <li class="social-pinterest">
                    <a href="https://www.instagram.com/jakpreneur">
                      <fa-icon :icon="['fab', 'instagram']"></fa-icon>
                      @jakpreneur
                    </a>
                  </li>
                  <!-- <li class="social-gplus"><a href="#"><i class="fab fa-google-plus-g"></i></a></li> -->
                </ul>
              </div>

            </div>
            <div class="col-lg-6">
              <div class="copyright-text text-center">COPYRIGHT &copy; {{ tahun }} JAKPRENEUR DKI JAKARTA. ALL RIGHTS RESERVED.</div>
            </div>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>

<script>
  export default {
  name: 'WebFooter',
  computed: {
    tahun: function() {
      return new Date().getFullYear();
    }
  }

  }
</script>

<style lang="scss" scoped>
@import '@sass/backend/_breakpoint.scss';

  #footer {
    * {
      color: var(--dark);
    }

  .footer-content {
    .container {
      @include for-size(phone-only) {
        width: 100% !important;
      }
    }
  }

    background: #fff;
    .footer-content {
      padding: 1.8rem 0 0 0;
      border-top: 1px solid #CED4DA;

      .icon-box {
        margin-bottom: 0;
        @include for-size(phone-only) {
          margin-top: 1rem;
        }

        &.small {
          p {
            margin-bottom: .8rem;
          }
        }
      }
    }
    .copyright-content {
      margin: 0 1.5rem;
      padding: .9rem 0;
      border-top: 1px solid #CED4DA;
      .container {
        @include for-size(phone-only) {
          width: 100% !important;
        }
      }

      .social-icons {
        float: left;
        @include for-size(phone-only) {
          float: none;
          text-align: center;
        }

        ul {
          @include for-size(phone-only) {
            justify-content: center;
            display: flex;
            margin-top: .7rem;
            margin-bottom: 0;
          }
          * {
            color: var(--light);
          }

          li {
            a {
              text-decoration: none;
              svg, i {
                display: inline-block;
              }
            }

            &:hover {
              svg, i {
                animation: toTopFromBottom 0.3s forwards;
              }
            }
          }
        }
      }
    }
  }
</style>
