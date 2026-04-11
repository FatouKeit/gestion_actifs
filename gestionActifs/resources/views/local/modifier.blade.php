<head>
  <base href="{{ \URL::to('/') }}">
</head>

@extends('master')

@section('content')
    <div class="container-fluid wrapper" id="container-wrapper">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Modifier le local</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Tableau de bord</li>
                <li class="breadcrumb-item"><a href="{{ route('local/afficher') }}">Liste des locaux</a></li>
                <li class="breadcrumb-item active" aria-current="page">Modifier un local</li>
            </ol>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Form Basic -->
                <div class="card mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">MODIFIER LOCAL</h6>
                    </div>
                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="/modifier_local/traitement">
                            @csrf     
                            
                            <input type="hidden" name="id" value="{{ $locals->id }}">

                            <div class="form-group">
                                <label for="libelle">Libellé :</label>
                                <input type="text" class="form-control" id="libelle" name="libelle" aria-describedby="emailHelp" value="{{ $locals->libelle }}">
                            </div>

                            <div class="form-group">
                                <label for="type">Type :</label>
                                <select class="form-control" id="type" name="type">
                                   
                                    <option>Salle de classe</option>
                                    <option>Service Administration</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="description">Description :</label>
                                <input type="text" class="form-control" id="description" name="description" aria-describedby="emailHelp" value="{{ $locals->description }}">
                            </div>

                            <div class="form-group">
                                <label for="disponibilite">Disponibilité :</label>
                                <select class="form-control" id="disponibilite" name="disponibilite" required="required">        
                                    <option {{ $locals->disponibilite == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                    <option {{ $locals->disponibilite == 'Non disponible' ? 'selected' : '' }}>Non disponible</option>
                                    <option {{ $locals->disponibilite == 'Réservé' ? 'selected' : '' }}>Réservé</option>
                                </select>
                            </div>               

                            <div class="form-group">
                                <label for="etat">Etat :</label>
                                <select class="form-control" id="etat" name="etat" required="required">
                                    
                                    <option {{ $locals->etat == 'Bon' ? 'selected' : '' }}>Bon</option>
                                    <option {{ $locals->etat == 'Défectueux' ? 'selected' : '' }}>Défectueux</option>
                                    <option {{ $locals->etat == 'A repeindre' ? 'selected' : '' }}>A repeindre</option>
                                    <option {{ $locals->etat == 'En maintenance' ? 'selected' : '' }}>En maintenance</option>
                                    <option {{ $locals->etat == 'Hors service' ? 'selected' : '' }}>Hors service</option>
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
