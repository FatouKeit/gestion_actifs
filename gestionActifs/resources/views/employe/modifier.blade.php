<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')
    <div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier l'employe</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('employe/afficher') }}">Liste des employés</a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier un employé</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">MODIFIER EMPLOYE</h6>
        </div>
        <div class="card-body">
        @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif

        @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <form method="POST" action="/modifier_employe/traitement">
    @csrf     

    <input type="text" name="id" style="display: none;" value="{{ $employes->id }}" >

    <div class="form-group">
        <label for="libelle">Nom :</label>
        <input type="text" class="form-control" id="nom" name="nom" aria-describedby="emailHelp" value="{{ $employes->nom }}" required="required">
    </div>

    <div class="form-group">
        <label for="description">Prénom :</label>
        <input type="text" class="form-control" id="prenom" name="prenom" aria-describedby="emailHelp" value="{{ $employes->prenom }}" required="required">
    </div>

    <div class="form-group">
        <label for="description">Téléphone :</label>
        <input type="number" class="form-control" id="tel" name="tel" aria-describedby="emailHelp" value="{{ $employes->tel }}" required="required">
    </div>

    <div class="form-group">
        <label for="description">Email</Em> :</label>
        <input type="text" class="form-control" id="email" name="email" aria-describedby="emailHelp" value="{{ $employes->email }}" required="required">
    </div>

    <div class="form-group">
        <label for="description">Adresse :</label>
        <input type="text" class="form-control" id="adresse" name="adresse" aria-describedby="emailHelp" value="{{ $employes->adresse }}" required="required">
    </div>
    <!-- <div class="form-group">
        <label for="id_admin">Admin :</label>
        <input type="number" class="form-control" id="id_admin" name="id_admin" value="{{ $employes->id_admin }}">
    </div> -->

    <div class="form-group">
              <label for="id_local">Service :</label>
              <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_local">
              <option value="" disabled selected>Local occupé</option>
              @foreach ($locals->where('type', 'Service Administration') as $local)
                <option value="{{ $local->id }}" {{ $local->id == $employes->id_local ? 'selected' : '' }}>{{ $local->libelle }}</option>
            @endforeach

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
