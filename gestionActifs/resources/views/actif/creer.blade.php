
@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ajouter un actif</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('actif/afficher') }}">Liste des actifs</a></li>
      <li class="breadcrumb-item active" aria-current="page">Ajouter un actif</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">NOUVEL ACTIF</h6>
        </div>
        <div class="card-body">
          
        @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="/actif/traitement">
    @csrf     

    <div class="form-group">
        <label for="libelle">Libellé :</label>
        <input type="text" class="form-control" id="libelle" name="libelle" aria-describedby="emailHelp" required="required">
    </div>

    <div class="form-group">
                      <label for="id_categorie">Catégorie :</label>
                      <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_categorie" required="required">
                      <option value="" disabled selected>Sélectionnez la catégorie</option>
          @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}">{{ $categorie->libelle }}</option>
          @endforeach
                      </select>
    </div>

    <div class="form-group">
        <label for="libelle">Fabricant :</label>
        <input type="text" class="form-control" id="fabricant" name="fabricant" aria-describedby="emailHelp" required="required">
    </div>

    <div class="form-group">
        <label for="libelle">Modèle :</label>
        <input type="text" class="form-control" id="modele" name="modele" aria-describedby="emailHelp" required="required">
    </div>
    
    <div class="form-group">
        <label for="libelle">Quantité :</label>
        <input type="number" class="form-control" id="qte" name="qte" aria-describedby="emailHelp" required="required">
    </div>
    
    <div class="form-group">
        <label for="libelle">Prix :</label>
        <input type="number" class="form-control" id="prix" name="prix" aria-describedby="emailHelp" required="required">
    </div>

    <div class="form-group">
        <label for="libelle">Fournisseur :</label>
        <input type="text" class="form-control" id="fournisseur" name="fournisseur" aria-describedby="emailHelp" required="required">
    </div>

    <div class="form-group">
                      <label for="type">Etat de l'actif:</label>
                      <select class="form-control" id="etat" name="etat" required="required">
                      <option>Bon</option>
                   
                    <option>Mauvais</option>
                    <option>Perdu</option>
                    <option>Obsolète</option>
                      </select>
    </div>

    <button type="submit" class="btn btn-primary">Ajouter</button>
</form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
