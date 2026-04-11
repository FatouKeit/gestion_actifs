<head>
        <style>
          #color {
  background-color: #3A9D23;
  /* Autres styles de votre choix */
}

        </style>
      </head>

<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#" id="color">
        <div class="sidebar-brand-icon">
          <img src="img/logo/logo2.png">
        </div>
        <div class="sidebar-brand-text mx-3">MyAssets</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="/accueil">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Tableau de bord</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Bienvenue!
      </div>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('profil') }}">
        <i class="far fa-fw fa-window-maximize"></i>
          <span>Profil</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('entretien') }}">
        <i class="far fa-fw fa-window-maximize"></i>
          <span>Entretiens</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('message') }}">
        <i class="fas fa-fw fa-chart-area"></i>
          <span>Messages</span>
        </a>
      </li>
    </ul>
    <!-- Sidebar -->