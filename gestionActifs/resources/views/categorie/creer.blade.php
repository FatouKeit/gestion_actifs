
@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ajouter une catégorie</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('categorie/afficher') }}">Liste des catégories</a></li>
      <li class="breadcrumb-item active" aria-current="page">Ajouter une catégorie</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">NOUVELLE CATEGORIE</h6>
        </div>
        <div class="card-body">
          
        @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger" role="alert" style="text-align:center;">
                {{ session('error') }}
        </div>
        @endif

        <form method="POST" action="/categorie/traitement">
    @csrf     
    @csrf
    
    <div class="form-group">
        <label for="libelle">Libellé :</label>
        <input type="text" class="form-control" id="libelle" name="libelle" aria-describedby="emailHelp" required>
    </div>

    <div class="form-group">
        <label for="description">Description :</label>
        <input type="text" class="form-control" id="description" name="description" aria-describedby="emailHelp" required>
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
