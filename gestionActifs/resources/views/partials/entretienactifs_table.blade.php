@extends('master')

@section('content')
<head>
  <style>
    .custom-btn {
      margin-right: 5px; /* Ajoute une marge de 5 pixels à droite de chaque bouton */
    }
  </style>
</head>
<div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Liste des entretiens</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Tableau de bord</a></li>
              <li class="breadcrumb-item"><a href="{{ route('entretienactif/afficher') }}">Liste des entretiens</a></li>
            </ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- Datatables -->
            <!-- DataTable with Hover -->
            <div class="col-lg-12">
              <div class="card mb-4">
              <div class="card-header py-3 d-flex align-items-center">
              <h6 class="m-0 font-weight-bold text-primary">ENTRETIENS</h6>
              <a href="{{ route('entretienactif/creer') }}" class="btn btn-primary ml-auto">+</a>
            </div>

                <div class="table-responsive p-3">
                  <!--Barre de recherche --->
                <div class="input-group mb-3">
                <div class="input-group-append">
                
                <form action="{{ route('entretienactif/rechercher') }}" method="GET" class="mb-3">
                  <div class="input-group">
                      <input type="text" name="q" class="form-control" placeholder="Rechercher un entretien" />
                    <div class="input-group-append">
                      <button type="submit" class="btn btn-primary">Rechercher</button>
                    </div>
                  </div>
                </form>

                </div>
                <!--Barre de recherche --->
                </div>
                @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center; max-width: 200px;">
                {{ session('status') }}
        </div>
        @endif    

        <!-- CONDITION SI IL N'Y A AUCUN RESULTAT POUR LA RECHERCHE -->
        @if ($entretienactifs->isEmpty())
            <tr>
                <td colspan="6" style="text-align: center;">Aucun résultat trouvé pour la recherche "{{ request('q') }}".</td>
            </tr>
              @else
        <!-- CONDITION SI IL N'Y A AUCUN RESULTAT POUR LA RECHERCHE -->

                  <table class="table table-bordered table-hover" id="dataTableHover" id="table-entretienactifs">
                  @csrf  
                    <thead class="thead-light">
                      <tr>
                      <th>Actif</th>
                        <th>Type entretien</th>
                        <th>Tache entretien</th>
                        <th>Prix entretien</th>
                        <th>Date_debut</th>
                        <th>Date_fin</th>
                        <th colspan="3">Actions</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                      <th>Actif</th>
                        <th>Type entretien</th>
                        <th>Tache entretien</th>
                        <th>Prix entretien</th>
                        <th>Date_debut</th>
                        <th>Date_fin</th>
                        <th colspan="3">Actions</th>
                      </tr>
                    </tfoot>
                    <tbody>
                    
                    
                    @foreach($entretienactifs as $entretienactif)
    <tr>
    <td><a href="{{ route('entretienactif/details', [$entretienactif->id]) }}">{{ $entretienactif->actif->libelle }}</a></td>
        <td>{{ $entretienactif->type }}</td>
        <td>{{ $entretienactif->tache }}</td>
        <td>{{ $entretienactif->prix }}</td>
        <td>{{ $entretienactif->date_debut }}</td>
        <td>{{ $entretienactif->date_fin }}</td>
        <td>
            <div class="btn-group dropup">
                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Actions
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('entretienactif/details', [$entretienactif->id]) }}">Détails</a>
                    <a class="dropdown-item" href="{{ route('entretienactif/modifier', [$entretienactif->id]) }}">Modifier</a>
                    <a class="dropdown-item delete-category-btn" data-toggle="modal" data-target="#deleteModal{{ $entretienactif->id }}" href="#">Supprimer</a>
                </div>
            </div>
        </td>
    </tr>

    <!-- Boîte de dialogue modale de confirmation de suppression -->
    <div class="modal fade" id="deleteModal{{ $entretienactif->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModal{{ $entretienactif->id }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModal{{ $entretienactif->id }}Label">ATTENTION</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Voulez-vous vraiment supprimer l'entretien sur l'actif {{ $entretienactif->actif->libelle }} ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <form action="{{ route('entretienactif.destroy_rechercher', ['id' => $entretienactif->id]) }}" method="POST">
                        @csrf
                        @method('POST')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endif

                    </tbody>
                  </table>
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


@section('scripts')
    <script>
        $(document).ready(function() {
            // Gérer la soumission du formulaire de recherche
            $('form').on('submit', function(event) {
                event.preventDefault(); // Empêcher le rechargement de la page

                var formData = $(this).serialize(); // Obtenir les données du formulaire de recherche

                // Envoyer une requête AJAX pour effectuer la recherche
                $.ajax({
                    url: $(this).attr('action'),
                    type: 'GET',
                    data: formData,
                    success: function(response) {
                        // Mettre à jour la table avec les résultats de la recherche
                        $('#table-entretienactifs').html(response);
                    },
                    error: function() {
                        console.log('Une erreur s\'est produite lors de la recherche.');
                    }
                });
            });

            // Charger la liste des entretiens au chargement de la page
            $.ajax({
                url: "{{ route('entretienactif/afficher') }}",
                type: 'GET',
                success: function(response) {
                    // Mettre à jour la table avec les entretiens initiales
                    $('#table-entretienactifs').html(response);
                },
                error: function() {
                    console.log('Une erreur s\'est produite lors du chargement des entretiens.');
                }
            });
        });
    </script>
@endsection