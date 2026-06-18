  <!-- Start Sidebar -->
  <aside class="sidebar-wrapper" data-simplebar="true">
      <div class="sidebar-header">
          <div>
              <!-- Jika menggunakan Laravel -->
              <img src="{{ asset('/image/BRIlogo.png') }}" class="logo-icon" alt="logo icon">

              <!-- Jika tidak menggunakan Laravel, pastikan gambar ada di public/assets/image -->
              <!-- <img src="/assets/image/BRIlogo.png" class="logo-icon" alt="logo icon"> -->
          </div>
          <div>
              <h4 class="logo-text">MyBRI</h4>
          </div>
          <div class="toggle-icon ms-auto">
              <ion-icon name="menu-sharp"></ion-icon>
          </div>
      </div>

      <!-- Navigation -->
      <ul class="metismenu" id="menu">
          <li>
              <a href="/dashboard">
                  <div class="parent-icon">
                      <ion-icon name="home-sharp"></ion-icon>
                  </div>
                  <div class="menu-title">Dashboard</div>
              </a>
          </li>

          <li>
              <a href="/laporan">
                  <div class="parent-icon">
                      <i class="lni lni-archive"></i>
                  </div>
                  <div class="menu-title">Laporan</div>
              </a>
          </li>
          @if (Auth::user()->role == 'headadmin')
              <li>
                  <a href="/cabang">
                      <div class="parent-icon">
                          <i class="lni lni-map-marker"></i>
                      </div>
                      <div class="menu-title">Cabang</div>
                  </a>
              </li>

              <li>
                  <a href="/akun">
                      <div class="parent-icon">
                          <i class="lni lni-user"></i>
                      </div>
                      <div class="menu-title">Akun</div>
                  </a>
              </li>
          @endif

          <li>
              <a href="/info">
                  <div class="parent-icon">
                      <i class="lni lni-image"></i>
                  </div>
                  <div class="menu-title">Info</div>
              </a>
          </li>

          <li>
              <a href="/ubahpassword">
                  <div class="parent-icon">
                      <i class="lni lni-lock"></i>
                  </div>
                  <div class="menu-title">Ubah Password</div>
              </a>
          </li>


      </ul>
      <!-- End Navigation -->
  </aside>
  <!-- End Sidebar -->

  <!--end sidebar -->
