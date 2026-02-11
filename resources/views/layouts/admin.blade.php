<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion de Patrimoine Informatique</title>
<link rel="shortcut icon" href="/snam.png" type="image/x-icon">

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.5.0/semantic.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<script src="https://cdn.jsdelivr.net/npm/semantic-ui@2.5.0/dist/semantic.min.js"></script>
</head>
<style>

    .dropdown-menu {
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.2s ease-out, transform 0.2s ease-out, visibility 0.2s;
        position: absolute; 
        transform: translateY(5px); 
    }
    .dropdown-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0); 
    }

    nav .dropdown-menu {
        margin-top: 0.5rem; 
    }
    .nav-item :hover {
        color : #f77f00;
        transition : 0.3s ease-in-out;
        
    }
</style>
<body class="bg-light">
    <header class="bg-light sticky-top">
        <div class="d-flex" style="height:4px;">
            <div class="flex-fill" style="background:#f77f00;"></div>
            <div class="flex-fill bg-white"></div>
            <div class="flex-fill" style="background:#008000;"></div>
        </div>

        <div class="container">
            <div class="d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center gap-3 flex-grow-1 flex-md-grow-0">
                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center overflow-hidden border border-success" style="width:40px; height:40px;">
                        <img src="/snam.png" alt="">
                    </div>
                    <div class="d-none d-sm-block">
                        <h1 class="h6 fw-bold mb-0 uppercase">{{ Auth::user()->role}} • SNAM</h1>
                        <p class="small mb-0 opacity-75">Secrétariat National chargé à l'Animation et à la Mobilisation</p>
                    </div>
                </div>

                <div class="d-none d-md-flex flex-grow-1 mx-4" style="max-width:400px;">
                    <div class="input-group w-100">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Rechercher...">
                    </div>
                </div>

                <div class="d-flex align-items-center gap-4">
                      <button class="btn btn-outline-dark position-relative">
                        <a class="nav-link" href="{{ route('messages.index') }}">
                            <i class="bi bi-envelope"></i>
                            @php
                                use App\Models\Message;
                                $messages = Message::where('status', 'unread')->count();
                            @endphp
                                @if($messages > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                                        {{ $messages }}
                                    </span>
                                @endif
                            </a>
                    </button>
                    <div class="dropdown">
                        <button class="btn d-flex align-items-center gap-2 dropdown-toggle outline-none" data-bs-toggle="dropdown">
                            <span class="d-none d-md-inline">{{ Auth::user()->nom }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="/logout" method="POST" class="ms-3">
                                    @csrf
                                    <button type="submit" class="btn text-danger"><i class="fas fa-sign-out-alt"></i> Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
<nav class="bg-success text-white border-bottom sticky-top shadow-sm" style="top:68px; z-index:40;">
  <div class="container">
    <ul class="navbar-nav d-flex flex-row justify-content-center gap-5 py-2">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2" href="/admin">
          <i class="bi bi-grid-1x2"></i>
          <span>Tableau de bord</span>
        </a>
      </li>
      <li class="nav-item active">
        <a class="nav-link d-flex align-items-center gap-2 active-link" href="/evenements">
          <i class="bi bi-calendar2-check"></i>
          <span>evenements</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2" href="/actualites">
            <i class="bi bi-newspaper"></i>
          <span>Actualités</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2" href="/flash-infos">
        <i class="bi bi-lightning-charge"></i>
          <span>Flash Infos</span>
        </a>
      </li> 
                
                <li class="nav-item">
                    <a class="nav-link d-flex align-items-center gap-2" href="/medias">
                        <i class="bi bi-images fs-5"></i>
                        <span>Médiathèque</span>
                    </a>
                </li>
                
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2" href="/agendas">
        <i class="bi bi-calendar3"></i>
          <span>Agendas</span>
        </a>
      </li>     
    </ul>
  </div>
</nav>
    @include('layouts.message')
        <div class="main-content px-5" id="main-content">
            @yield('content')
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
          <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
          <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</body>
</html>