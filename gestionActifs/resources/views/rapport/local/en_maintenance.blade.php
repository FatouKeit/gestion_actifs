<head>
<base href="{{ \URL::to('/') }}">
  <style>
    .span {
      color: red;
      font-weight: bold;
      padding: 5px 15px;
      margin: 0px 5px;
    }

    .text-secondary{
        font-weight: bold; 
    }
  </style>
</head>

@extends('rapport.local.start')

@section('content3')
    <div class="card-header py-3 d-flex align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">LOCAUX EN MAINTENANCE : <span class="span">{{ $maintenance }}</span></h6>
        <a href="" class="btn btn-success ml-auto" id="export-csv-button">
    <i class="fas fa-file-csv"></i> CSV
</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            @if ($locals->isEmpty())
                <p>Aucun local en maintenance trouvé.</p>
            @else
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                        <th>Libelle</th>
                        <th>Type</th>
                        <th>Etat</th>
                        
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locals as $local)
                            @if ($local->etat === 'En maintenance')
                                <tr>
                                    <td>
                                        <a href="{{ route('local/details', ['id' => $local->id]) }}">{{ $local->libelle }}</a>
                                    </td>
                                    <td>{{ $local->type }}</td>
                                    
                                    <td>
                                        @php
                                            $etatClass = '';
                                            switch($local->etat) {
                                                case 'En maintenance':
                                                 $etatClass = 'text-warning';
                                                    break;    
                                            }
                                        @endphp
                                        <span class="{{ $etatClass }}">{{ $local->etat }}</span>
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
