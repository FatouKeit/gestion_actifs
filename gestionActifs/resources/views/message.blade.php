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
    
    .message-block {
      border: 1px solid #ddd;
      padding: 20px;
      margin-bottom: 20px;
      position: relative;
    }
    
    .message-title {
      font-weight: bold;
      margin-bottom: 10px;
    }
    
    .message-content {
      margin-bottom: 10px;
    }
    
    .message-info {
      font-size: 14px;
      color: #888;
    }
    
    .mark-read-icon {
      position: absolute;
      top: 5px;
      right: 5px;
      color: #888;
      cursor: pointer;
    }
  </style>
</head>
<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Messages des employés</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="./">Tableau de bord</a></li>
      <li class="breadcrumb-item">Messages</li>
    </ol>
  </div>

  <!-- Row -->
  <div class="row">
    <div class="col-lg-12">
      <div class="card mb-4">
        <div class="card-header py-3 d-flex align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">TOUS LES MESSAGES</h6>
          
        </div>
        <div class="card-body">
          @foreach ($messages as $message)
          <div class="message-block">
            <div class="message-title">{{ $message->expediteur->nom }} {{ $message->expediteur->prenom }}</div>
            <div class="message-content">{{ $message->contenu }}</div>
            <div class="message-info">Envoyé le {{ $message->created_at }}</div>
            @if (!$message->lu)
            <i class="fas fa-check-circle mark-read-icon" onclick="markAsRead(this, {{ $message->id }})"></i>
              <span class="confirmation-lu" style="display: none;">Vu</span>
            @endif
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  <!-- Row -->
</div>

<script>
  function markAsRead(element, messageId) {
    
    $.ajax({
        url: '/messages/' + messageId + '/confirmation', //ROUTE ICI
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            // Afficher la confirmation "Vu"
            $(element).siblings('.confirmation-lu').show();
        },
        error: function(error) {
           
        }
    });
}
</script>

@endsection
