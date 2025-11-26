@extends('layouts/contentNavbarLayout')

@section('title')
  @yield('page-title', 'Management')
@endsection

@push('vendor-style')
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables.net-bs5/datatables.bootstrap5.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables.net-responsive-bs5/responsive.bootstrap5.css') }}">
  <style>
      .card .table {
          font-family: 'Public Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
      }
      .pagination-wrapper .pagination {
          margin-bottom: 0;
      }
  </style>
@endpush

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="d-flex flex-column justify-content-center">
            <h4 class="mb-1 mt-3">@yield('page-title')</h4>
            @if(isset($breadcrumbs))
                <x-breadcrumbs :items="$breadcrumbs" />
            @endif
        </div>
    </div>

    <div class="card d-flex flex-column" style="min-height: 90%;">
        <div class="card-header border-bottom">
             <div class="mb-4">
                @hasSection('filters')
                    @yield('filters')
                @else
                    <h5 class="card-title mb-0">Data List</h5>
                @endif
            </div>

            <div class="d-flex justify-content-between align-items-center gap-2 mt-10">
                @if(isset($enableSearch) && $enableSearch == false)
                @else
                    <div class="input-group input-group-merge" style="max-width: 250px;">
                        <span class="input-group-text"><i class="ri-search-line"></i></span>
                        <input type="text" id="customSearchInput" class="form-control" placeholder="Search...">
                    </div>
                @endif
                @yield('btn-add')
            </div>
        </div>

        <div class="card-body mt-3 flex-grow-1">
            <div class="table-responsive text-nowrap">
                <table class="table table-striped" id="datatable-master">
                    <thead> @yield('table-head') </thead>
                    <tbody class="table-border-bottom-0"> @yield('table-body') </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer border-top-0 pt-0 pb-3 mt-auto">
             @include('layouts.skeleton.pagination')
        </div>
    </div>

    @yield('modals')
@endsection

@push('scripts')
    <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables.net-bs5/datatables.bootstrap5.js') }}"></script>

    <script src="{{ asset('assets/js/master-table.js') }}"></script>
    @vite
    <script>
        alert('test')
    </script>
    @stack('page-script')
@endpush