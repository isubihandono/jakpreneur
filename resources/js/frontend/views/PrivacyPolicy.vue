<template>
  <div>
    <ve-loading :active="loading" :is-full-screen="false" spinner="spinner" color="#f46a46" size="65"></ve-loading>

    <section id="term-condition" class="term-condition mt-5 pb-3">
      <div
        id="term-condition-title"
        class="dark page-title-classic page-contact"
      >
        <div class="container">
          <div class="page-title" style="width: 100%;">
            <h2>Syarat & Ketentuan</h2>
            <!-- <div class="text-muted pb-3">Terakhir diubah 16 Januari 2019</div> -->
          </div>
        </div>
      </div>
      <transition name="fade" appear>
        <div id="term-condition-content" class="pb-2">
          <b-container>
            <b-row>
              <b-col sm="12" md="6" lg="12">
                <p class="pt-2">
                  Selamat Datang di <span class="title-app">JakPreneur</span>
                </p>

                <p>
                  Syarat & ketentuan yang ditetapkan di bawah ini mengatur Pengguna layanan yang yang disediakan oleh <span class="title-app">JakPreneur</span>, baik berupa informasi, teks, grafik, atau data lain, unduhan, unggahan, atau menggunakan layanan (secara garis besar disebut sebagai data atau konten). Pengguna disarankan membaca dengan seksama karena dapat berdampak kepada hak dan kewajiban Pengguna di bawah hukum.
                </p>
                <p>
                  Dengan mendaftar dan/atau menggunakan aplikasi <span class="title-app">JakPreneur</span>, maka Pengguna dianggap telah membaca, mengerti, memahami, dan menyetujui semua isi dalam Syarat & Ketentuan. Penggunaan dan akses Pengguna ke layanan memerlukan akun yang terhubung dengan akun Google dikondisikan pada persetujuan dan kepatuhan Pengguna dengan syarat-syarat yang berlaku. Syarat & Ketentuan ini merupakan bentuk kesepakatan yang dituangkan dalam sebuah perjanjian yang sah antara Pengguna dengan aplikasi <span class="title-app">JakPreneur</span>. Jika Pengguna tidak menyetujui salah satu, sebagian, atau seluruh isi Syarat & Ketentuan, maka Pengguna tidak diperkenankan menggunakan layanan di aplikasi <span class="title-app">JakPreneur</span>.
                </p>
                <p>
                  Perjanjian ini berlaku sejak tanggal <u>22 Juni 2019</u>
                </p>
                <p>
                  Kami berhak untuk mengubah Syarat & Ketentuan ini dari waktu ke waktu tanpa pemberitahuan. Pengguna mengakui dan menyetujui bahwa merupakan tanggung jawab Pengguna untuk meninjau Syarat & Ketentuan ini secara berkala untuk mengetahui perubahan apa pun. Dengan tetap mengakses dan menggunakan layanan <span class="title-app">JakPreneur</span>, maka Pengguna dianggap menyetujui perubahan-perubahan dalam Syarat & Ketentuan.
                </p>

                <p>
                  <span class="sub-title font-weight-bold">Larangan<br></span>
                  Pengguna dapat menggunakan layanan <span class="title-app">JakPreneur</span> hanya untuk tujuan yang sah. Pengguna tidak dapat menggunakan layanan <span class="title-app">JakPreneur</span> dengan cara apa pun yang:
                </p>
                <p>
                  <ol type="1">
                    <li>Melanggar hukum atau peraturan lokal, nasional maupun internasional yang berlaku;</li>
                    <li>Dengan cara apa pun, melanggar hukum atau melakukan penipuan, atau memiliki tujuan atau efek yang melanggar hukum atau menipu;</li>
                    <li>merugikan atau berupaya untuk menyakiti individu atau entitas lain dengan cara apa pun;</li>
                    <li>memperbanyak, menggandakan, menyalin, menjual, menjual kembali, atau mengeksploitasi bagian manapun dari layanan, penggunaan layanann, atau akses ke layanan tanpa izin tertulis dari <span class="title-app">JakPreneur</span>;</li>
                    <li>atau akan menyalahgunakan baik secara verbal, fisik, tertulis, atau penyalahgunaan lainnya (termasuk ancaman kekerasan atau retribusi) dari setiap pengguna, karyawan, anggota, atau petugas <span class="title-app">JakPreneur</span></li>
                  </ol>
                </p>
                <p>dan hal-hal yang telah disebutkan di atas akan berakibat pada pemutusan akun secepatnya dan akan diproses ke ranah hukum.</p>
                <p>Pengguna wajib menggunakan layanan <span class="title-app">JakPreneur</span> dengan bijak dan baik yaitu dengan menghindari kata-kata seperti:</p>
                <p>
                  <ol type="a">
                    <li>hinaan dan/atau kata kasar;</li>
                    <li>mengandung SARA;</li>
                    <li>bersifat pornografi; dan</li>
                    <li>mengundang provokasi</li>
                  </ol>
                </p>
                <p>dan hal-hal yang telah disebutkan di atas akan berakibat pada penghapusan konten yang dipublikasikan di <span class="title-app">JakPreneur</span>.</p>
                <p>Pengguna menyatakan dan menjamin bahwa tidak akan menggunakan layanan untuk mengunggah, memasang (<i>posting</i>), memberikan tautan, email, mengirimkan (<i>transmit</i>), atau menyediakan bahan apa pun yang mengandung virus atau kode komputer lainnya, <i>file</i>, atau program yang dirancang untuk mengganggu, merusak, atau membatasi fungsi perangkat lunak komputer atau perangkat keras atau peralatan telekomunikasi lainnya. Pengguna juga tidak akan mengunggah atau mendistribusikan program komputer yang merusak, mengganggu, memotong, atau mengambil alih sistem, data, atau informasi pribadi. Pengguna juga menyatakan dan menjamin bahwa Pengguna tidak akan mengganggu fungsi situs dengan cara apa pun.</p>

                <p><span class="sub-title font-weight-bold">Privasi</span></p>
                <p>Privasi Pengguna adalah hal yang sangat penting bagi kami. Pengguna layanan tunduk pada kebijakan privasi <span class="title-app">JakPreneur</span>, yang menjelaskan bagaimana <span class="title-app">JakPreneur</span> mengumpulkan dan menggunakan informasi pribadi Pengguna.</p>

                <p><span class="sub-title font-weight-bold">Retensi Data</span></p>
                <p><span class="title-app">JakPreneur</span> akan menyimpan data Pengguna (data atau informasi yang Pengguna berikan kepada <span class="title-app">JakPreneur</span> atau yang <span class="title-app">JakPreneur</span> kumpulkan dari Pengguna, termasuk data pribadi Pengguna, baik pada saat Pengguna melakukan pendaftaran di aplikasi, mengakses aplikasi, maupun mempergunakan layanan-layanan pada aplikasi (selanjutnya disebut sebagai data)) di <i>server database</i> utama selama akun Pengguna saat ini dan aktif. Jika Pengguna menghapus data Pengguna, sistem akan segera menghapus data Pengguna secara permanen dari <i>server database</i> utama. <span class="title-app">JakPreneur</span> tidak bertanggung jawab atas kerugian atau kerusakan dari <i>draf</i> data yang Pengguna simpan di perangkat komputasi Pengguna dan data yang disimpan di <i>server database</i> utama kami yang terjadi sebagai akibat dari penggunaan layanan kami yang tidak semestinya. Dan kami tidak akan mengakomodasi permintaan untuk memulihkan data dari sistem cadangan kami kecuali ada kehilangan data karena kegagalan sistem atau perangkat keras di pihak kami. Tidak ada pengecualian.</p>

                <p><span class="sub-title font-weight-bold">Penghentian Layanan</span></p>
                <p>Pengguna setuju bahwa kami dapat, atas kebijakan kami sendiri, menangguhkan atau menghentikan akses Pengguna ke semua atau sebagian dari layanan dan sumber daya kami dengan atau tanpa pemberitahuan dan karena alasan apa pun, termasuk, tanpa batasan, pelanggaran Syarat & Ketentuan ini. Setiap aktivitas yang dicurigai ilegal, curang (penipuan), atau tidak wajar dapat menjadi alasan untuk mengakhiri hubungan Pengguna dan dapat dirujuk ke otoritas penegak hukum yang sesuai. Setelah penangguhan atau penghentian, hak Pengguna untuk menggunakan sumber daya yang kami sediakan akan segera berhenti, dan kami berhak untuk menghapus informasi apa pun yang Pengguna miliki di <i>file</i> kami, termasuk akun atau informasi saat <i>login</i>.</p>

                <p><span class="sub-title font-weight-bold">Kepemilikan Data</span></p>
                <p>
                  Pengguna sebagai pengguna layanan <span class="title-app">JakPreneur</span> memiliki tanggung jawab untuk memastikan bahwa Pengguna memiliki hak atau izin yang diperlukan untuk konten Pengguna.<br>
                  Pengguna mempertahankan kepemilikan konten Pengguna. Kami tidak mengklaim hak kekayaan intelektual atas materi yang Pengguna berikan kepada layanan. Profil Pengguna, data, dan materi lain yang diunggah akan tetap menjadi milik Pengguna.<br>
                  <span class="title-app">JakPreneur</span> tidak menyaring atau memantau konten, tetapi <span class="title-app">JakPreneur</span> dan yang ditunjuk memiliki hak (tetapi bukan kewajiban) atas kebijakannya sendiri untuk menolak atau menghapus konten apa pun yang tersedia melalui layanan.
                </p>

                <p><span class="sub-title font-weight-bold">Modifikasi Layanan</span></p>
                <p>
                  <span class="title-app">JakPreneur</span> berhak setiap saat dan dari waktu ke waktu untuk memodifikasi atau menghentikan, sementara atau secara permanen, layanan (atau bagiannya) dengan atau tanpa pemberitahuan.<br>
                  <span class="title-app">JakPreneur</span> tidak akan bertanggung jawab kepada Pengguna atau kepada pihak ketiga untuk modifikasi apa pun, penangguhan, atau penghentian layanan.
                </p>

                <p><span class="sub-title font-weight-bold">Penolakan Jaminan</span></p>
                <p>Layanan <span class="title-app">JakPreneur</span> dan semua elemennya disediakan atas dasar sebagaimana adanya tanpa jaminan apa pun, tersurat maupun tersirat. <span class="title-app">JakPreneur</span> tidak membuat jaminan atau pernyataan mengenai keakuratan konten yang ada di layanan. <span class="title-app">JakPreneur</span> tidak menjamin bahwa layanan akan beroperasi atau bekerja tanpa terganggu atau bebas dari kesalahan, atau bahwa <i>server</i> basis data utama atau <i>server</i> host akan bebas dari virus atau kode berbahaya atau kesalahan tak terduga lainnya. <span class="title-app">JakPreneur</span> tidak membuat jaminan bahwa informasi yang disajikan pada layanan merupakan informasi terkini atau akurat. Beberapa negara dan wilayah hukum tidak mengizinkan pembatasan pada jaminan, sehingga pembatasan di atas mungkin tidak berlaku bagi Pengguna. Hal tersebut di atas harus dilaksanakan hingga batas maksimal yang diizinkan oleh hukum yang berlaku.</p>

                <p><span class="sub-title font-weight-bold">Batasan Tanggung Jawab</span></p>
                <p>Pengguna memahami dan menyetujui bahwa <span class="title-app">JakPreneur</span> tidak akan bertanggung jawab atas kerusakan langsung, tidak langsung, insidental, khusus, konsekuensial termasuk tetapi tidak terbatas, pada kerusakan untuk kehilangan keuntungan, penggunaan, data, atau kerugian tidak berwujud lainnya (bahkan jika <span class="title-app">JakPreneur</span> telah diberitahu tentang kemungkinan kerusakan tersebut), yang dihasilkan dari:
                  <ol type="a">
                    <li>penggunaan atau ketidakmampuan untuk menggunakan layanan;</li>
                    <li>akses tidak sah atau perubahan transmisi atau data Pengguna;</li>
                    <li>pernyataan atau perilaku pihak ketiga di layanan <span class="title-app">JakPreneur</span>;</li>
                    <li>atau hal lain yang berkaitan dengan layanan.</li>
                  </ol>
                </p>

                <p><span class="sub-title font-weight-bold">Kontak Informasi</span></p>
                <p>Jika Pengguna memiliki pertanyaan, komentar atau masalah tentang Syarat & Ketentuan ini, silakan berkirim <em>email</em> ke jakpreneur@jakarta.go.id</p>
              </b-col>
            </b-row>
          </b-container>
        </div>
      </transition>
    </section>

    <section id="privacy-policy" class="privacy-policy pb-2 pt-0">
      <div
        id="privacy-policy-title"
        class="dark page-title-classic page-contact"
      >
        <div class="container">
          <div class="page-title" style="width: 100%;">
            <h2>Kebijakan Privasi</h2>
            <div class="text-muted pb-3">Terakhir diubah 16 Januari 2019</div>
          </div>
        </div>
      </div>
      <transition name="fade" appear>
        <div id="privacy-policy-content" class="pb-2">
          <b-container>
            <b-row>
              <b-col sm="12" md="6" lg="12">
                <p>
                  Kebijakan Privasi ini adalah komitmen nyata dari <span class="title-app">JakPreneur</span> untuk menghargai dan melindungi setiap data atau informasi pribadi Pengguna aplikasi <span class="title-app">JakPreneur</span>.
                </p>

                <p>
                  Kebijakan Privasi ini (beserta syarat-syarat penggunaan sebagaimana tercantum dalam "Syarat & Ketentuan" dan informasi lain yang tercantum di aplikasi <span class="title-app">JakPreneur</span>) menetapkan dasar atas perolehan, pengumpulan, pengolahan, penganalisisan, penampilan, pembukaan, dan/atau segala bentuk pengelolaan yang terkait dengan data atau informasi yang Pengguna berikan kepada <span class="title-app">JakPreneur</span> atau yang <span class="title-app">JakPreneur</span> kumpulkan dari Pengguna, termasuk data pribadi Pengguna, baik pada saat Pengguna melakukan pendaftaran di aplikasi, mengakses aplikasi, maupun mempergunakan layanan-layanan pada aplikasi (selanjutnya disebut sebagai "data").
                </p>

                <p>
                  Dengan mengakses dan/atau mempergunakan layanan <span class="title-app">JakPreneur</span>, Pengguna menyatakan bahwa setiap data Pengguna merupakan data yang benar dan sah, serta Pengguna dianggap telah membaca dan memahami dan memberikan persetujuan kepada <span class="title-app">JakPreneur</span> untuk memperoleh, mengumpulkan, menyimpan, mengelola, dan mempergunakan data tersebut sebagaimana tercantum dalam Kebijakan Privasi maupun Syarat & Ketentuann <span class="title-app">JakPreneur</span>.
                </p>

                <p>
                  <span class="sub-title font-weight-bold">Perolehan dan Pengumpulan Data Pengguna<br></span>
                  <span class="title-app">JakPreneur</span> mengumpulkan data Pengguna dengan tujuan untuk mengelola dan memperlancar proses penggunaan situs, serta tujuan-tujuan lainnya selama diizinkan oleh peraturan perundang-undangan yang berlaku. Adapun data Pengguna yang dikumpulkan adalah sebagai berikut:
                </p>
                <p>
                  <ol type="1">
                    <li>Data yang diserahkan secara mandiri oleh Pengguna, termasuk namun tidak terbatas, pada data yang diserahkan pada saat Pengguna:</li>
                    <ol type="a">
                      <li>Membuat atau memperbarui akun <span class="title-app">JakPreneur</span>, termasuk di antaranya nama pengguna (username), Nomor NIK, alamat <i>email</i>, nomor telepon, password, alamat sesuai dengan KTP, foto, dan lain-lain yang diminta <span class="title-app">JakPreneur</span>;</li>
                      <li>Mengisi survei yang dikirimkan oleh <span class="title-app">JakPreneur</span> atau atas nama <span class="title-app">JakPreneur</span>;</li>
                      <li>melakukan interaksi dengan Pengguna lainnya melalui fitur pesan, diskusi, ulasan, rating, dan sebagainya;</li>
                      <li>menggunakan fitur yang membutuhkan izin akses terhadap perangkat Pengguna.</li>
                    </ol>
                    <li>Data yang terekam pada saat Pengguna mempergunakan aplikasi <span class="title-app">JakPreneur</span>, termasuk namun tidak terbatas pada:</li>
                    <ol type="a">
                      <li>Data lokasi riil atau perkiraannya seperti alamat IP, lokasi Wi-Fi, <i>geolocation</i>, dan sebagainya;</li>
                      <li>Data berupa waktu dari setiap aktivitas Pengguna, termasuk aktivitas pendaftaran, <i>login</i>, dan lain sebagainya;</li>
                      <li>Data seluruh konten yang Pengguna buat, Pengguna bagikan, atau Pengguna kirimkan dalam bentuk audio, video, teks, gambar, atau jenis media atau <i>file</i> perangkat lunak lainnya disediakan atas nama Pengguna, termasuk informasi di konten atau tentang konten yang Pengguna sediakan, seperti lokasi foto atau tanggal pembuatan <i>file</i>;</li>
                      <li>Data terkait topik yang dibaca dan umpan-balik;</li>
                      <li>Data yang diberikan oleh orang lain tentang Pengguna saat menggunakan layanan, termasuk saat mereka mengirim pesan kepadaPengguna atau mengunggah informasi tentang Pengguna;</li>
                      <li>Data semua komunikasi dengan pengguna lainnya;</li>
                      <li>Data penggunaan atau preferensi Pengguna, di antaranya interaksi Pengguna dalam menggunakan aplikasi, pilihan yang disimpan, serta pengaturan yang dipilih. Data tersebut diperoleh menggunakan <i>cookies</i>, <i>pixel tags</i>, dan teknologi serupa yang menciptakan dan mempertahankan pengenal unik;</li>
                      <li>Data perangkat, di antaranya jenis perangkat yang digunakan untuk mengakses aplikasi, termasuk model perangkat keras, sistem operasi dan versinya, perangkat lunak, nama <i>file</i> dan versinya, pilihan bahasa, pengenal perangkat unik, pengenal iklan, nomor seri, informasi gerakan perangkat, dan/atau informasi jaringan seluler;</li>
                      <li>Data catatan (<i>log</i>), di antaranya catatan pada <i>server</i> yang menerima data seperti alamat IP perangkat, tanggal dan waktu akses, fitur aplikasi atau laman yang dilihat, proses kerja aplikasi dan aktivitas sistem lainnya, jenis peramban, dan/atau situs atau layanan Pihak Ketiga yang Pengguna gunakan sebelum berinteraksi dengan aplikasi;</li>
                      <li>Data komunikasi, masukan, saran, dan ide pengguna yang dikirimkan kepada kami;</li>
                      <li>Data yang Pengguna berikan saat Pengguna atau organisasi Pengguna yang menghubungi atau berinteraksi dengan kami untuk dukungan terkait layanan;</li>
                    </ol>
                    <li>Data yang diperoleh dari sumber lain, termasuk:</li>
                    <ol type="a">
                      <li>Nama</li>
                      <li>Alamat Email</li>
                      <li>Jenis Kelamin</li>
                      <li>Foto</li>
                      <li>User ID</li>
                    </ol>
                  </ol>
                </p>
                <p><span class="title-app">JakPreneur</span> dapat menggabungkan data yang diperoleh dari sumber tersebut dengan data lain yang dimilikinya.</p>

                <p><span class="sub-title font-weight-bold">Penggunaan Data</span></p>
                <p><span class="title-app">JakPreneur</span> dapat menggunakan keseluruhan atau sebagian data yang diperoleh dan dikumpulkan dari Pengguna sebagaimana disebutkan dalam bagian sebelumnya untuk hal-hal sebagai berikut:</p>
                <p>
                  <ol type="1">
                    <li>Memproses segala bentuk permintaan maupun aktivitas yang dilakukan oleh Pengguna melalui aplikasi.</li>
                    <li>Penyediaan fitur-fitur untuk memberikan, mewujudkan, memelihara, dan memperbaiki layanan kami, termasuk:</li>
                    <ol type="a">
                      <li>menawarkan, memperoleh, menyediakan, atau memfasilitasi layanan dan/atau produk-produk lainnya baik bersumber dari <span class="title-app">JakPreneur</span> atau Pihak Ketiga;</li>
                      <li>memungkinkan fitur untuk memprivasikan akun <span class="title-app">JakPreneur</span> Pengguna, seperti Like, Share, Bookmark; dan/atau</li>
                      <li>melakukan kegiatan internal yang diperlukan untuk menyediakan layanan pada situs/aplikasi <span class="title-app">JakPreneur</span>, seperti pemecahan masalah <i>software</i>, <i>bug</i>, permasalahan operasional, melakukan analisis data, pengujian dan penelitian, dan untuk memantau dan menganalisis kecenderungan penggunaan dan aktivitas.</li>
                    </ol>
                    <li>Menghubungi Pengguna melalui <i>email</i>, surat, telepon, fax, dan lain-lain, termasuk namun tidak terbatas, untuk membantu dan/atau memproses penyelesaian kendala.</li>
                    <li>Menggunakan informasi yang diperoleh dari Pengguna untuk tujuan penelitian, analisis, pengembangan dan pengujian guna meningkatkan keamanan dan keamanan layanan-layanan pada aplikasi, serta mengembangkan fitur pada aplikasi. </li>
                    <li>Menginformasikan kepada Pengguna terkait layanan, studi, survei, berita, perkembangan terbaru, acara dan lain-lain, baik melalui aplikasi maupun melalui media lainnya. <span class="title-app">JakPreneur</span> juga dapat menggunakan informasi tersebut untuk menyajikan konten yang relevan tentang layanan <span class="title-app">JakPreneur</span>.</li>
                    <li>Melakukan <i>monitoring</i> atau pun investigasi terhadap konten atau interaksi mencurigakan yang terindikasi mengandung unsur pelanggaran terhadap Syarat &amp; Ketentuan atau ketentuan hukum yang berlaku, serta melakukan tindakan-tindakan yang diperlukan sebagai tindak lanjut dari hasil <i>monitoring</i> atau investigasi transaksi tersebut.</li>
                    <li>Dalam keadaan tertentu, <span class="title-app">JakPreneur</span> mungkin perlu untuk menggunakan atau pun mengungkapkan data Pengguna untuk tujuan penegakan hukum atau untuk pemenuhan persyaratan hukum dan peraturan yang berlaku, termasuk dalam hal terjadinya sengketa atau proses hukum antara Pengguna dan <span class="title-app">JakPreneur</span>.</li>
                  </ol>
                </p>

                <p><span class="sub-title font-weight-bold">Pengungkapan Data Pribadi Pengguna</span></p>
                <p><span class="title-app">JakPreneur</span> menjamin tidak ada penjualan, pengalihan, distribusi atau meminjamkan data pribadi Pengguna kepada Pihak Ketiga lain, tanpa terdapat izin dari Pengguna, kecuali dalam hal-hal sebagai berikut:</p>
                <p>
                  <ol type="1">
                    <li>Dibutuhkan adanya pengungkapan data Pengguna kepada mitra atau Pihak Ketiga lain yang membantu <span class="title-app">JakPreneur</span> dalam menyajikan layanan pada aplikasi dan memproses segala bentuk aktivitas Pengguna dalam aplikasi, termasuk memproses transaksi, verifikasi pembayaran, pengiriman produk, dan lain-lain.</li>
                    <li><span class="title-app">JakPreneur</span> dapat menyediakan informasi yang relevan kepada Pihak Ketiga sesuai dengan persetujuan Pengguna untuk menggunakan layanan Pihak Ketiga, termasuk di antaranya aplikasi atau situs lain yang telah saling mengintegrasikan API (<i>Application Programming Interface</i>) atau layanannya.</li>
                    <li>Dibutuhkan adanya komunikasi antara Pihak Ketiga dengan Pengguna dalam hal penyelesaian kendala maupun hal-hal lainnya.</li>
                    <li><span class="title-app">JakPreneur</span> dapat menyediakan informasi yang relevan kepada vendor, konsultan, firma riset, atau penyedia layanan sejenis.</li>
                    <li>Pengguna menghubungi <span class="title-app">JakPreneur</span> melalui media publik seperti blog, media sosial, dan fitur tertentu pada aplikasi, komunikasi antara Pengguna dan <span class="title-app">JakPreneur</span> mungkin dapat dilihat secara publik.</li>
                    <li><span class="title-app">JakPreneur</span> dapat membagikan informasi Pengguna kepada anak perusahaan dan afiliasinya untuk membantu memberikan layanan atau melakukan pengolahan data untuk dan atas nama <span class="title-app">JakPreneur</span>.</li>
                    <li><span class="title-app">JakPreneur</span> mengungkapkan data Pengguna dalam upaya mematuhi kewajiban hukum dan/atau adanya permintaan yang sah dari aparat penegak hukum.</li>
                  </ol>
                </p>

                <p><span class="sub-title font-weight-bold">Cookies</span></p>
                <p>
                  <ol type="1">
                    <li><i>Cookies</i> adalah <i>file</i> kecil yang secara otomatis akan mengambil tempat di dalam perangkat Pengguna yang menjalankan fungsi dalam menyimpan preferensi maupun konfigurasi Pengguna selama mengunjungi suatu situs.</li>
                    <li><i>Cookies</i> tersebut tidak diperuntukkan untuk digunakan pada saat melakukan akses data lain yang Pengguna miliki di perangkat komputer Pengguna, selain dari yang telah Pengguna setujui untuk disampaikan.</li>
                    <li>Walaupun secara otomatis perangkat komputer Pengguna akan menerima <i>cookies</i>, Pengguna dapat menentukan pilihan untuk melakukan modifikasi melalui pengaturan <i>browser</i> Pengguna yaitu dengan memilih untuk menolak <i>cookies</i> (pilihan ini dapat membatasi layanan optimal pada saat melakukan akses ke situs).</li>
                    <li><span class="title-app">JakPreneur</span> menggunakan fitur <i>Google Analytics Demographics and Interest</i>. Data yang kami peroleh dari fitur tersebut, seperti umur, jenis kelamin, minat Pengguna, dan lain-lain, akan kami gunakan untuk pengembangan situs dan konten <span class="title-app">JakPreneur</span>. Jika tidak ingin data Pengguna terlacak oleh <i>Google Analytics</i>, Pengguna dapat menggunakan <i>Add-On Google Analytics Opt-Out Browser</i>.</li>
                    <li><span class="title-app">JakPreneur</span> dapat menggunakan fitur-fitur yang disediakan oleh Pihak Ketiga dalam rangka meningkatkan layanan dan konten <span class="title-app">JakPreneur</span>, termasuk di antaranya ialah penyesuaian dan penyajian iklan kepada setiap Pengguna berdasarkan minat atau riwayat kunjungan. Jika Pengguna tidak ingin iklan ditampilkan berdasarkan penyesuaian tersebut, maka Pengguna dapat mengaturnya melalui <i>browser</i>.</li>
                  </ol>
                </p>

                <p><span class="sub-title font-weight-bold">Pilihan Pengguna dan Transparansi</span></p>
                <p>
                  <ol type="1">
                    <li>Perangkat seluler pada umumnya (android dan sebagainya) memiliki pengaturan sehingga aplikasi <span class="title-app">JakPreneur</span> tidak dapat mengakses data tertentu tanpa persetujuan dari Pengguna. Perangkat Android akan memberikan pemberitahuan kepada Pengguna saat aplikasi <span class="title-app">JakPreneur</span> pertama kali dimuat. Dengan menggunakan aplikasi dan memberikan akses terhadap aplikasi, Pengguna dianggap memberikan persetujuannya terhadap Kebijakan Privasi.</li>
                    <li>Setelah konten dibuat, Pengguna memiliki kesempatan untuk memberikan penilaian dan ulasan terhadap akun satu sama lain. Informasi ini mungkin dapat dilihat secara publik dengan persetujuan Pengguna.</li>
                    <li>Pengguna dapat mengakses dan mengubah informasi berupa alamat <i>email</i>, nomor telepon, tanggal lahir, jenis kelamin, daftar alamat, melalui fitur Pengaturan pada aplikasi.</li>
                    <li>Pengguna dapat menarik diri dari informasi atau notifikasi berupa buletin, ulasan, diskusi konten, pesan pribadi, atau pesan pribadi dari Admin yang dikirimkan oleh <span class="title-app">JakPreneur</span> melalui fitur Pengaturan pada aplikasi. <span class="title-app">JakPreneur</span> tetap dapat mengirimkan pesan atau <i>email</i> berupa keterangan transaksi atau informasi terkait akun Pengguna.</li>
                    <li>Sejauh diizinkan oleh ketentuan yang berlaku, Pengguna dapat menghubungi <span class="title-app">JakPreneur</span> untuk melakukan penarikan persetujuan terhadap perolehan, pengumpulan, penyimpanan, pengelolaan, dan penggunaan data Pengguna. Apabila terjadi demikian maka Pengguna memahami konsekuensi bahwa Pengguna tidak dapat menggunakan layanan aplikasi <span class="title-app">JakPreneur</span>.</li>
                  </ol>
                </p>

                <p><span class="sub-title font-weight-bold">Penyimpanan dan Penghapusan Informasi</span></p>
                <p><span class="title-app">JakPreneur</span> akan menyimpan informasi selama akun Pengguna tetap aktif dan dapat melakukan penghapusan sesuai dengan ketentuan peraturan hukum yang berlaku.</p>

                <p><span class="sub-title font-weight-bold">Pembaruan Kebijakan Privasi</span></p>
                <p><span class="title-app">JakPreneur</span> dapat sewaktu-waktu melakukan perubahan atau pembaruan terhadap Kebijakan Privasi ini. <span class="title-app">JakPreneur</span> menyarankan agar Pengguna membaca secara seksama dan memeriksa halaman Kebijakan Privasi ini dari waktu ke waktu untuk mengetahui perubahan apa pun. Dengan tetap mengakses dan menggunakan layanan aplikasi <span class="title-app">JakPreneur</span>, maka Pengguna dianggap menyetujui perubahan-perubahan dalam Kebijakan Privasi.</p>

              </b-col>
            </b-row>
          </b-container>
        </div>
      </transition>
    </section>

    <div id="page-foot" class="pt-0 mb-5">
      <b-container>
        <scrollactive
          class="my-nav"
          :itemchanged="onItemChanged"
          :offset="125"
        >
          <b-link href="#privacy-policy" class="btn btn-outline-orange rounded-pill scrollactive-item">Kebijakan Privasi</b-link>
          <b-link href="#term-condition" class="btn btn-outline-orange rounded-pill scrollactive-item">Syarat & Ketentuan</b-link>
        </scrollactive>
      </b-container>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PrivacyPolicy',
  data() {
    return {
      loading: false,
    }
  },
  methods: {
    onItemChanged() {

    }
  }
}
</script>

<style>
  #term-condition-content p {
    /* color: #000000 !important; */
    font-size: 1.2rem !important;
  }
  .privacy-policy, .term-condition {
    padding-top: 0 !important;
  }
  .btn-outline-orange {
    background-color: #fff !important;
    border: 1px solid #ff6600 !important;
    color: #ff6600 !important;
    text-shadow: none !important;
  }
  .btn-outline-orange:hover {
    background-color: #ff6600 !important;
    border: 1px solid #ff6600 !important;
    color: #ffffff !important;
    text-shadow: none !important;
  }
  .sub-title {
    color: #000000;
  }
  .title-app {
    font-weight: bold !important;
    color: #ff6600 !important;
  }
  [type="1"] {
    list-style-type: decimal !important;
    list-style-position: outside !important;
  }
  [type="a"] {
    list-style-type: lower-alpha !important;
    list-style-position: outside !important;
  }
</style>
