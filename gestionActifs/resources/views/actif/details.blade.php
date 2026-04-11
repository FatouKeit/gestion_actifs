<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Détails sur l'actif</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('actif/afficher') }}">Liste des actifs</a></li>
      <li class="breadcrumb-item active" aria-current="page">Détails sur l'actif</li>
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
            
            <strong>Libellé : </strong>{{ $actif->libelle }} <br>
            <hr>
            <strong>CARACTERISTIQUES</strong><br>
            <strong>Catégorie : </strong>
              @if ($actif->categorie)
                  <a href="{{ route('categorie/details', ['id' => $actif->categorie->id]) }}">
                      {{ $actif->categorie->libelle }}
                 </a><br>
              @else
                 Catégorie non spécifiée<br>
              @endif
            <strong>Fabricant : </strong>{{ $actif->fabricant }} <br>
            <strong>Modèle : </strong>{{ $actif->modele }} <br>
            <strong>Fournisseur : </strong>{{ $actif->fournisseur }} <br>
            <strong>Quantité : </strong>{{ $actif->qte }} <br>
            <strong>Etat : </strong>{{ $actif->etat }} <br>
            <strong>Prix : </strong>{{ $actif->prix }} <br>

            <hr>
            <strong><i class="fas fa-info-circle"></i>
</strong><br>

<strong style="color: red;">Affecté à l'utilisateur : </strong>
@if ($actif->affectation)
    <a href="{{ route('employe/details', ['id' => $actif->affectation->employe->id]) }}">
       {{ $actif->affectation->employe->nom }} {{ $actif->affectation->employe->prenom }}
    </a><br>
@else
    Actif non affecté<br>
@endif
<strong style="color: red;">Date d'acquisition : </strong>{{ $actif->created_at }}<br>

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
