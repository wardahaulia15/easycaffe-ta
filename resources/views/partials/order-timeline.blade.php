{{--
    Progres + riwayat status pesanan. Pemakaian:
    @include('partials.order-timeline', ['order' => $order])   (relasi statusHistories.user sudah dimuat)
--}}
@php
    $steps = [
        'pending' => 'Pesanan Masuk',
        'confirmed' => 'Diterima Kasir → Dapur',
        'processing' => 'Dimasak Dapur',
        'ready' => 'Siap',
        'completed' => 'Selesai',
    ];
    $stepKeys = array_keys($steps);
    $currentIndex = array_search($order->status, $stepKeys, true);
    $roleLabels = ['customer' => 'Customer', 'kasir' => 'Kasir', 'dapur' => 'Dapur', 'owner' => 'Owner'];
@endphp

<div class="card" id="order-progress">
    <h2 class="card-title">Status Pesanan</h2>

    @if ($order->status === 'cancelled')
        <div class="alert alert-error" id="order-cancelled-note" style="margin-bottom:12px;">Pesanan ini dibatalkan.</div>
    @else
        <ol class="stepper" id="order-stepper">
            @foreach ($steps as $key => $label)
                <li class="step {{ $loop->index < $currentIndex ? 'done' : ($loop->index === $currentIndex ? 'current' : '') }}" id="step-{{ $key }}">{{ $label }}</li>
            @endforeach
        </ol>
    @endif

    <ul class="timeline" id="order-timeline">
        @forelse ($order->statusHistories as $history)
            <li id="timeline-item-{{ $history->id }}">
                <span class="timeline-time">{{ $history->created_at->format('d M H:i') }}</span>
                <span class="badge badge-{{ $history->to_status }}">{{ $history->to_status }}</span>
                {{ $history->note }}
                @if ($history->user)
                    <span class="muted">· oleh {{ $history->user->name }} ({{ $roleLabels[$history->user->role] ?? $history->user->role }})</span>
                @endif
            </li>
        @empty
            <li class="muted" id="timeline-empty">Belum ada riwayat.</li>
        @endforelse
    </ul>
</div>
