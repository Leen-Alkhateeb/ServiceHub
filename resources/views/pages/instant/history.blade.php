<section class="panel">
    <h2>الحجوزات الفورية</h2>
    <div class="instant-booking-list">
    @forelse($bookings as $item)
        <a class="instant-booking-link" href="{{ route('instant.booking', $item) }}">
            <span class="instant-booking-link-details">
                <strong>{{ $item->service_name }}</strong>
                <small>حجز <bdi>{{ $item->reference }}</bdi></small>
            </span>
            <span class="instant-booking-link-arrow" aria-hidden="true">←</span>
        </a>
    @empty
        <div class="instant-empty-state"><span class="instant-empty-icon" aria-hidden="true">◷</span><p>حجوزاتك الفورية ستظهر هنا بعد قبول أحد عروضك.</p></div>
    @endforelse
    </div>
    {{ $bookings->links('components.pager') }}
</section>
