<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Modifier l'installation</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('installation/afficher') }}">Liste des installations</a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier une installation</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">MODIFIER INSTALLATION</h6>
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

          <form method="POST" action="/modifier_installation/traitement">
            @csrf
            @csrf

            <input type="text" name="id" style="display: none;" value="{{ $installations->id }}">

            <div class="form-group">
              <label for="id_local">Local :</label>
              <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_local" required="required">
    
    @foreach ($locals as $local)
        <option value="{{ $local->id }}" {{ $local->id == $installations->id_local ? 'selected' : '' }}>N°{{ $local->id }}: {{ $local->type }}, libellé={{ $local->libelle }} </option>
    @endforeach
</select>
            </div>

            <div class="form-group">
              <label for="id_actif">Actif affecté :</label>
              <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_actif" required="required">
    
    @foreach ($actifs as $actif)
        <option value="{{ $actif->id }}" {{ $actif->id == $installations->id_actif ? 'selected' : '' }}>N°{{ $actif->id }}: {{ $actif->libelle }}, état={{ $actif->etat }}</option>
    @endforeach
</select>
            </div>

            <div class="form-group">
        <label for="date_instale">Date d'installation :</label>
        <input type="date" class="form-control" id="date_instale" name="date_instale" aria-describedby="emailHelp" required="required" value="{{ $installations->date_instale }}">
    </div>

    <div class="form-group">
        <label for="date_desinstale">Date de désinstallation :</label>
        <input type="date" class="form-control" id="date_desinstale" name="date_desinstale" aria-describedby="emailHelp" required="required" value="{{ $installations->date_desinstale }}">
    </div>

            <button type="submit" class="btn btn-primary">Modifier</button>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
