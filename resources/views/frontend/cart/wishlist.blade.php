@extends('layouts.app')

@section('title', 'My Wishlist - GastroWellness')

@section('content')

    {{-- Title Banner --}}
    <section class="py-4 page-title-banner border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-1" style="color: var(--kpv-dark);"><i class="fa-light fa-heart me-2 text-danger"></i> My Wishlist</h2>
                    <p class="text-muted font-14 m-0">Saved Ayurvedic products you are planning to purchase.</p>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 justify-content-md-end font-13">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fa-regular fa-house me-1"></i>Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('shop') }}" class="text-decoration-none text-muted">Shop</a></li>
                            <li class="breadcrumb-item active text-success fw-bold" aria-current="page">Wishlist</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    {{-- Wishlist Body --}}
    <section class="py-5" style="background-color: var(--kpv-bg);">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 mb-4 shadow-sm d-flex align-items-center gap-2" role="alert" style="background:#E8F5EE; color:#053D2E;">
                    <i class="bi bi-check-circle-fill font-18 text-success"></i>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <h5 class="fw-bold mb-0" style="color: var(--kpv-dark);">Saved Remedies (<span id="wishlist-count-badge">{{ $items->count() }}</span>)</h5>
                <button type="button" id="btn-clear-wishlist" class="btn btn-sm btn-outline-danger px-3 py-2 font-12 fw-bold d-inline-flex align-items-center gap-2 {{ $items->isEmpty() ? 'd-none' : '' }}" style="border-radius: 10px;">
                    <i class="fa-regular fa-trash-can font-13"></i>
                    <span>Clear Wishlist</span>
                </button>
            </div>
            
            {{-- Empty State --}}
            <div id="wishlist-empty-state" class="text-center py-5 bg-white rounded-4 border p-5 shadow-sm {{ $items->isEmpty() ? '' : 'd-none' }}">
                <div class="mb-3">
                    <span style="width: 70px; height: 70px; border-radius: 50%; background: #FEE2E2; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem;">
                        <i class="fa-solid fa-heart-crack"></i>
                    </span>
                </div>
                <h4 class="fw-bold mb-2 text-dark">Your Wishlist is Empty</h4>
                <p class="text-muted font-14 mb-4">You have not saved any Ayurvedic products yet. Explore our remedies to add them to your wishlist.</p>
                <a href="{{ route('shop') }}" class="btn btn-success rounded-pill px-4 py-2 font-13 fw-bold" style="background: #053D2E; border-color: #053D2E;">
                    <i class="bi bi-bag me-1"></i> Explore Remedies
                </a>
            </div>

            {{-- Products Grid --}}
            <div class="row g-3 {{ $items->isEmpty() ? 'd-none' : '' }}" id="wishlist-grid">
                @foreach($items as $item)
                    @if($item->product)
                        @include('partials.product-card', ['product' => $item->product, 'colClass' => 'col-xl-3 col-lg-4 col-md-6 col-6 wishlist-item-col'])
                    @endif
                @endforeach
            </div>
        </div>
    </section>

@push('scripts')
<script>
$(document).ready(function() {
    // AJAX Clear Wishlist directly without confirmation popup or page reload
    $('#btn-clear-wishlist').on('click', function(e) {
        e.preventDefault();

        var btn = $(this);
        btn.prop('disabled', true).addClass('opacity-50');

        $.ajax({
            url: '{{ route("wishlist.clear") }}',
            type: 'POST',
            data: {
                _method: 'DELETE',
                _token: '{{ csrf_token() }}'
            },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    btn.fadeOut(200);
                    $('#wishlist-count-badge').text('0');
                    $('#wishlist-grid').fadeOut(300, function() {
                        $(this).empty().addClass('d-none');
                        $('#wishlist-empty-state').removeClass('d-none').hide().fadeIn(300);
                    });
                    if (typeof showToast === 'function') {
                        showToast(res.message || 'Wishlist cleared successfully.', 'success');
                    }
                } else {
                    btn.prop('disabled', false).removeClass('opacity-50');
                }
            },
            error: function() {
                btn.prop('disabled', false).removeClass('opacity-50');
                window.location.reload();
            }
        });
    });

    // When heart button is clicked on wishlist page, remove card smoothly without reload
    $(document).on('click', '#wishlist-grid .btn-wishlist, #wishlist-grid .kpv-card-wishlist', function() {
        var cardCol = $(this).closest('.wishlist-item-col');
        // Let global toggle handler run, then remove card with smooth animation
        setTimeout(function() {
            cardCol.css({
                transform: 'scale(0.85)',
                opacity: '0',
                transition: 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)'
            });
            setTimeout(function() {
                cardCol.remove();
                var remaining = $('#wishlist-grid .wishlist-item-col').length;
                $('#wishlist-count-badge').text(remaining);
                if (remaining === 0) {
                    $('#btn-clear-wishlist').fadeOut(200);
                    $('#wishlist-grid').addClass('d-none');
                    $('#wishlist-empty-state').removeClass('d-none').hide().fadeIn(300);
                }
            }, 300);
        }, 150);
    });
});
</script>
@endpush
        </div>
    </section>

@endsection
