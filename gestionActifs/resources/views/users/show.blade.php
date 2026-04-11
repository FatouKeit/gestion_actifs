<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('users/start')

@section('content4')
<div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Détails de l'utilisateur</div>

                    <div class="card-body">
                        <p><strong>Nom :</strong> {{ $user->name }}</p>
                        <p><strong>Email :</strong> {{ $user->email }}</p>
                        <p><strong>Rôle :</strong> {{ $user->role }}</p>
                        <p><strong>Date de création :</strong> {{ $user->created_at }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection