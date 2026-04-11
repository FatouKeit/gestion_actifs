<head>
    <base href="{{ \URL::to('/') }}">
    <style>
        .span {
            color: red;
            font-weight: bold;
            padding: 5px 15px;
            margin: 0px 5px;
        }

        .text-danger {
            font-weight: bold;
        }
    </style>
</head>

@extends('rapport.inventaire.start')

@section('content2')
    <div class="card-header py-3 d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">ACTIFS A ENTRETENIR</span></h6>
        <a href="" class="btn btn-success ml-auto" id="export-csv-button">
    <i class="fas fa-file-csv"></i> CSV
</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @if ($entretienactifs->isEmpty())
                <p>Aucun actif à entretenir trouvé.</p>
            @else
                <p>Nombre total d'actifs à entretenir : <span class="text-danger">{{ $entretienactifs->count() }}</span></p>
                <p>Prix total d'entretien des actifs : <span class="text-danger">{{ $entretienactifs->sum('prix') }} FCFA</span></p>

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Libellé</th>
                            <th>Date de l'entretien</th>
                            <th>Type de l'entretien</th>
                            <th>Tâche de l'entretien</th>
                            <th>Prix</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($entretienactifs as $entretienactif)
                            <tr>
                                <td>
                                    <a href="{{ route('entretienactif/details', ['id' => $entretienactif->id]) }}">{{ $entretienactif->actif->libelle }}</a>
                                </td>
                                <td>{{ $entretienactif->date_debut }}</td>
                                <td>{{ $entretienactif->type }}</td>
                                <td>{{ $entretienactif->tache }}</td>
                                <td>{{ $entretienactif->prix }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const exportCsvButton = document.getElementById('export-csv-button');
        exportCsvButton.addEventListener('click', function(e) {
            e.preventDefault();
            
            const table = document.getElementById('dataTable');
            const headers = Array.from(table.querySelectorAll('thead th')).map(header => header.innerText);
            const rows = Array.from(table.querySelectorAll('tbody tr'));
            
            const csvContent = [headers.join(',')].concat(rows.map(row => {
                const columns = Array.from(row.querySelectorAll('td'));
                return columns.map(column => column.innerText).join(',');
            })).join('\n');
            
            const csvData = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csvContent);
            const link = document.createElement('a');
            link.setAttribute('href', csvData);
            link.setAttribute('download', 'table.csv');
            link.click();
        });
    });
</script>
