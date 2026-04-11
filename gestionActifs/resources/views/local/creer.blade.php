
@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ajouter un local</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('local/afficher') }}">Liste des locaux</a></li>
      <li class="breadcrumb-item active" aria-current="page">Ajouter un local</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">NOUVEAU LOCAL</h6>
        </div>
        <div class="card-body">
          
        @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="/local/traitement">
    @csrf     

    <div class="form-group">
                      <label for="type">Type :</label>
                      <select class="form-control" id="type" name="type">
                      <option value="" disabled selected>Sélectionnez le type de local :</option>  
                      <option>Salle de classe</option>
                        <option>Service Administration</option>
                      </select>
    </div>

    <div class="form-group">
        <label for="description">Libellé :</label>
        <input type="text" class="form-control" id="libelle" name="libelle" aria-describedby="emailHelp">
    </div>

    <div class="form-group">
        <label for="description">Description :</label>
        <input type="text" class="form-control" id="description" name="description" aria-describedby="emailHelp">
    </div>

    <div class="form-group">
                      <label for="disponibilite">Disponibilité :</label>
                      <select class="form-control" id="disponibilite" name="disponibilite">
                      <option value="" disabled selected>Sélectionnez la disponibilité du local :</option>  
                      <option>Disponible</option>
                        <option>Non disponible</option>
                        <option>Reservé</option>
                      </select>
    </div>

    <div class="form-group">
                      <label for="etat">Etat :</label>
                      <select class="form-control" id="etat" name="etat">
                      <option value="" disabled selected>Sélectionnez l'état du local :</option>  
                      <option>Bon</option>
                      <option>Défectueux</option>
                      <option>A repeindre</option>
                      <option>En maintenance</option>
                      <option>Hors service</option>
                      </select>
    </div>

    <!-- <div class="form-group">
        <label for="id_admin">Admin :</label>
        <input type="number" class="form-control" id="id_admin" name="">
    </div> -->

    <button type="submit" class="btn btn-primary">Ajouter</button>
</form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
