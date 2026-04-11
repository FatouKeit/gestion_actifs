<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Détails sur l'entretien</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('entretienactif/afficher') }}">Liste des entretiens</a></li>
      <li class="breadcrumb-item active" aria-current="page">Détails sur l'entretien</li>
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
            <!-- Informations de l'entretien -->
            <strong>ACTIFS CONCERNES</strong><br>
            
            <strong><a href="{{ route('actif/details', ['id' => $entretienactif->actif->id]) }}">{{ $entretienactif->actif->libelle }}</a></strong> - état: {{ $entretienactif->actif->etat }} <br> <br>
            
            

            <strong>ENTRETIEN CONCERNE</strong><br>
            <strong>Type : </strong>{{ $entretienactif->type }} <br>
            <strong>Tache : </strong>{{ $entretienactif->tache }} <br>
            <strong>Prix : </strong>{{ $entretienactif->prix }} <br>

            <hr>
            <strong>CARACTERISTIQUES</strong><br>
            <strong>Date début : </strong>{{ $entretienactif->date_debut }} <br>
            <strong>Date fin : </strong>{{ $entretienactif->date_fin }} <br>

            <hr>
            <strong>PERMISSIONS</strong><br>
            <strong style="color: red;">Créé par l'admin : </strong>****<br>
            <strong style="color: red;">Créé le : </strong>{{ $entretienactif->created_at }}<br>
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
