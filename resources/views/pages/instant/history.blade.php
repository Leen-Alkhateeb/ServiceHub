<section class="panel">
    <h2>الحجوزات الفورية</h2>
    <div class="instant-booking-list">
    @forelse($bookings as $item)
        <p><a href="{{ route('instant.booking', $item) }}">{{ $item->reference }} · {{ $item->service_name }}</a></p>
    @empty<p class="muted">ما في حجوزات فورية.</p>@endforelse
    </div>
    {{ $bookings->links('components.pager') }}
</section>
