

@extends('users/start')
<head>
    <base href="{{ \URL::to('/') }}">
    <style>
        #scroller{
            overflow-y: scroll;
        }
        .section-container {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

    </style>
</head>

@section('content4')
    <div class="container section-container" id="scroller">
        <h2 class="my-4">Liste des utilisateurs</h2>

        <div>

    @can('create', User::class)
  <a href="{{ route('users.create') }}">
  <button type="button" class="btn btn-primary mb-1">Nouvel utilisateur</button>
  </a>
  @endcan

</div>
        @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center">
                {{ session('status') }}
        </div>
        @endif

        <table class="table">
        @csrf
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Créé le</th>
                    @can('viewAny', User::class)
                    <th>Actions</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                       <td>{{ $user->role }}</td>
                        <td>{{ $user->created_at }}</td>

                        <td>
                        <div class="btn-group" role="group" aria-label="Basic mixed styles example">

                        @can('update', $user)
                            <a href="{{ route('users.edit', ['id' => $user->id]) }}"><button type="button" class="btn btn-primary">Modifier</button></a>
                             <!-- <button type="button" class="btn btn-warning">Middle</button> -->
                        @endcan


                        @can('delete', $user)
                            <form action="{{ route('users.destroy', ['id' => $user->id]) }}" method="POST">
                                                          @csrf
                                                          @method('POST')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">Supprimer</button>
                            </form>
                        @endcan


                        </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
