@extends('rapport/inventaire/start')

@section('content2')

@if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif

<div class="card-header py-3 d-flex align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">Veuillez choisir un rapport pour commencer!</h6>
        </div>
        <div class="card-body">

        </div>
@endsection