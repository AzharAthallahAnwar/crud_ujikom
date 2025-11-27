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
                                    <h5 class="card-header">Tabel Member <a href="{{ route('member.index') }}" class="btn btn-primary">kembali ke index</a></h5>
                                    <div class="card-body p-3">
                                        <div class="container-fluid">
                                        <div class="table-responsive mt-3">
                                            <form action="{{ route('member.update', $member->id_member) }}" method="post" enctype="multipart/form-data" autocomplete="off">
                                                @csrf
                                                @method('put')
                                                <div class="mb-3">
                                                    <label for="nama" class="form-label">Nama Member</label>
                                                    <input type="text" class="form-control" name="nama" id="nama" required value="{{ $member->nama }}">
                                                    @error('nama')
                                                        <div class="alert alert-danger mt-3">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="no_tlp" class="form-label">No Telepon</label>
                                                    <input type="number" class="form-control" name="no_tlp" id="no_tlp" required value="{{ $member->no_tlp }}">
                                                    @error('no_tlp')
                                                        <div class="alert alert-danger mt-3">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="mb-3">
                                                    <label for="tgl_daftar" class="form-label">Tanggal daftar</label>
                                                    <input type="date" name="tgl_daftar" class="form-control" class="form-control" id="tgl_daftar" required value="{{ $member->tgl_daftar }}">
                                                    @error('tgl_daftar')
                                                        <div class="alert alert-danger mt-3">{{ $message }}</div>
                                                    @enderror
                                                </div>


                                                <div class="mb-3">
                                                    <label for="lama_aktif" class="form-label">Lama Aktif</label>
                                                    <input type="number" name="lama_aktif" class="form-control" class="form-control" id="lama_aktif" required value="1">
                                                </div>

                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status Sebelumnya</label>
                                                    <input type="text" name="status" class="form-control" class="form-control" id="status" readonly value="{{ $member->status == 'tidak' ? 'Nonaktif' : 'Aktif' }}">
                                                </div>

                                                <button type="submit" class="btn btn-sm btn-primary">Submit</button>


                                            </form>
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
