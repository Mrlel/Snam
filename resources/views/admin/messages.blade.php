@extends('layouts.admin')

@section('content')
<style>
    /* Palette de couleurs Ivoirienne */
    :root {
        --ci-orange: #FF8200;
        --ci-green: #009A44;
        --ci-white: #FFFFFF;
        --ci-gray: #F8F9FA;
    }

    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        background: var(--ci-white);
    }

    /* Header avec dégradé subtil aux couleurs nationales */
    .header-section {
        background: linear-gradient(to right, #fff5eb 0%, #ffffff 50%, #f0fff4 100%);
        border-bottom: 3px solid var(--ci-orange);
        border-radius: 15px 15px 0 0;
        padding: 1.5rem;
    }

    .table thead {
        background-color: var(--ci-green);
        color: white;
    }

    .table thead th {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        border: none;
        padding: 15px;
    }

    /* Style des badges selon le sujet */
    .badge-sujet {
        background-color: #fff3e0;
        color: var(--ci-orange);
        border: 1px solid #ffe0b2;
        font-weight: 600;
    }

    /* Boutons personnalisés */
    .btn-read {
        color: var(--ci-green);
        border-color: var(--ci-green);
    }
    .btn-read:hover {
        background-color: var(--ci-green);
        color: white;
    }

    .btn-mark-all {
        background-color: var(--ci-orange);
        color: white;
        border: none;
        transition: all 0.3s;
    }
    .btn-mark-all:hover {
        background-color: #e67600;
        transform: translateY(-2px);
        color: white;
    }

    /* Modal Styling */
    .modal-header-ci {
        border-top: 5px solid var(--ci-orange);
        background: var(--ci-gray);
    }

    .reply-link {
        background-color: var(--ci-green);
        border: none;
    }
</style>

<div class="container-fluid py-4">
    <div class="card card-custom">
        <div class="header-section d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="fas fa-envelope-open-text me-2" style="color: var(--ci-orange);"></i>
                Messages Reçus <span class="badge rounded-pill bg-dark ms-2">{{ $messages->total() }}</span>
            </h5>
            <form action="{{ route('make_all_read') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-mark-all px-3 shadow-sm">
                    <i class="fas fa-check-double me-1"></i> Tout marquer comme lu
                </button>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Date & Heure</th>
                            <th>Expéditeur</th>
                            <th>Sujet</th>
                            <th>Aperçu</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $msg)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $msg->created_at->format('d M Y') }}</div>
                                <div class="small text-muted">{{ $msg->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-soft-orange rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 35px; height: 35px; background: #fff3e0; color: var(--ci-orange);">
                                        {{ strtoupper(substr($msg->nom_complet, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $msg->nom_complet }}</div>
                                        <div class="small text-muted">{{ $msg->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-sujet px-3 py-2 rounded-pill">{{ $msg->sujet }}</span>
                            </td>
                            <td class="text-muted small" style="max-width: 250px;">
                                <span class="text-truncate d-block">
                                    <i class="fas fa-quote-left me-1 opacity-50"></i>{{ Str::limit($msg->message_s, 60) }}
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm">
                                    <button class="btn btn-sm btn-read" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#msgModal{{ $msg->id }}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <form action="{{ route('messages.destroy', $msg->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Voulez-vous vraiment supprimer ce message ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="msgModal{{ $msg->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header modal-header-ci">
                                        <h5 class="modal-title fw-bold"><i class="fas fa-paper-plane me-2 text-success"></i>Message de {{ $msg->nom_complet }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <label class="text-muted small text-uppercase fw-bold">Email</label>
                                                <p class="mb-0 text-dark">{{ $msg->email }}</p>
                                            </div>
                                            <div class="col-6 text-end">
                                                <label class="text-muted small text-uppercase fw-bold">Sujet</label>
                                                <p class="mb-0"><span class="badge bg-soft-orange text-orange" style="background: #fff3e0; color: #ff8200;">{{ $msg->sujet }}</span></p>
                                            </div>
                                        </div>
                                        <div class="bg-light p-3 rounded" style="border-left: 4px solid var(--ci-green);">
                                            <label class="text-muted small text-uppercase fw-bold mb-2 d-block">Message</label>
                                            <p class="text-dark mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $msg->message_s }}</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light border-0">
                                        <button type="button" class="btn btn-light btn-sm fw-bold" data-bs-dismiss="modal">Fermer</button>
                                        <a href="mailto:{{ $msg->email }}" class="btn btn-sm fw-bold text-white reply-link px-4">
                                            <i class="fas fa-reply me-1"></i> Répondre au citoyen
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" width="80" class="opacity-25 mb-3">
                                <p class="text-muted fw-bold">Votre boîte de réception est vide.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($messages->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-center">
                {{ $messages->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection