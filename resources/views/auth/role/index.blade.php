@extends('layouts/contentNavbarLayout')

@section('title', 'Role Management')

@push('vendor-style')
{{-- 1. PERBAIKI PATH CSS DI SINI (tambahkan .net) --}}
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables.net-bs5/datatables.bootstrap5.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables.net-responsive-bs5/responsive.bootstrap5.css') }}">

<style>
  /* Perbaikan font agar konsisten */
  .card .table {
    font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  }
</style>
@endpush

@section('content')

<x-breadcrumbs :items="$breadcrumbs" />

<div class="card">
  
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Role Management</h5>
    <div class="d-flex align-items-center">
      <div class="input-group input-group-merge me-2">
        <span class="input-group-text"><i class="ri-search-line"></i></span>
        <input type="text" id="customSearchInput" class="form-control" placeholder="Search...">
      </div>
      <a href="{{-- url('/role/create') --}}" class="btn btn-primary">
        <i class="ri-add-line me-1"></i> Add
      </a>
    </div>
  </div>

  <div class="card-body">
    <div class="table-responsive text-nowrap">
      <table class="table table-striped" id="roleTable">
        <thead>
          <tr>
            <th>Name</th>
            <th>Code</th>
            <th>Description</th>
            <th>Actions</th> 
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @foreach ($data as $row)
            <tr>
              <td>{{ $row->name }}</td>
              <td>{{ $row->code }}</td>
              <td>{{ $row->description }}</td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="ri-more-2-line"></i></button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="javascript:void(0);"><i class="ri-pencil-line me-1"></i> Edit</a>
                    <a class="dropdown-item" href="javascript:void(0);"><i class="ri-delete-bin-6-line me-1"></i> Delete</a>
                  </div>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

{{-- HAPUS @push('vendor-script') --}}


@push('scripts')
  
  {{-- 1. Muat jQuery (Path ini sudah Anda konfirmasi BENAR) --}}
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  
  {{-- 2. PERBAIKI PATH JS DI SINI (tambahkan .net) --}}
  <script src="{{ asset('assets/vendor/libs/datatables.net-bs5/datatables.bootstrap5.js') }}"></script>

  {{-- 3. Skrip inline Anda (sekarang akan berjalan) --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      
      if (typeof DataTable !== 'undefined' && typeof $ !== 'undefined') {
        
        if (document.getElementById('roleTable')) {
          
          const roleTable = new DataTable('#roleTable', {
            
            dom:  "<'row'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'>>" + 
                  "<'row'<'col-sm-12'tr>>" +
                  "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            
            searching: true,
            pageLength: 10, 
            
            drawCallback: function(settings) {
              var api = this.api();
              var info = api.page.info();
              var $container = $(api.table().container());
              var $info = $container.find('.dataTables_info');
              var $pagination = $container.find('.dataTables_paginate');
              var $length = $container.find('.dataTables_length');

              if (info.pages <= 1) {
                $info.show();
                $pagination.show();
                $length.show();
              }
            }
          });

          const customSearch = document.getElementById('customSearchInput');
          if (customSearch) {
            customSearch.addEventListener('keyup', function() {
              roleTable.search(this.value).draw();
            });
          }
        }
      } else {
        console.error('DataTable atau jQuery tidak terdefinisi.');
        console.log('Cek path: assets/vendor/libs/datatables.net-bs5/datatables.bootstrap5.js');
      }
    });
  </script>
@endpush