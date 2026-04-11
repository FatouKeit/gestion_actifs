<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier l'entretien</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('entretienactif/afficher') }}">Liste des entretiens</a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier un entretien</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">MODIFIER ENTRETIEN</h6>
        </div>
        <div class="card-body">
          @if (session('status'))
          <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
            {{ session('status') }}
          </div>
          @endif

          <form method="POST" action="/modifier_entretienactif/traitement">
            @csrf

            <input type="text" name="id" style="display: none;" value="{{ $entretienactifs->id }}">

            <div class="form-group">
                    <label for="select2Multiple">Sélectionnez le(s) actif(s) à entretenir :</label>
                    <select class="select2-multiple form-control" name="id_actif" multiple="multiple"
                      id="select2Multiple">
                      <option value="Actif"></option>
                      @foreach ($actifs as $actif)
            <option value="{{ $actif->id }}" {{ $actif->id == $entretienactifs->id_actif ? 'selected' : '' }}>N°{{ $actif->id }} : {{ $actif->libelle }}</option>
          @endforeach
                    </select>
                  </div>

                  <div class="form-group">
                      <label for="type">Type d'entretien:</label>
                      <select class="form-control" id="type" name="type" required="required" value="{{ $entretienactifs->type }}">
                      <option value="{{ $entretienactifs->id }}" disabled selected>{{ $entretienactifs->type }}</option>
                      <option>Préventif</option>
                    <option>Correctif</option>
                      </select>
    </div>

    <div class="form-group">
                      <label for="tache">Tache éffectuée :</label>
                      <select class="form-control" id="tache" name="tache" required="required" value="{{ $entretienactifs->tache }}">
                      <option value="{{ $entretienactifs->id }}" disabled selected>{{ $entretienactifs->tache }}</option>
                      <option>Nettoyage</option>
                    <option>Inspection</option>
                    <option>Réparation</option>
                    <option>Remplacement</option>
                    <option>Autre</option>
                      </select>
    </div>

                        <div class="form-group">
                            <label for="prix">Prix de l'entretien :</label>
                            <input type="number" class="form-control" id="prix" name="prix" aria-describedby="emailHelp" required="required" value="{{ $entretienactifs->prix }}">
                        </div>

    <div class="form-group">
        <label for="date_debut">Date début :</label>
        <input type="date" class="form-control" id="date_debut" name="date_debut" aria-describedby="emailHelp" required="required">
    </div>

    <div class="form-group">
        <label for="date_fin">Date fin :</label>
        <input type="date" class="form-control" id="date_fin" name="date_fin" aria-describedby="emailHelp" required="required">
    </div>

            <button type="submit" class="btn btn-primary">Modifier</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
