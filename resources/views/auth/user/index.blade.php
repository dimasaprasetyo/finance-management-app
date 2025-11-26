@extends('layouts.skeleton.master')

@section('page-title', 'User Management')

@section('filters')
    @include('auth.user.filter')
@endsection

@section('btn-add')
    {{-- Class .btn-add untuk trigger jQuery --}}
    <button type="button" class="btn btn-primary btn-add" data-bs-toggle="modal" data-bs-target="#modalUser">
        <i class="ri-add-line me-1"></i> Add New
    </button>
@endsection

@section('table-head')
    <tr>
        <th>Email</th>
        <th>Actions</th>
    </tr>
@endsection

@section('table-body')
    @forelse ($data as $row)
        <tr>
            <td>{{ $row['email'] ?? $row->email }}</td> 
            <td>
                <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="ri-more-2-line"></i>
                    </button>
                    <div class="dropdown-menu">
                        
                        {{-- TOMBOL EDIT (Pakai Data Attributes & Class) --}}
                        <a class="dropdown-item btn-edit" 
                           href="javascript:void(0);"
                           data-bs-toggle="modal" 
                           data-bs-target="#modalUser"
                           data-id="{{ $row['uuid'] ?? $row->id }}"
                           data-name="{{ $row['email'] ?? $row->email }}">
                            <i class="ri-pencil-line me-1"></i> Edit
                        </a>

                        {{-- TOMBOL DELETE (Pakai Data Attributes & Class) --}}
                        <a class="dropdown-item btn-delete" 
                           href="javascript:void(0);" 
                           data-id="{{ $row['uuid'] ?? $row->id }}">
                            <i class="ri-delete-bin-6-line me-1"></i> Delete
                        </a>

                    </div>
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">No Data Available</td></tr>
    @endforelse

    {{-- Form Delete Tersembunyi --}}
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@section('modals')
    @include('auth.user.modal')
@endsection

{{-- SCRIPT JQUERY (Standard & Aman untuk Vite) --}}
@push('page-script')
<script>
$(document).ready(function() {
    
    // 1. CONFIG
    const baseRoute = "{{ url('user-management/user') }}";

    // 2. TOMBOL ADD (Reset Form)
    $('.btn-add').on('click', function() {
        $('#modalTitle').text('Add New User');
        $('#formUser').attr('action', baseRoute);
        $('#formUser').trigger("reset"); 
        $('#methodField').val('POST');
        $('#inputId').val('');
    });

    // 3. TOMBOL EDIT (Isi Data ke Modal)
    // Kita pakai delegated event 'body' agar jika ada re-render parsial tetap jalan (jaga-jaga)
    $('body').on('click', '.btn-edit', function() {
        // Ambil data
        let id   = $(this).data('id');
        let name = $(this).data('name');
        let code = $(this).data('code');
        let desc = $(this).data('description');

        // Set UI Modal
        $('#modalTitle').text('Edit User: ' + name);
        $('#formUser').attr('action', baseRoute + '/' + id);
        $('#methodField').val('PUT');

        // Isi Input
        $('#inputId').val(id);
        $('#inputName').val(name);
        $('#inputCode').val(code);
        $('#inputDescription').val(desc);
    });

    // 4. TOMBOL DELETE
    $('body').on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        let deleteUrl = baseRoute + '/' + id;

        // Cek Swal
        if(typeof Swal === 'undefined') {
            if(confirm('Yakin hapus data ini?')) {
                $('#deleteForm').attr('action', deleteUrl).submit();
            }
            return;
        }

        Swal.fire({
            title: 'Hapus Data?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#deleteForm').attr('action', deleteUrl).submit();
            }
        });
    });

});
</script>
@endpush