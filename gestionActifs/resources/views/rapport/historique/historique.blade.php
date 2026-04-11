@extends('master')

@section('content')
<head>
  <style>

  </style>
</head>
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Historique</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="./">Tableau de bord</a></li>
            <li class="breadcrumb-item">Journaux</li>
        </ol>
    </div>

    <!-- Row -->
    <div class="row">
        <!-- Datatables -->
        <!-- DataTable with Hover -->
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">JOURNAUX</h6>
                </div>

                <div class="table-responsive p-3">
                    <table class="table table-bordered table-hover" id="dataTableHover">
                        @csrf
                        <thead class="thead-light">
                            <tr>
                                <th>Date/Heure</th>
                                <th>Utilisateur</th>
                                <th>Action</th>
                                <th>Table</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Date/Heure</th>
                                <th>Utilisateur</th>
                                <th>Action</th>
                                <th>Table</th>
                            </tr>
                        </tfoot>
                        <tbody>
                            @foreach ($logs->reverse() as $log)
                                <tr>
                                    <td>{{ $log->created_at }}</td>
                                    <td>{{ $log->user }}</td>
                                    <td>{{ $log->message }}</td>
                                    <td>{{ $log->table }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
