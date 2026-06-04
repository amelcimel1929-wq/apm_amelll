<!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center justify-content-between">

      <h1 class="logo"><a href="{{ route('pengaduanku.index') }}">APM</a></h1>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link {{ request()->routeIs('pengaduanku.*') ? 'active' : '' }}" href="{{ route('pengaduanku.index') }}">Pengaduanku</a></li>
          <li><a class="nav-link {{ request()->routeIs('profileuser.*') ? 'active' : '' }}" href="{{ route('profileuser.index') }}">Profile</a></li>
          <li>
            <form id="logout-form-menu" action="{{ route('logout.masyarakat') }}" method="POST" class="d-none">
              @csrf
            </form>
            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form-menu').submit();">Signout</a>
          </li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->

    </div>
  </header><!-- End Header -->
