@extends('layouts/contentNavbarLayout')

@section('title', 'Transactions')

@push('vendor-style')
{{-- Menggunakan style DataTables yang sudah ada --}}
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables.net-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables.net-responsive-bs5/responsive.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}"> {{-- Tambahan untuk Date Picker --}}

<style>
  .card .table {
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  }
  .card-stats-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .avatar-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
  }
</style>
@endpush

@section('content')

{{-- BAGIAN 1: WIDGET STATISTIK (ATAS) --}}
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Total Balance</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">Rp 21.450.000</h4>
            </div>
            <small class="text-success">(+29%) vs last month</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="ri-wallet-3-line ri-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Income</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">Rp 15.000.000</h4>
            </div>
            <small class="text-success">(+18%) vs last month</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-success">
              <i class="ri-arrow-up-circle-line ri-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Expenses</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">Rp 8.200.000</h4>
            </div>
            <small class="text-danger">(-14%) vs last month</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-danger">
              <i class="ri-arrow-down-circle-line ri-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Savings</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">Rp 5.000.000</h4>
            </div>
            <small class="text-success">(+42%) vs last month</small>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-info">
              <i class="ri-bank-line ri-24px"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  {{-- BAGIAN 2: TABEL TRANSAKSI & LIST SALDO REKENING --}}
<div class="row">
  <div class="col-md-12 col-lg-4 order-1 order-lg-2 mb-4">
    <div class="card h-100">
      <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title m-0 me-2">My Wallets</h5>
        <div class="dropdown">
          <button class="btn p-0" type="button" id="walletMenu" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="ri-more-2-line"></i>
          </button>
          <div class="dropdown-menu dropdown-menu-end" aria-labelledby="walletMenu">
            <a class="dropdown-item" href="javascript:void(0);">Add New Wallet</a>
            <a class="dropdown-item" href="javascript:void(0);">Manage Wallets</a>
          </div>
        </div>
      </div>
      
      <div class="card-body">
        <ul class="p-0 m-0">
          
          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-primary"><i class="ri-bank-card-line"></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">BCA</h6>
                <small class="text-muted">Bank Account</small>
              </div>
              <div class="user-progress">
                <h6 class="mb-0 text-success">Rp 1.751.187</h6>
              </div>
            </div>
          </li>

          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-secondary"><i class="ri-money-dollar-box-line"></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Cash / Tunai</h6>
                <small class="text-muted">Dompet Fisik</small>
              </div>
              <div class="user-progress">
                <h6 class="mb-0">Rp 75.000</h6>
              </div>
            </div>
          </li>

          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-info"><i class="ri-smartphone-line"></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Gopay</h6>
                <small class="text-muted">E-Wallet</small>
              </div>
              <div class="user-progress">
                <h6 class="mb-0">Rp 830</h6>
              </div>
            </div>
          </li>

          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-warning"><i class="ri-star-smile-line"></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Bank Jago</h6>
                <small class="text-muted">Digital Bank</small>
              </div>
              <div class="user-progress">
                <h6 class="mb-0">Rp 492</h6>
              </div>
            </div>
          </li>

          <li class="d-flex mb-4 pb-1">
            <div class="avatar flex-shrink-0 me-3">
              <span class="avatar-initial rounded bg-label-primary"><i class="ri-bank-fill"></i></span>
            </div>
            <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
              <div class="me-2">
                <h6 class="mb-0">Mandiri</h6>
                <small class="text-muted">Bank Account</small>
              </div>
              <div class="user-progress">
                <h6 class="mb-0">Rp 23.645</h6>
              </div>
            </div>
          </li>

        </ul>
        
        <div class="border-top pt-3 mt-2 text-center">
           <a href="javascript:void(0);" class="text-primary fw-bold">View All Wallets</a>
        </div>

      </div>
    </div>
  </div>
  <div class="col-md-12 col-lg-8 order-2 order-lg-1 mb-4">
    <div class="card h-100">
      
      <div class="card-header border-bottom">
        <h5 class="card-title mb-3">Transactions</h5>
        <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
          
          {{-- Search & Filter --}}
          <div class="col-md-6 user_role">
            <div class="d-flex align-items-center gap-2">
              <div class="input-group input-group-merge" style="max-width: 200px;">
                <span class="input-group-text"><i class="ri-search-line"></i></span>
                <input type="text" id="customSearchInput" class="form-control form-control-sm" placeholder="Search...">
              </div>
            </div>
          </div>

          {{-- Actions --}}
          <div class="col-md-6 d-flex justify-content-md-end">
              <a href="{{-- url('/transactions/create') --}}" class="btn btn-sm btn-primary">
                <i class="ri-add-line me-1"></i> Add
              </a>
          </div>

        </div>
      </div>

      <div class="card-body mt-3">
        <div class="table-responsive text-nowrap">
          <table class="table table-hover table-striped table-sm" id="transactionsTable">
            <thead>
              <tr>
                <th>Date</th>
                <th>Desc</th>
                <th>Wallet</th>
                <th>Amount</th>
                <th>Type</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
               {{-- Data Statis --}}
               <tr>
                  <td>2025-11-21</td>
                  <td>
                    <span class="fw-bold">Gaji</span><br>
                    <small class="text-muted">Gaji Bulan Nov</small>
                  </td>
                  <td>BCA</td>
                  <td class="fw-bold text-success">+Rp 15.000.000</td>
                  <td><span class="badge bg-label-success rounded-pill">In</span></td>
               </tr>
               <tr>
                  <td>2025-11-20</td>
                  <td>
                    <span class="fw-bold">Makan</span><br>
                    <small class="text-muted">Warteg Bahari</small>
                  </td>
                  <td>Cash</td>
                  <td class="fw-bold text-danger">-Rp 25.000</td>
                  <td><span class="badge bg-label-danger rounded-pill">Out</span></td>
               </tr>
               <tr>
                  <td>2025-11-19</td>
                  <td>
                    <span class="fw-bold">Transfer</span><br>
                    <small class="text-muted">Topup Gopay</small>
                  </td>
                  <td>BCA -> Gopay</td>
                  <td class="fw-bold text-info">Rp 100.000</td>
                  <td><span class="badge bg-label-info rounded-pill">Tf</span></td>
               </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- BAGIAN 2: TABEL TRANSAKSI (BAWAH) --}}
