<head>
<base href="{{ \URL::to('/') }}">
</head>

@extends('users/start')

@section('content4')
<div class="container">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Créer un utilisateur</h4>
                    </div>
                    <div class="card-body">

                    @if ($errors->has('email'))
    <div class="alert alert-danger">
        {{ $errors->first('email') }}
    </div>
@endif

                        <form method="POST" action="{{ route('users_store') }}">
                            <!-- protéger votre application contre les attaques CSRF (Cross-Site Request Forgery) -->
                            @csrf

                            <div class="form-group">
                                <label for="name">Nom</label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="role">Rôle</label>
                                <select class="form-control" name="role" id="role" required="required">
                                    <option>Admin</option>
                                    <option>SuperAdmin</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="password">Mot de passe</label>
                                <input type="password" name="password" id="password" class="form-control" value="{{ old('password') }}" required>
                            </div>


                            <button type="submit" class="btn btn-primary">Créer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection