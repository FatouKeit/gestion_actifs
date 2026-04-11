@extends('master')

@section('content')
<head>
  <style>
    .custom-btn {
      margin-right: 5px;
    }

    .pagination {
      margin-top: 20px;
      justify-content: right;
    }
    
    .alert-btn {
      background-color: red;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      font-size: 16px;
    }
    
    .message-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      padding: 20px;
    }
    
    .message-form {
      flex-basis: 100%;
      margin-bottom: 20px;
    }
    
    .message-history {
      border: 2px solid black;
      flex-basis: 100%;
      padding: 10px;
      overflow: auto;
    }

    #scroller {
      overflow-y: scroll;
    }

    .mark-read-icon {
      color: green;
      margin-left: 5px;
    }

    @media (min-width: 768px) {
      .message-form {
        flex-basis: 45%;
        margin-bottom: 0;
      }

      .message-history {
        flex-basis: 50%;
      }
    }
  </style>
</head>
<div class="container-fluid" id="container-wrapper">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Message</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/accueil">Tableau de bord</a></li>
            <li class="breadcrumb-item">Message</li>
        </ol>
    </div>

    <!-- Row -->
    <div class="row">
        <!-- Datatables -->
        <!-- DataTable with Hover -->
        <div class="col-lg-12">
            <div class="card mb-4">
                <div class="card-header py-3 d-flex align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">MESSAGES</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <div class="message-container">
                                <div class="message-form">
                                    <form action="{{ route('store_message') }}" method="POST">
                                        @csrf
                                        <div class="form-group">
                                            <label for="destinataire">Envoyé à l'administrateur :</label>
                                            <select name="destinataire_id" id="destinataire" class="form-control">
                                                @foreach ($destinataires as $destinataire)
                                                    <option value="{{ $destinataire->id }}">{{ $destinataire->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="contenu">Contenu :</label>
                                            <textarea name="contenu" id="contenu" class="form-control" rows="5"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-envelope"></i> Envoyer</button>
                                    </form>
                                </div>

                                <div class="message-history" id="scroller">
                                    <label for=""><b>HISTORIQUE DES MESSAGES ENVOYÉS</b></label><br>
                                    <!-- Historique des messages envoyés -->
                                    @foreach ($messages->reverse() as $message)
                                         <hr>
                                         <p>{{ $message->contenu }} <br>
                                          <small>{{ $message->created_at }} à {{ $message->destinataire ? $message->destinataire->name : '' }}</small>
                                          @if ($message->lu)
                                              <i class="fas fa-check-circle text-success"></i>
                                              <span class="text-success">Lu</span>
                                          @else
                                              <i class="far fa-check-circle"></i>
                                          @endif
                                          </p>
                                    @endforeach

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
