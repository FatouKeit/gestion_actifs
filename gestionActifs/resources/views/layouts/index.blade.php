@extends('master')

@section('content')
<div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tableau de bord</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Tableau de bord</li>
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
                      <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalEntretiens }}</div>
                      
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-shopping-cart fa-2x text-success"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- New User Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-uppercase mb-1">TOTAL EMPLOYES</div>
                      <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $totalEmployes }}</div>
                     
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-users fa-2x text-info"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
<!-- Pending Requests Card Example -->
<div class="col-xl-3 col-md-6 mb-4">
  <div class="card h-100">
    <div class="card-body">
      <div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-uppercase mb-1">TOTAL MESSAGES</div>
          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{ $totalMessages }}</div>
        </div>
        <div class="col-auto">
        <i class="fas fa-comments fa-2x text-warning"></i>
        </div>
      </div>
    </div>
  </div>
</div>



            <!-- Invoice Example -->
<div class="col-xl-8 col-lg-7 mb-4">
    <div class="card">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">ALERTES</h6>
            <a class="m-0 float-right btn btn-danger btn-sm" href="{{ route('actifs.entretien') }}">Voir Plus<i class="fas fa-chevron-right"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table align-items-center table-flush">
                <thead class="thead-light">
                    <tr>
                        <th>Date entretien</th>
                        <th>Actif</th>
                        <th>Type entretien</th>
                        <th>Tache</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entretiens as $entretien)
                        <tr>
                            <td style="color: red;" @if ($entretien->date_debut > now()) @endif>{{ $entretien->date_debut }}</td>
                            <td><a href="{{ route('entretienactif/details', [$entretien->id]) }}">{{ $entretien->actif->libelle }}</a></a></td>
                            <td>{{ $entretien->type }}</td>
                            <td>{{ $entretien->tache }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer"></div>
    </div>
</div>

            
<!-- Message From Customer -->
<div class="col-xl-4 col-lg-5">
    <div class="card">
        <div class="card-header py-4 bg-primary d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-light">Message Des Employés</h6>
        </div>
        <div>
            @foreach ($user->messagesReceived->reverse() as $message)
            <div class="customer-message align-items-center">
                <a class="font-weight-bold" >
                    <div class="text-truncate message-title">{{ $message->contenu }}</div>
                    <div class="small text-gray-500 message-time font-weight-bold">{{ $message->expediteur->nom }} {{ $message->expediteur->prenom }} · {{ $message->created_at }}</div>
                </a>
            </div>
            @endforeach

            <div class="card-footer text-center">
                <a class="m-0 small text-primary card-link" href="{{ route('message') }}">Voir Plus <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>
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
                  <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
                  <a href="login.html" class="btn btn-primary">Deconnexion</a>
                </div>
              </div>
            </div>
          </div>

        </div>
@endsection