
@extends('master')

@section('content')

<div class="container-fluid wrapper" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Administrateur </h1>
    <ol class="breadcrumb">
    </ol>
  </div>

  <div class="row">
    <div class="col-lg-8">
      <!-- Form Basic -->
      <div class="card mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">CHANGER SON MOT DE PASSE</h6>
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

        <form method="POST" action="/changer_mdp/traitement">
            @csrf

                    <div class="form-group">
                      <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe actuel" required="required">
                    </div>
                    <div class="form-group">
                      <input type="password" name="password_new" class="form-control" id="password_new" placeholder="Nouveau mot de passe" required="required">
                    </div>

                    <div class="form-group">
                      <input type="password" name="password_new_confirmation" class="form-control" id="password_new_confirmation" placeholder="Confirmez Nouveau mot de passe" required="required">
                    </div>

                    <div class="form-group">
                      <button class="btn btn-primary btn-block">Enregistrer</button>
                    </div>
        </form>

        </div>
      </div>
    </div>
  </div>
</div>

@endsection
