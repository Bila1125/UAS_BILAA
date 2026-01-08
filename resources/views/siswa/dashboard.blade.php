@extends('layouts.app')

@section('content')

<style>
    /* TITLE */
    .student-title {
        font-weight: 700;
        color: #c96b6b;
    }

    /* CARD GENERAL */
    .card {
        border-radius: 22px;
    }

    .card-body h5 {
        font-weight: 700;
        color: #c96b6b;
        margin-bottom: 14px;
    }

    /* STATUS CARD */
    .status-card {
        background-color: #fffafa;
        border-width: 1px !important;
        transition: all 0.3s ease;
    }

    .status-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 32px rgba(0,0,0,0.08);
    }

    /* BADGE */
    .badge {
        padding: 8px 14px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    /* ACTION CARD */
    .action-card {
        background: linear-gradient(135deg, #fff1ec, #ffe6e6);
        border: none;
    }

    .action-card .btn {
        border-radius: 50px;
        padding: 10px 24px;
        font-weight: 600;
    }

    .action-card .btn-success {
        background-color: #c96b6b;
        border: none;
    }

    .action-card .btn-success:hover {
        background-color: #b85b5b;
    }

    .action-card .btn-primary {
        background-color: #d78c8c;
        border: none;
    }

    .action-card .btn-primary:hover {
        background-color: #c96b6b;
    }

    .action-card .btn-info {
        background-color: #f1bcbc;
        border: none;
        color: #4a4a4a;
    }

    .action-card .btn-info:hover {
        background-color: #e4a6a6;
        color: #333;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="student-title">Dashboard Calon Siswa</h3>
</div>

<div class="row">

    <!-- KARTU STATUS -->
    <div class="col-md-4">
        <div class="card shadow mb-3 status-card
            @if(empty($pendaftaran))
                border-secondary
            @elseif($pendaftaran->status == 'pending')
                border-warning
            @elseif($pendaftaran->status == 'lulus')
                border-success
            @elseif($pendaftaran->status == 'cadangan')
                border-info
            @elseif($pendaftaran->status == 'ditolak')
                border-danger
            @endif
        ">
            <div class="card-body">
                <h5>Status Pendaftaran</h5>

                @if(empty($pendaftaran))
                    <span class="badge bg-secondary">
                        Belum Mendaftar
                    </span>

                @elseif($pendaftaran->status == 'pending')
                    <span class="badge bg-warning text-dark">
                        Menunggu Verifikasi Admin
                    </span>

                @elseif($pendaftaran->status == 'lulus')
                    <span class="badge bg-success">
                        🎉 Selamat! Anda LULUS
                    </span>
                    <p class="mt-3 text-success">
                        Silakan menunggu informasi daftar ulang dari sekolah.
                    </p>

                @elseif($pendaftaran->status == 'cadangan')
                    <span class="badge bg-info text-dark">
                        ℹ️ Anda CADANGAN
                    </span>
                    <p class="mt-3 text-muted">
                        Harap menunggu pengumuman lanjutan dari pihak sekolah.
                    </p>

                @elseif($pendaftaran->status == 'ditolak')
                    <span class="badge bg-danger">
                        ❌ Maaf, Anda DITOLAK
                    </span>
                    <p class="mt-3 text-danger">
                        Terima kasih telah mendaftar di PSB SMK Jaya.
                    </p>
                @endif
            </div>
        </div>
    </div>

    <!-- KARTU AKSI -->
    <div class="col-md-8">
        <div class="card shadow mb-3 action-card">
            <div class="card-body">
                <h5>Aksi</h5>

                @if(empty($pendaftaran))
                    <!-- BELUM DAFTAR -->
                    <a href="/form-pendaftaran" class="btn btn-success mt-2">
                        Isi Formulir Pendaftaran
                    </a>
                @else
                    <!-- SUDAH DAFTAR -->
                    <a href="/form-pendaftaran/edit" class="btn btn-primary mt-2 me-2">
                        Lihat / Edit Formulir
                    </a>

                    <a href="/upload-berkas" class="btn btn-info mt-2">
                        Upload Berkas
                    </a>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection