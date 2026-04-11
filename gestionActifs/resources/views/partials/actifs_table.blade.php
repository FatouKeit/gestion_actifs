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
            <h1 class="h3 mb-0 text-gray-800">Liste des actifs</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="./">Tableau de bord</a></li>
              <li class="breadcrumb-item"><a href="{{ route('actif/afficher') }}">Liste des actifs</a></li>
            </ol>
          </div>

          <!-- Row -->
          <div class="row">
            <!-- Datatables -->
            <!-- DataTable with Hover -->
            <div class="col-lg-12">
              <div class="card mb-4">
              <div class="card-header py-3 d-flex align-items-center">
              <h6 class="m-0 font-weight-bold text-primary">ACTIFS</h6>
              <a href="{{ route('actif/creer') }}" class="btn btn-primary ml-auto">+</a>
            </div>

                <div class="table-responsive p-3">
                  <!--Barre de recherche --->
                <div class="input-group mb-3">
                <div class="input-group-append">
                
                <form action="{{ route('actif/rechercher') }}" method="GET" class="mb-3">
                  <div class="input-group">
                      <input type="text" name="q" class="form-control" placeholder="Rechercher un actif" />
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
        @if ($actifs->isEmpty())
            <tr>
                <td colspan="6" style="text-align: center;">Aucun résultat trouvé pour la recherche "{{ request('q') }}".</td>
            </tr>
              @else
        <!-- CONDITION SI IL N'Y A AUCUN RESULTAT POUR LA RECHERCHE -->

                  <table class="table table-bordered table-hover" id="dataTableHover" id="table-actifs">
                  @csrf  
                    <thead class="thead-light">
                      <tr>
                      <th>Libellé</th>
                        <th>Catégorie</th>
                        <th>Fabricant</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Etat</th>
                        <th colspan="3">Actions</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                      <th>Libellé</th>
                        <th>Catégorie</th>
                        <th>Fabricant</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Etat</th>
                        <th colspan="3">Actions</th>
                      </tr>
                    </tfoot>
                    <tbody>
                    
                    
                    @foreach($actifs as $actif)
    <tr>
    <td><a href="{{ route('actif/details', [$actif->id]) }}">{{ $actif->libelle }}</a></td>
        <td>{{ $actif->categorie->libelle }}</td>
        <td>{{ $actif->fabricant }}</td>
        <td>{{ $actif->prix }}</td>
        <td>{{ $actif->qte }}</td>
        <td>            @php
                $etatClass = '';
                switch($actif->etat) {
                    case 'Bon':
                        $etatClass = 'text-success';
                        break;
                    
                    case 'Mauvais':
                        $etatClass = 'text-danger';
                        break;
                    case 'Perdu':
                        $etatClass = 'text-secondary';
                        break;
                }
            @endphp
            <span class="{{ $etatClass }}">{{ $actif->etat }}</span>
          </td>
        <td>
            <div class="btn-group dropup">
                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Actions
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('actif/details', [$actif->id]) }}">Détails</a>
                    <a class="dropdown-item" href="{{ route('actif/modifier', [$actif->id]) }}">Modifier</a>
                    <a class="dropdown-item delete-category-btn" data-toggle="modal" data-target="#deleteModal{{ $actif->id }}" href="#">Supprimer</a>

                    <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="{{ route('actif.effectuer', [$actif->id]) }}">Affecter à</a>
                      <a class="dropdown-item" href="{{ route('actif.entretien', [$actif->id]) }}">Effectuer entretion</a>
                
                </div>
            </div>
        </td>
    </tr>

    <!-- Boîte de dialogue modale de confirmation de suppression -->
    <div class="modal fade" id="deleteModal{{ $actif->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModal{{ $actif->id }}Label" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModal{{ $actif->id }}Label">ATTENTION</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Voulez-vous vraiment supprimer l'actif {{ $actif->libelle }} ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                    <form action="{{ route('actif.destroy_rechercher', ['id' => $actif->id]) }}" method="POST">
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
                        $('#table-actifs').html(response);
                    },
                    error: function() {
                        console.log('Une erreur s\'est produite lors de la recherche.');
                    }
                });
            });

            // Charger la liste des actifs au chargement de la page
            $.ajax({
                url: "{{ route('actif/afficher') }}",
                type: 'GET',
                success: function(response) {
                    // Mettre à jour la table avec les actifs initiales
                    $('#table-actifs').html(response);
                },
                error: function() {
                    console.log('Une erreur s\'est produite lors du chargement des actifs.');
                }
            });
        });
    </script>
@endsection