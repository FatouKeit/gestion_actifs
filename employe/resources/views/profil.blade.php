@extends('master')

@section('content')
<head>
  <style>
    .custom-btn {
      margin-right: 5px; /* Ajoute une marge de 5 pixels à droite de chaque bouton */
    }

    .pagination {
      margin-top: 20px;
      justify-content: right;
    }

    .card {
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .card-title {
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .card-text {
      margin-bottom: 5px;
    }

    .profile-picture-wrapper {
      width: 200px;
      height: 200px;
      border: 1px solid #000;
      border-radius: 5px;
      overflow: hidden;
      margin-top: 20px;
      margin-bottom: 20px;
    }

    .profile-picture {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .add-photo-button {
      display: block;
      margin-top: 10px;
      text-align: center;
    }

    .profile-info {
      font-size: 16px;
    }

    .profile-info-item {
      margin-bottom: 10px;
    }

    .profile-info-label {
      font-weight: bold;
    }
  </style>
</head>
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Profil</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/accueil">Tableau de bord</a></li>
            <li class="breadcrumb-item">Profil</li>
        </ol>
    </div>

    <!-- Row -->
    <div class="row">
        <!-- Datatables -->
        <!-- DataTable with Hover -->
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">PROFIL</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Boucle pour afficher les profils des employés -->
                        <div class="col-md-12 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        
                                        <div class="col-md-6">
                                            <div class="profile-info">
                                                <div class="form-group">
                                                    <label for="nom">Nom:</label>
                                                    <input type="text" class="form-control" id="nom" value="{{ session('employe_name') }}" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label for="prenom">Prénom:</label>
                                                    <input type="text" class="form-control" id="prenom" value="{{ session('employe_prenom') }}" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label for="email">Email:</label>
                                                    <input type="email" class="form-control" id="email" value="{{ session('employe_email') }}" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label for="telephone">Numéro de téléphone:</label>
                                                    <input type="text" class="form-control" id="telephone" value="{{ session('employe_tel') }}" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <label for="service">Service:</label>
                                                    <input type="text" class="form-control" id="service" value="{{ session('employe_service_libelle') }}" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Row -->
</div>

@endsection