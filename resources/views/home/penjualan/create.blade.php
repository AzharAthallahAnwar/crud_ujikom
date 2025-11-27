@extends('layouts.master')
@section('content')

<div class="dashboard-ecommerce">
  <div class="container-fluid dashboard-content ">
    <div class="row">
      <div class="col-12">
        <div class="page-header">
          <h2 class="pageheader-title">Tabel Penjualan</h2>
        </div>
      </div>
    </div>

    <div class="ecommerce-widget">
      <div class="row">
        <div class="col-md-12">
          <div class="card mb-4">
            <h5 class="card-header"> Tambah Penjualan <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-primary">Kembali</a></h5>
            <div class="card-body p-3">
              <form action="{{ route('penjualan.store') }}" method="post" id="form-penjualan" autocomplete="off">
                @csrf

                <!--  header: kasir, member, tanggal  -->
                <div class="row mb-3">
                  <div class="col-md-3">
                    <label for="id_kasir" class="form-label">Nama Kasir</label>
                    <input type="text" class="form-control" readonly  value="{{ auth()->user()->nama_kasir }}">
                  </div>

                  <div class="col-md-3">
                    <label for="id_member" class="form-label">Nama Member</label>
                    <select name="id_member" id="id_member" class="form-control" required>
                      <option value="">Pilih member</option>
                      @foreach ($member as $m)
                        <option value="{{ $m->id_member }}" data-member="{{ $m->member }}" {{ old('id_member') == $m->id_member ? 'selected' : '' }}>
                          {{ $m->nama }}
                        </option>
                      @endforeach
                    </select>
                    @error('id_member')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                  </div>

                  <div class="col-md-3">
                    <label for="diskon" class="form-label">Diskon</label>
                    <input type="number" class="form-control" name="diskon" placeholder="diskon 1-100">
                  </div>

                  <div class="col-md-3">
                    <label for="tgl" class="form-label">Tanggal Transaksi</label>
                    <input type="date" class="form-control" name="tgl" id="tgl" value="{{ old('tgl', date('Y-m-d')) }}" required>
                    @error('tgl')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                  </div>
                </div>

                <!--  product cards (loop barangList di sini) -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3" id="productsRow">
  @foreach($barang as $br)
  <div class="col">
    <div class="product-thumbnail p-2 d-flex flex-column h-100">
      <div class="product-img-head">
        <div class="product-img">
          <img src="{{ asset('storage/'.$br->photo) }}"
               alt="" width="250" class="rounded">
        </div>
      </div>

      <div class="product-content d-flex flex-column mt-2 ">
        <h3 class="harga-produk mb-1" style="margin: 0; font-size: 18px; font-weight:600;">
          Rp {{ number_format($br->harga_barang,0,',','.') }}
        </h3>

        <h6 class="product-title mb-2" style="margin:0;">
          {{ $br->nama_barang }}
        </h6>

        <div class="mt-auto">
          <div class="d-flex align-items-center">
            <input type="number" min="1" value="1" class="form-control form-control-sm qty-input me-2" style="width:80px;">
            <button type="button" class="btn btn-primary btn-add-to-cart"
                    data-kd="{{ $br->kd_barang }}"
                    data-name="{{ $br->nama_barang }}"
                    data-price="{{ $br->harga_barang }}">Add</button>
          </div>
        </div>

      </div>
    </div>
  </div>
  @endforeach
</div>

                <!-- CART PANEL  -->
                <div class="card mt-3">
                  <div class="card-header">Cart</div>
                  <div class="card-body">
                    <div class="table-responsive mb-3">
                      <table class="table table-sm" id="cartTable">
                        <thead>
                          <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr>
                        </thead>
                        <tbody></tbody>
                      </table>
                    </div>

                    <div class="row mb-3">
                      <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                          <strong>Total:</strong>
                          <strong id="cartTotal">0</strong>
                        </div>
                      </div>

                      <div class="col-md-4">
                        <label>Diskon (5%)</label>
                        <input type="text" id="cartDiskon" class="form-control" readonly>
                      </div>

                      <div class="col-md-4">
                        <label>Total Akhir</label>
                        <input type="text" id="cartTotalAkhir" class="form-control" readonly>
                      </div>

                      <div class="col-md-4">
                        <label>Bayar</label>
                        <input type="number" min="0" class="form-control" id="cartBayar" name="bayar" required>
                        @error('bayar')<div class="alert alert-danger mt-2">{{ $message }}</div>@enderror
                      </div>
                      <div class="col-md-4">
                        <label>Kembalian</label>
                        <input type="text" id="cartKembalian" class="form-control" readonly>
                      </div>
                    </div>

                    <input type="hidden" name="items_json" id="items_json">
                    <div class="text-end">
                      <button type="submit" class="btn btn-success" id="btnSubmit">Simpan Transaksi</button>
                    </div>
                  </div>
                </div>
                <!-- end cart-->

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div >

@endsection

@section('script')
<script src="{{ asset('assets/js/create.js') }}"></script>
@endsection
