<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ __('Shoe Menu Management') }}
                </h2>
            </div>
            <a href="#shoe-form" class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-700">
                {{ isset($editingProduct) && $editingProduct ? __('Continue editing') : __('Add new shoe') }}
            </a>
        </div>
    </x-slot>

    @php
        $isEditing = isset($editingProduct) && $editingProduct;
        $formAction = $isEditing
            ? route('shoe-products.update', $editingProduct)
            : route('shoe-products.store');
    @endphp

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
                    <p class="font-semibold">{{ __('Please fix the following errors:') }}</p>
                    <ul class="mt-2 list-disc space-y-1 ps-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-6 py-5">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $isEditing ? __('Edit Shoe Product') : __('Add Shoe Product') }}</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ $isEditing ? __('Update the selected product using the bound model.') : __('Use the form to create a new shoe product.') }}
                        </p>
                    </div>

                    <form id="shoe-form" method="POST" action="{{ $formAction }}" class="space-y-6 px-6 py-6">
                        @csrf
                        @if ($isEditing)
                            @method('PUT')
                        @endif

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="name">{{ __('Product Name') }}</label>
                                <input id="name" name="name" type="text" value="{{ old('name', $editingProduct->name ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="Example: Air Max Runner">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="brand">{{ __('Brand') }}</label>
                                <input id="brand" name="brand" type="text" value="{{ old('brand', $editingProduct->brand ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="Example: Nike">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="category">{{ __('Category') }}</label>
                                <input id="category" name="category" type="text" value="{{ old('category', $editingProduct->category ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="Example: Running Shoes">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="size">{{ __('Size') }}</label>
                                <input id="size" name="size" type="text" value="{{ old('size', $editingProduct->size ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="Example: 42 / 9.5">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="color">{{ __('Color') }}</label>
                                <input id="color" name="color" type="text" value="{{ old('color', $editingProduct->color ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="Example: Black/White">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="stock_quantity">{{ __('Stock Quantity') }}</label>
                                <input id="stock_quantity" name="stock_quantity" type="number" min="0" value="{{ old('stock_quantity', $editingProduct->stock_quantity ?? 0) }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="0">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="price">{{ __('Price') }}</label>
                                <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $editingProduct->price ?? '') }}" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="99.99">
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-gray-700" for="description">{{ __('Description') }}</label>
                                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border-gray-300 focus:border-gray-900 focus:ring-gray-900" placeholder="Add product notes, materials, or features...">{{ old('description', $editingProduct->description ?? '') }}</textarea>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700">
                                {{ $isEditing ? __('Update Shoe') : __('Save Shoe') }}
                            </button>
                            @if ($isEditing)
                                <a href="{{ route('shoe-products.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                                    {{ __('Cancel edit') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </section>

                <aside class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900">{{ __('Management Tips') }}</h3>
                        <ul class="mt-4 space-y-3 text-sm text-gray-600">
                            <li>• {{ __('Route model binding passes a ShoeProduct model into edit, show, update, and destroy.') }}</li>
                            <li>• {{ __('Use the edit button to load the record directly into the form.') }}</li>
                            <li>• {{ __('Delete actions should always reference the bound product, not a raw ID string.') }}</li>
                        </ul>
                    </div>

                    @if (isset($selectedProduct) && $selectedProduct)
                        <div class="rounded-2xl border border-gray-200 bg-gray-900 p-6 text-white shadow-sm">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.2em] text-gray-300">{{ __('Selected Product') }}</p>
                                    <h3 class="mt-2 text-xl font-semibold">{{ $selectedProduct->name }}</h3>
                                </div>
                                <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-medium">#{{ $selectedProduct->id }}</span>
                            </div>
                            <dl class="mt-5 space-y-3 text-sm text-gray-200">
                                <div class="flex justify-between gap-4"><dt>{{ __('Brand') }}</dt><dd class="font-medium text-white">{{ $selectedProduct->brand }}</dd></div>
                                <div class="flex justify-between gap-4"><dt>{{ __('Category') }}</dt><dd class="font-medium text-white">{{ $selectedProduct->category }}</dd></div>
                                <div class="flex justify-between gap-4"><dt>{{ __('Size') }}</dt><dd class="font-medium text-white">{{ $selectedProduct->size }}</dd></div>
                                <div class="flex justify-between gap-4"><dt>{{ __('Color') }}</dt><dd class="font-medium text-white">{{ $selectedProduct->color }}</dd></div>
                                <div class="flex justify-between gap-4"><dt>{{ __('Stock') }}</dt><dd class="font-medium text-white">{{ $selectedProduct->stock_quantity }}</dd></div>
                                <div class="flex justify-between gap-4"><dt>{{ __('Price') }}</dt><dd class="font-medium text-white">{{ number_format((float) $selectedProduct->price, 2) }}</dd></div>
                            </dl>
                            @if ($selectedProduct->description)
                                <p class="mt-4 text-sm text-gray-300">{{ $selectedProduct->description }}</p>
                            @endif
                        </div>
                    @endif
                </aside>
            </div>

            <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Existing Shoe Products') }}</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Name') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Brand') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Category') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Stock') }}</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Price') }}</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $product->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $product->brand }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $product->category }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ $product->stock_quantity }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">{{ number_format((float) $product->price, 2) }}</td>
                                    <td class="px-6 py-4 text-right text-sm">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('shoe-products.show', $product) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-gray-700 transition hover:bg-gray-50">{{ __('View') }}</a>
                                            <a href="{{ route('shoe-products.edit', $product) }}" class="rounded-lg border border-gray-300 px-3 py-1.5 text-gray-700 transition hover:bg-gray-50">{{ __('Edit') }}</a>
                                            <form action="{{ route('shoe-products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this shoe product?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-red-200 px-3 py-1.5 text-red-700 transition hover:bg-red-50">{{ __('Delete') }}</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-gray-500">
                                        {{ __('No shoe products found yet. Add the first item using the form above.') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
