<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Product Details: ') . $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-4">
                    <strong class="text-gray-700">Product Name:</strong>
                    <p class="text-gray-900 text-lg">{{ $product->name }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">SKU:</strong>
                    <p class="text-gray-900">{{ $product->sku }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Category:</strong>
                    <p class="text-gray-900">{{ $product->category }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Description:</strong>
                    <p class="text-gray-900">{{ $product->description ?? 'No description provided.' }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Quantity:</strong>
                    <p class="text-gray-900">
                        {{ $product->quantity }}
                        @if($product->isLowStock())
                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Low Stock</span>
                        @endif
                    </p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Reorder Level:</strong>
                    <p class="text-gray-900">{{ $product->reorder_level }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Unit Price:</strong>
                    <p class="text-gray-900">₱{{ number_format($product->unit_price, 2) }}</p>
                </div>

                <div class="mb-4">
                    <strong class="text-gray-700">Supplier:</strong>
                    <p class="text-gray-900">{{ $product->supplier ?? 'N/A' }}</p>
                </div>

                <div class="flex items-center justify-start mt-6">
                    <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded mr-3">
                        Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Back to List
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>