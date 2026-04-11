@extends('master')

<head>
  <style>
    .custom-btn {
      margin-right: 5px; /* Ajoute une marge de 5 pixels à droite de chaque bouton */
    }

    .dropdown-menu-dark {
      background-color: #343a40; /* Couleur de fond sombre */
    }

    .dropdown-item-dark {
      color: #fff; /* Couleur du texte en blanc */
    }
  </style>
</head>

@section('content')

<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Inventaires</h1>
    <div class="btn-group dropright">
      <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Rapports
      </button>
      <div class="dropdown-menu dropdown-menu-dark">
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actif.valeur_totale') }}">Valeur totale</a>
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actif.quantite_totale') }}">Quantité totale</a>
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actifs.entretien') }}">Entretien</a>
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actifs.mauvais-etat') }}">Mauvais état</a>
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actifs.perdu') }}">Perdu</a>
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actifs.affecter') }}">Affecté</a>
        <a class="dropdown-item dropdown-item-dark" href="{{ route('actifs.obsolete') }}">Obsolète</a>

      </div>
    </div>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="./">Tableau de bord</a></li>
      <li class="breadcrumb-item">Rapports</li>
      <li class="breadcrumb-item">Inventaires</li>
    </ol>
  </div>

  <!-- Row -->
  <div class="row">
    <!-- Datatables -->
    <!-- DataTable with Hover -->
    <div class="col-lg-12">
      <div class="card mb-4">


        <!--  ------PAGE INTEGREE------  -->
        @yield('content2')
        <!--  ------FIN PAGE INTEGREE------  -->


      </div>
    </div>
  </div>
  <!-- Row -->


  <!-- Modal Logout -->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabelLogout">Ohh Non!</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Etes-vous sûre de vouloir vous déconnecter?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
          <a href="login.html" class="btn btn-primary">Deconnexion</a>
        </div>
      </div>
    </div>
  </div>

</div>

@endsection
