
@extends('layouts.master')

@section('content')
                    <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">E-commerce Dashboard Template </h2>
                                <p class="pageheader-text">Nulla euismod urna eros, sit amet scelerisque torton lectus vel mauris facilisis faucibus at enim quis massa lobortis rutrum.</p>
                                <div class="page-breadcrumb">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="#" class="breadcrumb-link">Dashboard</a></li>
                                            <li class="breadcrumb-item active" aria-current="page">E-Commerce Dashboard Template</li>
                                        </ol>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="ecommerce-widget">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <h5 class="card-header"> Tabel Penjualan <a href="{{ route('penjualan.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Penjualan</a></h5>
                                    <div class="card-body p-3">
                                        <div class="container-fluid">
                                        <div class="table-responsive mt-3">
                                            <table class="table" id="dataTable">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">#</th>
                                                        <th class="border-0">No Bon</th>
                                                        <th class="border-0">Nama Kasir</th>
                                                        <th class="border-0">Nama member</th>
                                                        <th class="border-0">Tanggal Penjualan</th>
                                                        <th class="border-0 ">Diskon</th>
                                                        <th class="border-0 ">Total</th>
                                                        <th class="border-0 ">Bayar</th>
                                                        <th class="border-0 ">Kembalian</th>
                                                        <th class="border-0 text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($penjualan as $u )
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $u->no_bon }}</td>
                                                        <td>{{ $u->user->nama_kasir }}</td>
                                                        <td>{{ $u->member->nama }}</td>
                                                        <td>{{ $u->tgl }}</td>
                                                        <td>{{ number_format($u->diskon,0)}}%</td>
                                                        <td>{{ number_format($u->total) }}</td>
                                                        <td>{{ number_format($u->bayar) }}</td>
                                                        <td>{{ number_format($u->kembalian) }}</td>
                                                        <td class="text-center" style="white-space: nowrap;">
                                                            <a href="{{ route('penjualan.cetak', $u->no_bon) }}" class="btn btn-sm btn-info" target="_blank"><i class="fas fa-print"></i> cetak</a>
                                                            <form action="{{ route('penjualan.destroy', $u->no_bon) }}" method="post" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $u->no_bon }}"><i class="fas fa-trash fa" ></i> Hapus</button>
                                                            </form>

                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
@endsection
