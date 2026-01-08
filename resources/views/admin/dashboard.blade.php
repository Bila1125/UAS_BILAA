@extends('layouts.app')

@section('content')

<style>
    /* TITLE */
    .dashboard-title {
        font-weight: 700;
        color: #c96b6b;
    }

    /* STAT CARD */
    .stat-card {
        border-radius: 22px;
        background: #fffafa;
        border: 1px solid #f1dcdc !important;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 35px rgba(0,0,0,0.08);
    }

    .stat-card h6 {
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .stat-card h2 {
        font-weight: 700;
        margin: 12px 0;
        color: #4a4a4a;
    }

    /* BUTTON STAT */
    .stat-card .btn {
        border-radius: 50px;
        padding: 6px 18px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    /* LAPORAN CARD */
    .report-card {
        border-radius: 24px;
        background: linear-gradient(135deg, #fff1ec, #ffe6e6);
        border: none;
    }

    .report-card h5 {
        color: #c96b6b;
        font-weight: 700;
    }

    .report-card .btn-dark {
        background-color: #c96b6b;
        border: none;
        border-radius: 50px;
        padding: 10px 26px;
        font-weight: 600;
        transition: 0.3s;
    }

    .report-card .btn-dark:hover {
        background-color: #b85b5b;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
</style>

<h3 class="mb-4 dashboard-title">Dashboard Admin PSB</h3>

<div class="row mb-4">

    <!-- PENDING -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-center">
            <div class="card-body">
                <h6 class="text-warning">Pending</h6>
                <h2>{{ $pendingCount }}</h2>
                <a href="/admin/pendaftar/pending" class="btn btn-warning btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

    <!-- LULUS -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-center">
            <div class="card-body">
                <h6 class="text-success">Lulus</h6>
                <h2>{{ $lulusCount }}</h2>
                <a href="/admin/pendaftar/lulus" class="btn btn-success btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

    <!-- CADANGAN -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-center">
            <div class="card-body">
                <h6 class="text-primary">Cadangan</h6>
                <h2>{{ $cadanganCount }}</h2>
                <a href="/admin/pendaftar/cadangan" class="btn btn-primary btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

    <!-- DITOLAK -->
    <div class="col-md-3 mb-3">
        <div class="card stat-card text-center">
            <div class="card-body">
                <h6 class="text-danger">Ditolak</h6>
                <h2>{{ $ditolakCount }}</h2>
                <a href="/admin/pendaftar/ditolak" class="btn btn-danger btn-sm">
                    Lihat
                </a>
            </div>
        </div>
    </div>

</div>

<!-- 🔥 TOMBOL LAPORAN -->
<div class="card shadow report-card">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h5>Laporan & Rekap Data</h5>
            <small class="text-muted">
                Rekap seluruh hasil seleksi siswa
            </small>
        </div>

        <a href="/admin/laporan" class="btn btn-dark mt-2 mt-md-0">
            📊 Lihat Laporan
        </a>
    </div>
</div>

@endsection