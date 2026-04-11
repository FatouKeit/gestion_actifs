@extends('master')

@section('content')
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Liste des entretiens</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/accueil">Tableau de bord</a></li>
            <li class="breadcrumb-item">Liste des entretiens</li>
        </ol>
    </div>

    <!-- Row -->
    <div class="row">
        <!-- Datatables -->
        <!-- DataTable with Hover -->
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">ENTRETIENS</h6>
                </div>
                <div class="table-responsive p-3">
                    @if ($hasEntretiens)
                    <table class="table table-bordered table-hover" id="dataTableHover">
                        <thead class="thead-light">
                            <tr>
                                <th>Actif</th>
                                <th>Type d'entretien</th>
                                <th>Tâche d'entretien</th>
                                
                                <th>Date de début</th>
                                <th>Date de fin</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($entretiens as $entretien)
                            <tr>
                                <td>{{ $entretien->actif->libelle }}</td>
                                <td>{{ $entretien->type }}</td>
                                <td>{{ $entretien->tache }}</td>
                                
                                <td style="color: red;">{{ $entretien->date_debut }}</td>
                                <td>{{ $entretien->date_fin }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <p class="text-center">Aucun entretien prévu.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!--Row-->
</div>
@endsection
