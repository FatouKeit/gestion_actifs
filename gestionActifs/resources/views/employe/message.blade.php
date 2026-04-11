@extends('master')
<head>
<base href="{{ \URL::to('/') }}">
</head>
@section('content')
<div class="container-fluid" id="container-wrapper">
  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Messages</h1>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="./">Tableau de bord</a></li>
      <li class="breadcrumb-item"><a href="{{ route('actif/afficher') }}">Liste des actifs</a></li>
      <li class="breadcrumb-item">Messages</li>
    </ol>
  </div>

  <!-- Row -->
  <div class="row">
    <div class="col-lg-12">
      <div class="card mb-4">
        <div class="card-header py-3 d-flex align-items-center">
          <h6 class="m-0 font-weight-bold text-primary">{{ $employe->nom }} {{ $employe->prenom }}</h6>
        </div>
        <div class="card-body">
          @if ($messages->isEmpty())
          <div class="alert alert-info">Aucun message recu pour cet employé.</div>
          @else
          @foreach ($messages as $message)
          <hr> <br>
          <div class="message-block">
            <div class="message-content">{{ $message->contenu }}</div>
            <div class="message-info">Envoyé le {{ $message->created_at }}</div>
            @if (!$message->lu)
            <i class="fas fa-check-circle mark-read-icon" onclick="markAsRead(this, {{ $message->id }})"></i>
              <span class="confirmation-lu" style="display: none;">Vu</span>
            @endif
          </div>
          @endforeach
          @endif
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
