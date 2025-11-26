@if(isset($pagination))
    @php
        // Ambil data dari array pagination API
        $currentPage = request()->get('page_number', 1);
        $perPage     = $pagination['data_per_page'];
        $totalData   = $pagination['total_data'];
        $totalPage   = $pagination['total_page'];

        // Hitung "Showing X to Y"
        $from = ($currentPage - 1) * $perPage + 1;
        $to   = min($currentPage * $perPage, $totalData);
    @endphp

    <div class="row align-items-center w-100">
        
        {{-- BAGIAN KIRI: Info Showing Entries --}}
        <div class="col-sm-12 col-md-6 mb-2 mb-md-0">
            <div class="text-muted">
                Showing <strong>{{ $from }}</strong> to <strong>{{ $to }}</strong> of <strong>{{ number_format($totalData) }}</strong> entries
            </div>
        </div>

        {{-- BAGIAN KANAN: Tombol Pagination --}}
        <div class="col-sm-12 col-md-6">
            <div class="d-flex justify-content-center justify-content-md-end">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-rounded mb-0">
                    
                    {{-- Tombol First --}}
                    <li class="page-item first {{ $currentPage <= 1 ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page_number' => 1]) }}">
                            <i class="tf-icon ri-skip-back-mini-line ri-22px"></i>
                        </a>
                    </li>

                    {{-- Tombol Prev --}}
                    <li class="page-item prev {{ $currentPage <= 1 ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page_number' => $currentPage - 1]) }}">
                            <i class="tf-icon ri-arrow-left-s-line ri-22px"></i>
                        </a>
                    </li>

                    {{-- Logic Nomor Halaman (Sederhana) --}}
                    {{-- Jika ingin membatasi (misal 1,2...5,6), logic-nya perlu ditambah. Ini menampilkan semua --}}
                    @for($i = 1; $i <= $totalPage; $i++)
                        <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                            <a class="page-link" href="{{ request()->fullUrlWithQuery(['page_number' => $i]) }}">{{ $i }}</a>
                        </li>
                    @endfor

                    {{-- Tombol Next --}}
                    <li class="page-item next {{ $currentPage >= $totalPage ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page_number' => $currentPage + 1]) }}">
                            <i class="tf-icon ri-arrow-right-s-line ri-22px"></i>
                        </a>
                    </li>

                    {{-- Tombol Last --}}
                    <li class="page-item last {{ $currentPage >= $totalPage ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ request()->fullUrlWithQuery(['page_number' => $totalPage]) }}">
                            <i class="tf-icon ri-skip-forward-mini-line ri-22px"></i>
                        </a>
                    </li>

                    </ul>
                </nav>
            </div>
        </div>
    </div>

@elseif(isset($pagination) && $pagination['total_data'] == 0)
    {{-- Tampilan jika data kosong --}}
    <div class="d-flex justify-content-between align-items-center w-100 text-muted">
        <small>Showing 0 to 0 of 0 entries</small>
    </div>
@endif