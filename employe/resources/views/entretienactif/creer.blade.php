@extends('master')
<head>
    <base href="{{ \URL::to('/') }}">
   
    <style>
        .added-actif {
            margin-top: 10px;
        }
        .remove-actif {
            margin-left: 5px;
            cursor: pointer;
        }
    </style>
</head>

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Ajouter un entretien</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Tableau de bord</li>
            <li class="breadcrumb-item"><a href="{{ route('entretienactif/afficher') }}">Liste des entretiens</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ajouter un entretien</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Form Basic -->
            <div class="card mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">NOUVEL ENTRETIEN</h6>
                </div>
                <div class="card-body">
                @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

<!-- Reste du contenu de la page -->


                    <form method="POST" action="/entretienactif/traitement">
                        @csrf     

                <div class="form-group">
                <label for="id_actif">Sélectionnez l'actif à entretenir :</label>
                <select class="form-control" name="id_actif" id="id_actif">
                    <option value="" disabled selected>Sélectionner</option>
                    @foreach ($actifs as $actif)
                        <option value="{{ $actif->id }}">
                            N°{{ $actif->id }} - {{ $actif->libelle }}
                        </option>
                    @endforeach
                </select>
                </div>

                  <div class="form-group">
                      <label for="type">Type de l'entretien:</label>
                      <select class="form-control" id="type" name="type" required="required">
                      <option value="" disabled selected>Sélectionner</option>
                      <option>Préventif</option>
                    <option>Correctif</option>
                    <option>Autre</option>
                      </select>
                  </div>

                  <div class="form-group">
                      <label for="tache">Tache de l'entretien:</label>
                      <select class="form-control" id="tache" name="tache" required="required">
                      <option value="" disabled selected>Sélectionner</option>
                      <option>Nettoyage</option>
                    <option>Inspection</option>
                    <option>Réparation</option>
                    <option>Remplacement</option>
                    <option>Autre</option>
                      </select>
                  </div>

                        <div class="form-group">
                            <label for="prix">Prix de l'entretien :</label>
                            <input type="number" class="form-control" id="prix" name="prix" aria-describedby="emailHelp" required="required">
                        </div>

                        <div class="form-group">
    <label for="date_debut">Date début :</label>
    <input type="date" class="form-control" id="date_debut" name="date_debut" aria-describedby="emailHelp" required="required">
    @error('date_debut')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="date_fin">Date fin :</label>
    <input type="date" class="form-control" id="date_fin" name="date_fin" aria-describedby="emailHelp" required="required">
    @error('date_fin')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror
</div>

<!-- ... autres champs avec leurs erreurs correspondantes -->


                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
