  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link collapsed" href="/Dashboard">
              <i class="bi bi-motherboard"></i>
              <span>Dashboard</span>
            </a>
        </li>
    @if (auth()->user()->level == 'Admin')
      <li class="nav-item">
        <a class="nav-link collapsed" href="/dataPetugas">
          <i class="bi bi-diagram-3"></i>
          <span>Data Petugas</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="/">
          <i class="bi bi-check-square-fill"></i>
          <span>Data Validasi</span>
        </a>
      </li>

    @elseif (auth()->user()->level == 'Petugas')

    <li class="nav-item">
      <a class="nav-link collapsed" href="/databus">
        <i class="bi bi-bus-front"></i>
        <span>Data Bus</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="/rekap">
        <i class="bi bi-bookmark"></i>
        <span>Data Rekap Bus</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="/datapenumpang">
        <i class="bi bi-people"></i>
        <span>Data Penumpang</span>
      </a>
    </li>

    <li class="nav-item">
      <a class="nav-link collapsed" href="/kelolaevent">
        <i class="bi bi-file-bar-graph"></i>
        <span>Data Event Tahunan</span>
      </a>
    </li>

    @endif

      <li class="nav-item">
        <a class="nav-link collapsed" href="/Profile">
          <i class="bi bi-file-person"></i>
          <span>Profile</span>
        </a>
      </li>

    {{-- <li class="nav-item">
      <a class="nav-link collapsed" data-bs-target="#icons-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-arrow-counterclockwise"></i><span>Unknown</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="icons-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
          <a href="#">
            <i class="bi bi-circle"></i><span>1</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bi bi-circle"></i><span>2</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bi bi-circle"></i><span>3</span>
          </a>
        </li>
      </ul>
    </li><!-- End Unknown Nav -->

      {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="pages-register.html">
          <i class="bi bi-card-list"></i>
          <span>Register</span>
        </a>
      </li><!-- End Register Page Nav -->

      <li class="nav-item">
        <a class="nav-link collapsed" href="pages-login.html">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Login</span>
        </a>
      </li><!-- End Login Page Nav --> --}}

    </ul>

  </aside><!-- End Sidebar-->
