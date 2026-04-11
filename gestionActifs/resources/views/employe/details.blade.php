<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Détails sur l'employe</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('employe/afficher') }}">Liste des employés</a></li>
      <li class="breadcrumb-item active" aria-current="page">Détails sur l'employé</li>
    </ol>
  </div>
  <!-- Dropdown Basic and Sizing -->
  <div class="row">
    <div class="col-lg-8">
      <!-- Dropdown Basics -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">Détails</h6>
        </div>
        <div class="card-body">
          <p>
            <!-- Informations de l'actif -->
            <strong>Nom : </strong>{{ $employe->nom }}<br>
            <strong>Prénom : </strong>{{ $employe->prenom }}<br>
            
            <hr>
            <strong>CARACTERISTIQUES</strong><br>
            <strong>Téléphone : </strong>{{ $employe->tel }}<br>
            <strong>Email : </strong>{{ $employe->email }}<br>
            <strong>Adresse : </strong>{{ $employe->adresse }}<br>
            <strong>Service de travail : </strong>
              @if ($employe->local)
                  <a href="{{ route('local/details', ['id' => $employe->local->id]) }}">
                      {{ $employe->local->libelle }}
                  </a><br>
              @else
                  Service de travail non spécifié<br>
              @endif

            <hr>
            <strong><i class="fas fa-info-circle"></i></strong><br>
           
            <strong style="color: red;">Créé le : </strong>{{ $employe->created_at }}<br>
          </p>
          
        </div>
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
          <p>Êtes-vous sûr de vouloir vous déconnecter?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
          <a href="login.html" class="btn btn-primary">Déconnexion</a>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
