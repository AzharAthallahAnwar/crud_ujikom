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
                                    <h5 class="card-header">Tabel Member <a href="{{ route('member.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Data Member</a></h5>
                                    <div class="card-body p-3">
                                        <div class="container-fluid">
                                        <div class="table-responsive mt-3">
                                            <table class="table" id="dataTable">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">#</th>
                                                        <th class="border-0">Nama Member</th>
                                                        <th class="border-0">No Telepon</th>
                                                        <th class="border-0">Tanggal Daftar</th>
                                                        <th class="border-0">Tanggal Berakhir</th>
                                                        <th class="border-0">Sisa Akhir</th>
                                                        <th class="border-0">Status</th>
                                                        <th class="border-0 text-center">Tambah Masa</th>
                                                        <th class="border-0 text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($member as $u )
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $u->nama }}</td>
                                                        <td>{{ $u->no_tlp ?? 'tidak ada nomer' }}</td>
                                                        <td>{{ $u->tgl_daftar ?? 'tidak ada tanggal daftar' }}</td>
                                                        <td>{{ $u->tgl_berakhir ?? 'tidak ada tanggal daftar' }}</td>
                                                        <td>
                                                            @if($u->tgl_daftar == null && $u->tgl_berakhir == null)
                                                                <span style="color: red">Kosong</span>
                                                            @elseif($u->sisa_hari === null)
                                                                <span style="color: red">Booking Member</span>
                                                            @elseif($u->sisa_hari >= 0)
                                                                <span style="color: green">Sisa {{ $u->sisa_hari }} hari</span>
                                                            @else
                                                                <span style="color: red">Sudah lewat {{ abs($u->sisa_hari) }} hari</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $u->status == 'tidak' ? 'Nonaktif' : 'Aktif' }}</td>
                                                        <td class="text-center">
                                                             @if ($u->member === 'yes' && $u->status !== 'tidak')
                                                                <a href="{{ route('tombolMember', $u->id_member) }}" data-nama="{{ $u->nama }}" class="btn btn-sm btn-info btn-plus"><i class="fas fa-plus"></i> Tambah masa aktif</a>
                                                            @elseif($u->status === 'tidak' && $u->nama !== 'no_name')
                                                                <span>member harus aktif dulu</span>
                                                            @else
                                                                <span>tidak ada</span>
                                                            @endif
                                                        </td>

                                                        <td class="text-center" style="white-space: nowrap;">
                                                            @if ($u->member === 'yes')
                                                            <a href="{{ route('member.edit', $u->id_member) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                                            <form action="{{ route('member.destroy', $u->id_member) }}" method="post" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger btn-delete" data-nama="{{ $u->nama }}"><i class="fas fa-trash"></i> Hapus</button>
                                                            </form>
                                                            @else
                                                            <span>Tidak ada Aksi</span>
                                                            @endif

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
