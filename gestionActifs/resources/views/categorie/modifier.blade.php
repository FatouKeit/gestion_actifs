<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')
    <div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier la categorie</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('categorie/afficher') }}">Liste des categories</a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier une categorie</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">MODIFIER CATEGORIE</h6>
        </div>
        <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif

        <form method="POST" action="/modifier_categorie/traitement">
    @csrf     

    <input type="text" name="id" style="display: none;" value="{{ $categories->id }}" >

    <div class="form-group">
        <label for="libelle">Libellé :</label>
        <input type="text" class="form-control" id="libelle" name="libelle" aria-describedby="emailHelp" value="{{ $categories->libelle }}">
    </div>

    <div class="form-group">
        <label for="description">Description :</label>
        <input type="text" class="form-control" id="description" name="description" aria-describedby="emailHelp" value="{{ $categories->description }}">
    </div>

    <!-- <div class="form-group">
        <label for="id_admin">Admin :</label>
        <input type="number" class="form-control" id="id_admin" name="id_admin" value="{{ $categories->id_admin }}">
    </div> -->

    <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
