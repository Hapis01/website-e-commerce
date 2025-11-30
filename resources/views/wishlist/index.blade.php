@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Wishlist</h1>
    @if($items->isEmpty())
        <p class="text-gray-600">Your wishlist is empty.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($items as $w)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    @php $pi = optional($w->product->primary_image)->image_path; $src = $pi ? (preg_match('/^https?:/',$pi)? $pi : asset($pi)) : 'https://via.placeholder.com/300'; @endphp
                    <img src="{{ $src }}" class="w-full h-48 object-cover" />
                    <div class="p-4">
                        <div class="font-semibold mb-1">{{ $w->product->name }}</div>
                        <div class="text-indigo-600 font-bold mb-3">Rp {{ number_format($w->product->price, 0, ',', '.') }}</div>
                        <div class="flex gap-2">
                            <a href="{{ route('products.show', $w->product->slug) }}" class="flex-1 text-center px-4 py-2 bg-indigo-600 text-white rounded">View</a>
                            <form action="{{ route('wishlist.remove', $w) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button class="w-full text-center px-4 py-2 border rounded">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection