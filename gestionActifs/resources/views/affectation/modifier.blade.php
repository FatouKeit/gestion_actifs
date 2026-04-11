<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier l'affectation</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('affectation/afficher') }}">Liste des affectations</a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier une affectation</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">MODIFIER AFFECTATION</h6>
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

          <form method="POST" action="/modifier_affectation/traitement">
            @csrf
            @csrf

            <input type="text" name="id" style="display: none;" value="{{ $affectations->id }}">

            <div class="form-group">
              <label for="id_employe">Employé :</label>
              <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_employe" required="required">
    
    @foreach ($employes as $employe)
        <option value="{{ $employe->id }}" {{ $employe->id == $affectations->id_employe ? 'selected' : '' }}>{{ $employe->nom }} {{ $employe->prenom }}</option>
    @endforeach
</select>
            </div>

            <div class="form-group">
              <label for="id_actif">Actif affecté :</label>
              <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_actif" required="required">
    
    @foreach ($actifs as $actif)
        <option value="{{ $actif->id }}" {{ $actif->id == $affectations->id_actif ? 'selected' : '' }}>{{ $actif->libelle }}</option>
    @endforeach
</select>
            </div>

            <div class="form-group">
              <label for="date_retour">Date de retour :</label>
              <input type="text" class="form-control" id="date_retour" name="date_retour" aria-describedby="emailHelp" required="required" value="{{ $affectations->date_retour }}">
            </div>

            <button type="submit" class="btn btn-primary">Modifier</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
