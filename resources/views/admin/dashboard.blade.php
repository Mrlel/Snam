@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Tableau de bord')

@section('content')

<div class="row py-5">

  <!-- Card Événements -->
  <div class="col-md-4 mb-4">
    <div class="card border-1 h-100 card-hover">
      <div class="card-body text-center">
        <div class="mb-2">
          <i class="bi bi-calendar-event text-success fs-1"></i>
        </div>
        <h6 class="text-muted">Événements</h6>
        <h2 class="fw-bold text-success">{{ $nb_evenements }}</h2>
        <a href="{{ route('evenements.index') }}" class="btn btn-outline-success btn-sm mt-2">
          Gérer <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Card Actualités -->
  <div class="col-md-4 mb-4">
    <div class="card border-1 h-100 card-hover">
      <div class="card-body text-center">
        <div class="mb-2">
          <i class="bi bi-newspaper text-primary fs-1"></i>
        </div>
        <h6 class="text-muted">Actualités</h6>
        <h2 class="fw-bold text-success">{{ $nb_actualites }}</h2>
        <a href="{{ route('actualites.index') }}" class="btn btn-outline-primary btn-sm mt-2">
          Gérer <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>

  <!-- Card Flash Infos -->
  <div class="col-md-4 mb-4">
    <div class="card border-1 h-100 card-hover">
      <div class="card-body text-center">
        <div class="mb-2">
          <i class="bi bi-lightning-charge text-danger fs-1"></i>
        </div>
        <h6 class="text-muted">Flash Infos</h6>
        <h2 class="fw-bold text-success">{{ $nb_flashinfos }}</h2>
        <a href="{{ route('flash-infos.index') }}" class="btn btn-outline-danger btn-sm mt-2">
          Gérer <i class="bi bi-arrow-right"></i>
        </a>
      </div>
    </div>
  </div>

</div>

@endsection
