@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-2">Tracking {{ $order->order_number }}</h1>
    @php $shipment = $order->shipment; @endphp
    @if(!$shipment)
        <p>No shipment available yet.</p>
    @else
        <div class="mb-4">Tracking Number: <strong>{{ $shipment->tracking_number }}</strong></div>
        <div class="space-y-3">
            @forelse($shipment->tracks as $t)
                <div class="border-l-4 border-indigo-600 pl-3">
                    <div class="text-sm text-gray-600">{{ $t->track_date->format('Y-m-d H:i') }}</div>
                    <div class="font-semibold">{{ $t->status_update }}</div>
                    @if($t->location)
                        <div class="text-sm text-gray-600">{{ $t->location }}</div>
                    @endif
                    @if($t->note)
                        <div class="text-sm text-gray-600">{{ $t->note }}</div>
                    @endif
                </div>
            @empty
                <p class="text-gray-600">No tracking updates yet.</p>
            @endforelse
        </div>
    @endif
</div>
@endsection