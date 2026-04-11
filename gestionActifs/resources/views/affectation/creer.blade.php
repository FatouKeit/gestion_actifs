
@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ajouter une affectation</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item">Tableau de bord</li>
      <li class="breadcrumb-item"><a href="{{ route('affectation/afficher') }}">Liste des affectations</a></li>
      <li class="breadcrumb-item active" aria-current="page">Ajouter une affectation</li>
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">NOUVEL AFFECTATION</h6>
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

        <form method="POST" action="/affectation/traitement">
    @csrf 
    @csrf     

    <div class="form-group">
                      <label for="id_employe">Employé :</label>
                      <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_employe" required="required">
                      <option value="" disabled selected>Sélectionnez l'employe</option>
          @foreach ($employes as $employe)
            <option value="{{ $employe->id }}">{{ $employe->nom }} {{ $employe->prenom }}</option>
          @endforeach
                      </select>
    </div>

    <div class="form-group">
    <label for="id_actif">Actif affecté :</label>
    <select class="select2-single-placeholder form-control" id="select2SinglePlaceholder" name="id_actif" required="required">
        <option value="" disabled selected>Sélectionnez l'actif</option>
        @if ($actifs->isEmpty())
            <option disabled>Pas d'actifs à affecter</option>
        @else
            @foreach ($actifs as $actif)
                <option value="{{ $actif->id }}">{{ $actif->libelle }} - état: {{ $actif->etat }}</option>
            @endforeach
        @endif
    </select>
</div>


    <div class="form-group">
        <label for="date_retour">Date de retour :</label>
        <input type="date" class="form-control" id="date_retour" name="date_retour" aria-describedby="emailHelp" required="required">
    </div>

    <button type="submit" class="btn btn-primary">Ajouter</button>
</form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
