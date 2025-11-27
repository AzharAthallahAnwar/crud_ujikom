@extends('layouts.master')
@section('content')

<div class="dashboard-ecommerce py-4">
    <div class="container-fluid">
        <h3 class="mb-4">Dashboard Penjualan</h3>

        {{-- ====== CARD STATISTIK ====== --}}
        <div class="row">
            {{-- Total Penjualan --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Penjualan</h6>
                    <h2 class="fw-bold">Rp {{ number_format($totalPendapatan ?? 0) }}</h2>
                    <small class="text-success">↑ 5.8%</small>
                    <canvas id="chartPenjualan" height="60"></canvas>
                </div>
            </div>

            {{-- Total Barang Terjual --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Barang Terjual</h6>
                    <h2 class="fw-bold">{{ $totalBarang ?? 0 }}</h2>
                    <small class="text-success">↑ 3.4%</small>
                    <canvas id="chartBarang" height="60"></canvas>
                </div>
            </div>

            {{-- Total Member --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Member</h6>
                    <h2 class="fw-bold">{{ $totalMember ?? 0 }}</h2>
                    <small class="text-primary">N/A</small>
                    <canvas id="chartMember" height="60"></canvas>
                </div>
            </div>

            {{-- Total Kasir --}}
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card shadow-sm border-0 p-3">
                    <h6 class="text-muted">Total Kasir</h6>
                    <h2 class="fw-bold">{{ $totalKasir ?? 0 }}</h2>
                    <small class="text-danger">↓ 2.0%</small>
                    <canvas id="chartKasir" height="60"></canvas>
                </div>
            </div>
        </div>

        {{--BAGIAN LAIN--}}
        <div class="card mt-4 shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-3">Ringkasan Penjualan Terbaru</h5>
                <table class="table table-sm table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No Bon</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Member</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualanTerbaru ?? [] as $p)
                            <tr>
                                <td>{{ $p->no_bon}}</td>
                                <td>{{ $p->tgl}}</td>
                                <td>{{ $p->user->nama_kasir}}</td>
                                <td>{{ $p->member->nama}}</td>
                                <td>Rp {{ number_format($p->total)}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-4 shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-3">Ringkasan Penjualan Terbaru</h5>
                <table class="table table-sm table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Member</th>
                            <th>Nama</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($memberTerbaru ?? [] as $p)
                            <tr>
                                <td>{{ $p->id_member}}</td>
                                <td>{{ $p->nama}}</td>
                                <td>{{ $p->tgl_daftar}}</td>
                                <td>{{ $p->status}}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>



{{-- ====== SCRIPT CHART.JS ====== --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endsection
