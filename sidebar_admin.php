    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="../home_admin" class="nav-link <?=  ($hal == "beranda_admin") ? "active" : "" ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Beranda
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../data_akademik" class="nav-link <?= ($hal == "data_akademik") ? "active" : "" ?>">
              <i class="nav-icon bi bi-mortarboard-fill"></i>
              <p>
                Akademik
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../data_matkul" class="nav-link <?= ($hal == "data_matkul") ? "active" : "" ?>">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Matkul
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../data_dosen" class="nav-link <?= ($hal == "data_dosen") ? "active" : "" ?>">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Dosen
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../data_mahasiswa" class="nav-link <?= ($hal == "data_mahasiswa") ? "active" : "" ?>">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Mahasiswa
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../data_admin_administrator" class="nav-link <?= ($hal == "data_admin_administrator") ? "active" : "" ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                User
              </p>
            </a>
          </li>
         <li class="nav-item">
            <a href="../data_jurusan" class="nav-link <?= ($hal == "data_jurusan") ? "active" : "" ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Jurusan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../admin_kelas_matkul" class="nav-link <?=  ($hal == "kelas_matkul") ? "active" : "" ?>">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Kelas Matkul
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="../admin_ganti_password" class="nav-link <?= ($hal == "ganti_password") ? "active" : "" ?>">
              <i class="nav-icon fas fa-lock"></i>
              <p>
                Ganti Password
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="../logout.php" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Log Out</p>
            </a>
          </li>
        </ul>
      </nav>