@extends('master')

@section('content')
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Tableau de bord</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/accueil">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </div>

    <div class="row mb-3">
        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">TOTAL ACTIFS</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalActifs }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Earnings (Annual) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">TOTAL ENTRETIENS</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEntretiens}}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actifs en possession -->
        <div class="col-xl-12 col-lg-7 mb-4" id="scroller">
            <div class="card">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">ACTIFS EN POSSESSION</h6>
                </div>
                <div class="table-responsive">
                    @if ($actifs && $actifs->count() > 0)
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th>Libellé</th>
                                    <th>Catégorie</th>
                                    <th>Fabricant</th>
                                    <th>Modèle</th>
                                    <th>Prix</th>
                                    <th>Quantité</th>
                                    <th>Etat</th>
                                    <th>Date affectation</th>
                                    <th>Date fin affectation</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($actifs as $actif)
                                    <tr>
                                        <td>{{ $actif->actif->libelle }}</td>
                                        <td>{{ $actif->actif->categorie->libelle }}</td>
                                        <td>{{ $actif->actif->fabricant }}</td>
                                        <td>{{ $actif->actif->modele }}</td>
                                        <td>{{ $actif->actif->prix }}</td>
                                        <td>{{ $actif->actif->qte }}</td>
                                        <td>{{ $actif->actif->etat }}</td>
                                        <td>{{ $actif->created_at }}</td>
                                        <td style="color: {{ $actif->date_retour ? 'red' : 'inherit' }}">{{ $actif->date_retour }}</td>
                                        <td>
                                            <a href="/details/{{ $actif->id }}" class="btn btn-primary">Voir</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-center">Aucun actif affecté.</p>
                    @endif
                </div>
                <div class="card-footer"></div>
            </div>
        </div>

        <!-- Message From Customer-->

    </div>
    <!--Row-->

    <!-- Modal Logout -->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabelLogout">Ohh Non!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Etes-vous sûre de vouloir vous déconnecter?</p>
                </div>
                <div class="modal-footer">
                    <button type="button"class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
                    <a href="/" class="btn btn-primary">Deconnexion</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
