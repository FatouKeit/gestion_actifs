<!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/">
        <div class="sidebar-brand-icon">
          <img src="img/logo/logo2.png">
        </div>
        <div class="sidebar-brand-text mx-3">MyAssets</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="/">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Tableau de bord</span></a>
      </li>
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Inventaires
      </div>
      <li class="nav-item">
        <a class="nav-link" href="{{ route('actif/afficher') }}">
        <i class="far fa-file-alt"></i>
          <span>Actifs</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('categorie/afficher') }}">
        <i class="fas fa-fw fa-table"></i>
          <span>Catégories</span>
        </a>
      </li>
      
      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Ressources
      </div>

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTable" aria-expanded="true"
          aria-controls="collapseTable">
          <i class="fas fa-users"></i>
          <span>Employés</span>
        </a>
        <div id="collapseTable" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="{{ route('employe/afficher') }}">Employés</a>
            <a class="collapse-item" href="{{ route('affectation/afficher') }}">Affectations</a>
          </div>
        </di>
      </li>

      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseForm" aria-expanded="true"
          aria-controls="collapseForm">
          <i class="fas fa-building"></i>
          <span>Locaux</span>
        </a>
        <div id="collapseForm" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="{{ route('local/afficher') }}">Locaux</a>
            <a class="collapse-item" href="{{ route('installation/afficher') }}">Installation</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider">
      <div class="sidebar-heading">
        Rapports et entretiens
      </div>
      <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePage" aria-expanded="true"
          aria-controls="collapsePage">
          <i class="fab fa-fw fa-wpforms"></i>
          <span>Rapports</span>
        </a>
        <div id="collapsePage" class="collapse" aria-labelledby="headingPage" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="{{ route('rapport/inventaire/page_une') }}">Inventaires</a>
            <a class="collapse-item" href="{{ route('rapport/local/page_une') }}">Locaux</a>
            <a class="collapse-item" href="{{ route('rapport.historique.historique') }}">Journaux</a>
          </div>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('entretienactif/afficher') }}">
        <i class="fas fa-cogs"></i>
          <span>Entretiens</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="{{ route('message') }}">
        <i class="fas fa-envelope"></i>
          <span>Messages</span>
        </a>
      </li>
    </ul>
    <!-- Sidebar -->