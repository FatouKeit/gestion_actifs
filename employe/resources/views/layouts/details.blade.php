@extends('master')
<head>
<base href="{{ \URL::to('/') }}">
</head>

@section('content')
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Détails de l'actif</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/accueil">Home</a></li>
            <li class="breadcrumb-item"><a href="/index">Actifs</a></li>
            <li class="breadcrumb-item active" aria-current="page">Détails</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Détails de l'actif</h6>
                    <a href="{{ route('layouts.index') }}" class="btn btn-primary">Retour</a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="font-weight-bold">Libellé :</h5>
                            <p>{{ $actif->libelle }}</p>

                            <h5 class="font-weight-bold">Catégorie :</h5>
                            <p>{{ $actif->categorie->libelle }}</p>

                            <h5 class="font-weight-bold">Fabricant :</h5>
                            <p>{{ $actif->fabricant }}</p>

                            <h5 class="font-weight-bold">Modèle :</h5>
                            <p>{{ $actif->modele }}</p>
                        </div>

                        <div class="col-md-6">
                            <h5 class="font-weight-bold">Prix :</h5>
                            <p>{{ $actif->prix }}</p>

                            <h5 class="font-weight-bold">Quantité :</h5>
                            <p>{{ $actif->qte }}</p>

                            <h5 class="font-weight-bold">Etat :</h5>
                            <p>{{ $actif->etat }}</p>

                            <h5 class="font-weight-bold">Date d'affectation :</h5>
                            <p class="">
                                {{ $actif->affectation->created_at}}
                            </p>

                            <h5 class="font-weight-bold">Date de fin d'affectation :</h5>
                            <p class="" style="color:red;">
                                {{ $actif->affectation->date_retour}}
                            </p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
