@extends('layouts.app')

@section('content')
    <div class="py-6">
        <!-- Hero Slider -->
        <div class="mb-6">
            <div class="relative overflow-hidden rounded-lg">
                <div id="hero-slider" class="whitespace-nowrap transition-transform duration-700 ease-in-out">
                    @php
                        $slides = [
                            asset('img/product/'.(glob(public_path('img/product/*.*')) ? basename(glob(public_path('img/product/*.*'))[0]) : '')),
                            asset('img/product/'.(glob(public_path('img/product/*.*')) ? basename(glob(public_path('img/product/*.*'))[1] ?? glob(public_path('img/product/*.*'))[0]) : '')),
                            asset('img/product/'.(glob(public_path('img/product/*.*')) ? basename(glob(public_path('img/product/*.*'))[2] ?? glob(public_path('img/product/*.*'))[0]) : '')),
                        ];
                    @endphp
                    @foreach($slides as $s)
                        @if($s)
                        <img src="{{ $s }}" alt="Slide" class="inline-block w-full h-64 md:h-80 object-cover">
                        @endif
                    @endforeach
                </div>
                <div class="absolute inset-0 flex items-center justify-between px-4">
                    <button class="bg-black/40 text-white px-3 py-2 rounded" onclick="window.heroPrev()">Prev</button>
                    <button class="bg-black/40 text-white px-3 py-2 rounded" onclick="window.heroNext()">Next</button>
                </div>
            </div>
        </div>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                    <!-- Search and Filters -->
                    <div class="mb-6">
                        <form action="{{ route('products.index') }}" method="GET" class="flex gap-4">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search products..." 
                                   class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <select name="category" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md" data-loading="true">Filter</button>
                        </form>
                    </div>

                    <!-- Featured Products -->
                    @if($featuredProducts->count() > 0)
                        <div class="mb-12">
                            <h2 class="text-2xl font-bold mb-6">Featured Products</h2>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                                @foreach($featuredProducts as $product)
                                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                        @php $pi = optional($product->primary_image)->image_path; $src = $pi ? (preg_match('/^https?:/',$pi)? $pi : asset($pi)) : 'https://via.placeholder.com/300'; @endphp
                                        <img src="{{ $src }}" 
                                             alt="{{ $product->name }}" class="w-full h-48 object-cover">
                                        <div class="p-4">
                                            <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                                            <div class="flex items-center justify-between">
                                                <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                                @if($product->compare_price)
                                                    <span class="text-sm text-gray-500 line-through">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>
                                                @endif
                                            </div>
                                            <a href="{{ route('products.show', $product->slug) }}" 
                                               class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded-md block text-center" data-loading="true">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- All Products -->
                    <h2 class="text-2xl font-bold mb-6">All Products</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($products as $product)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                             @php $pi = $product->primary_image? $product->primary_image->image_path : null; $src = $pi ? (preg_match('/^https?:/',$pi)? $pi : asset($pi)) : 'https://via.placeholder.com/300'; @endphp
                                  <img src="{{ $src }}" 
                                     alt="{{ $product->name }}" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    <h3 class="font-semibold text-lg mb-2">{{ Str::limit($product->name, 50) }}</h3>
                                    <p class="text-gray-600 text-sm mb-4">{{ Str::limit($product->short_description, 80) }}</p>
                                    
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="text-2xl font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                        @if($product->compare_price && $product->compare_price > $product->price)
                                            <span class="text-sm text-gray-500 line-through">Rp {{ number_format($product->compare_price, 0, ',', '.') }}</span>
                                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">
                                                -{{ $product->discount_percentage }}%
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex gap-2">
                                        <a href="{{ route('products.show', $product->slug) }}" 
                                           class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md text-center text-sm" data-loading="true">
                                            Lihat Detail
                                        </a>
                                        <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" 
                                                    class="w-full bg-green-600 text-white px-4 py-2 rounded-md text-sm" data-loading="true">
                                                Tambah ke Keranjang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
    (function(){
      const slider = document.getElementById('hero-slider');
      if(!slider) return;
      const total = slider.children.length;
      let idx = 0;
      function update(){ slider.style.transform = `translateX(-${idx*100}%)`; }
      window.heroNext = function(){ idx = (idx+1)%total; update(); };
      window.heroPrev = function(){ idx = (idx-1+total)%total; update(); };
      setInterval(window.heroNext, 4000);
    })();
    </script>
@endsection