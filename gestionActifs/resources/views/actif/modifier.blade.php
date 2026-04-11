<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier l'actif</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('actif/afficher') }}">Liste des actifs</a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier un actif</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">MODIFIER ACTIF</h6>
        </div>
        <div class="card-body">
          @if (session('status'))
          <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
            {{ session('status') }}
          </div>
          @endif

          <form method="POST" action="/modifier_actif/traitement">
            @csrf

            <input type="text" name="id" style="display: none;" value="{{ $actifs->id }}">

            <div class="form-group">
              <label for="libelle">Libelle :</label>
              <input type="text" class="form-control" id="libelle" name="libelle" aria-describedby="emailHelp" required="required" value="{{ $actifs->libelle }}">
            </div>

            <div class="form-group">
              <label for="id_categorie">Catégorie :</label>
              <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_categorie" required="required">
    
    @foreach ($categories as $categorie)
        <option value="{{ $categorie->id }}" {{ $categorie->id == $actifs->id_categorie ? 'selected' : '' }}>{{ $categorie->libelle }}</option>
    @endforeach
</select>
            </div>

            <div class="form-group">
              <label for="fabricant">Fabricant :</label>
              <input type="text" class="form-control" id="fabricant" name="fabricant" aria-describedby="emailHelp" required="required" value="{{ $actifs->fabricant }}">
            </div>

            <div class="form-group">
              <label for="modele">Modèle :</label>
              <input type="text" class="form-control" id="modele" name="modele" aria-describedby="emailHelp" value="{{ $actifs->modele }}">
            </div>

            <div class="form-group">
              <label for="qte">Quantité :</label>
              <input type="number" class="form-control" id="qte" name="qte" aria-describedby="emailHelp" required="required" value="{{ $actifs->qte }}">
            </div>

            <div class="form-group">
              <label for="prix">Prix :</label>
              <input type="number" class="form-control" id="prix" name="prix" aria-describedby="emailHelp" value="{{ $actifs->prix }}">
            </div>

            <div class="form-group">
              <label for="fournisseur">Fournisseur :</label>
              <input type="text" class="form-control" id="fournisseur" name="fournisseur" aria-describedby="emailHelp" required="required" value="{{ $actifs->fournisseur }}">
            </div>

            <div class="form-group">
              <label for="type">Etat de l'actif:</label>
              <select class="form-control" id="etat" name="etat" required="required">
                <option {{ $actifs->etat == 'Bon' ? 'selected' : '' }}>Bon</option>
               
                <option {{ $actifs->etat == 'Mauvais' ? 'selected' : '' }}>Mauvais</option>
                <option {{ $actifs->etat == 'Perdu' ? 'selected' : '' }}>Perdu</option>
                <option {{ $actifs->etat == 'Obsolète' ? 'selected' : '' }}>Obsolète</option>
              </select>
            </div>

            <button type="submit" class="btn btn-primary">Modifier</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
