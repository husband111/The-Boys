@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                    <i class="fas fa-user-circle fa-3x mb-2"></i>
                    <h2 class="h3 mb-0">{{ $user->name }}</h2>
                    <p class="mb-0">{{ $user->email }}</p>
                </div>

                <div class="card-body p-4">
                    <h4 class="mb-4 fw-bold border-bottom pb-2">Informasi Detail</h4>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Nama Lengkap:</div>
                        <div class="col-sm-8 fw-semibold">{{ $user->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Email:</div>
                        <div class="col-sm-8 fw-semibold">{{ $user->email }}</div>
                    </div>   
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Bergabung Sejak:</div>
                        <div class="col-sm-8 fw-semibold">{{ $user->created_at->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="card-footer bg-light border-0 text-center p-4">
                    <a href="{{ route('profile.edit') }}" class="btn btn-warning btn-lg px-4 rounded-pill shadow-sm">
                        <i class="fas fa-edit me-2"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection