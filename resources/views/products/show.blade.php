@extends('layouts.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <div class="bg-white rounded-lg shadow p-4">
            @if($product->primary_image)
                @php $p = $product->primary_image->image_path; $src = preg_match('/^https?:/',$p)? $p : asset($p); @endphp
                <img src="{{ $src }}" class="w-full h-96 object-cover" alt="{{ $product->name }}" />
            @else
                <img src="https://via.placeholder.com/600x400" class="w-full h-96 object-cover" alt="{{ $product->name }}" />
            @endif
            <div class="mt-4 grid grid-cols-5 gap-2">
                @foreach($product->images as $img)
                    @php $p = $img->image_path; $src = preg_match('/^https?:/',$p)? $p : asset($p); @endphp
                    <img src="{{ $src }}" class="w-full h-24 object-cover rounded" alt="{{ $img->alt_text }}" />
                @endforeach
            </div>
        </div>
    </div>
    <div>
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-2">{{ $product->name }}</h1>
            <p class="text-gray-600 mb-4">{{ $product->short_description }}</p>
            <div class="flex items-center gap-3 mb-4">
                <span class="text-3xl font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @if($product->compare_price && $product->compare_price > $product->price)
                    <span class="text-gray-500 line-through">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>
                    <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">-{{ $product->discount_percentage }}%</span>
                @endif
            </div>

            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex items-center gap-2 mb-6">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="w-20 border-gray-300 rounded" />
                <button class="bg-green-600 text-white px-4 py-2 rounded" data-loading="true">Tambah ke Keranjang</button>
                <a href="{{ route('wishlist.add', $product) }}" onclick="event.preventDefault(); document.getElementById('wish-{{ $product->id }}').submit();" class="px-4 py-2 border rounded">Wishlist</a>
            </form>
            <form id="wish-{{ $product->id }}" action="{{ route('wishlist.add', $product) }}" method="POST" class="hidden">@csrf</form>

            <div class="prose max-w-none">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-semibold mb-4">Reviews ({{ $product->review_count }})</h2>
            <div class="space-y-4">
                @forelse($product->reviews as $review)
                    <div class="border-b pb-3">
                        <div class="flex items-center justify-between">
                            <div class="font-semibold">{{ $review->user->name }}</div>
                            <div class="text-yellow-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                        </div>
                        @if($review->title)
                            <div class="text-sm text-gray-700">{{ $review->title }}</div>
                        @endif
                        <div class="text-gray-600">{{ $review->comment }}</div>
                    </div>
                @empty
                    <p class="text-gray-500">No reviews yet.</p>
                @endforelse
            </div>

            @auth
            <div class="mt-6">
                <h3 class="font-semibold mb-2">Write a review</h3>
                <form action="{{ route('products.review', $product) }}" method="POST" class="space-y-2">
                    @csrf
                    <label class="block">Rating
                        <select name="rating" class="border-gray-300 rounded">
                            @for($i=5;$i>=1;$i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </label>
                    <input type="text" name="title" class="w-full border-gray-300 rounded" placeholder="Title (optional)">
                    <textarea name="comment" class="w-full border-gray-300 rounded" rows="3" placeholder="Your review"></textarea>
                    <button class="bg-indigo-600 text-white px-4 py-2 rounded">Submit Review</button>
                </form>
            </div>
            @endauth
        </div>
    </div>
</div>

<div class="mt-10">
    <h2 class="text-xl font-semibold mb-4">Related Products</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach($relatedProducts as $p)
            <a href="{{ route('products.show', $p->slug) }}" class="bg-white rounded shadow p-3 block">
                @php $pi = optional($p->primary_image)->image_path; $src = $pi ? (preg_match('/^https?:/',$pi)? $pi : asset($pi)) : 'https://via.placeholder.com/300'; @endphp
                <img src="{{ $src }}" class="w-full h-40 object-cover rounded mb-2" />
                <div class="font-semibold">{{ $p->name }}</div>
                <div class="text-indigo-600 font-bold">${{ $p->price }}</div>
            </a>
        @endforeach
    </div>
</div>
@endsection