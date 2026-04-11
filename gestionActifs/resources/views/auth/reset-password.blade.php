<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="img/logo/logo.png" rel="icon">
  <title>RuangAdmin - Login</title>
  <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="css/ruang-admin.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-login">
  <!-- Login Content -->
  <div class="container-login">
    <div class="row justify-content-center">
      <div class="col-xl-6 col-lg-12 col-md-9">
        <div class="card shadow-sm my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-12">
                <div class="login-form">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Nouveau mot de passe</h1>
                  </div>

                  @if (session('status'))
        <div class="alert alert-success" role="alert" style="text-align:center;">
                {{ session('status') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger" role="alert" style="text-align:center;">
                {{ session('error') }}
        </div>
        @endif

        @if (session('newPassword'))
                    <div class="alert alert-success" role="alert" style="text-align:center;">
                      Veuillez noter le mot de passe, il disparaîtra après 1 mauvaise tentative. <br>
                      Votre nouveau mot de passe est: {{ session('newPassword') }}
                    </div>
                  @endif

                  <form class="user" action="/reset_password/traitement" method="post">
                  @csrf  

                  <div class="form-group">
                      Veuillez rentrer les informations pour changer de mot de passe.
                    </div>

                  <div class="form-group">
                      <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp"
                        placeholder="Entrez votre adresse email">
                    </div>
                    <div class="form-group">
                      <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe">
                    </div>

                    <div class="form-group">
                      <input type="password" name="confirm_password" class="form-control" id="confirm_password" placeholder="Confirmez le mot de passe">
                    </div>

                    <div class="form-group">
                      <button class="btn btn-primary btn-block">Changer de mot de passe</button>
                    </div>
                  </form>
                  <hr>
                 
                  <div class="text-center">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Login Content -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="js/ruang-admin.min.js"></script>
</body>

</html>