<div class="card">
  
  <div class="card-header border-bottom">
    <h5 class="card-title mb-3">Transactions</h5>
    <div class="d-flex justify-content-between align-items-center row pb-2 gap-3 gap-md-0">
      
      {{-- Bagian Kiri: Search & Filter Tanggal --}}
      <div class="col-md-6 user_role">
        <div class="d-flex align-items-center gap-2">
          <div class="input-group input-group-merge" style="max-width: 250px;">
            <span class="input-group-text"><i class="ri-search-line"></i></span>
            <input type="text" id="customSearchInput" class="form-control" placeholder="Search Transaction...">
          </div>
          
          <div class="input-group input-group-merge" style="max-width: 200px;">
            <span class="input-group-text"><i class="ri-calendar-line"></i></span>
            <input type="date" class="form-control" placeholder="YYYY-MM-DD">
          </div>
        </div>
      </div>

      {{-- Bagian Kanan: Tombol Export & Add --}}
      <div class="col-md-6 d-flex justify-content-md-end">
          <button class="btn btn-outline-secondary me-2" type="button">
            <i class="ri-download-cloud-line me-1"></i> Export
          </button>
          <a href="{{-- url('/transactions/create') --}}" class="btn btn-primary">
            <i class="ri-add-line me-1"></i> Add Transaction
          </a>
      </div>

    </div>
  </div>
</div>



@endsection

@push('scripts')
  {{-- Script DataTables bisa ditambahkan di sini nanti --}}
@endpush