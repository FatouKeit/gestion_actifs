<head>
<base href="{{ \URL::to('/') }}">
  <style>
    .span {
      color: red;
      font-weight: bold;
      padding: 5px 15px;
      margin: 0px 5px;
    }
  </style>
</head>

@extends('rapport.inventaire.start')

@section('content2')
    <div class="card-header py-3 d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">ACTIFS EN MAUVAIS ETAT : <span class="span">{{ $mauvaisEtat }}</span></h6>
        <a href="" class="btn btn-success ml-auto" id="export-csv-button">
    <i class="fas fa-file-csv"></i> CSV
</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @if ($actifs->isEmpty())
                <p>Aucun actif en mauvais état trouvé.</p>
            @else
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            
                            <th>Libelle</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Etat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($actifs as $actif)
                            @if ($actif->etat === 'Mauvais')
                                <tr>
                                    <td>
                                        <a href="{{ route('actif/details', ['id' => $actif->id]) }}">{{ $actif->libelle }}</a>
                                    </td>
                                    <td>{{ $actif->categorie->libelle }}</td>
                                    <td>{{ $actif->prix }}</td>
                                    
                                    <td>
                                        @php
                                            $etatClass = '';
                                            switch($actif->etat) {
                                                case 'Mauvais':
                                                    $etatClass = 'text-danger';
                                                    break;    
                                            }
                                        @endphp
                                        <span class="{{ $etatClass }}">{{ $actif->etat }}</span>
                                    </td>
                                </tr>
                            @endif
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
