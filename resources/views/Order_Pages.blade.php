<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Create Order Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-6 text-gray-900 border-b">
                    <h3 class="text-lg font-semibold mb-4">Create New Order</h3>
                </div>
                <form method="POST" action="{{ route('orders.store') }}" class="px-4 py-6">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Products</label>
                            <div id="items-container" class="space-y-3">
                                <div class="item-row flex gap-2">
                                    <select name="items[0][shoe_product_id]" class="flex-1 border-gray-300 rounded-md shadow-sm" required onchange="updatePrice(this)">
                                        <option value="">-- Select Product --</option>
                                        @foreach ($products ?? [] as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                                {{ $product->name }} - {{ $product->brand }} (₱{{ number_format($product->price, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="items[0][quantity]" placeholder="Qty" min="1" class="w-24 border-gray-300 rounded-md shadow-sm" required>
                                    <input type="hidden" name="items[0][unit_price]" class="unit-price" value="">
                                    <button type="button" class="px-3 py-2 bg-red-600 text-white rounded-md remove-item" style="display:none;">Remove</button>
                                </div>
                            </div>
                            <button type="button" onclick="addItemRow()" class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-md">+ Add Product</button>
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex justify-between text-lg font-semibold">
                                <span>Order Total:</span>
                                <span id="order-total">₱0.00</span>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md">Create Order</button>
                            <a href="{{ route('orders.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-md">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- View Order Section -->
            @isset($order)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-6 text-gray-900 border-b">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold">Order #{{ $order->id }}</h3>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">{{ $order->status }}</span>
                    </div>
                </div>
                <div class="px-4 py-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Customer</p>
                            <p class="font-semibold">{{ $order->user->name ?? 'Unknown' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Order Date</p>
                            <p class="font-semibold">{{ $order->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="font-semibold">{{ ucfirst($order->status) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total Amount</p>
                            <p class="font-semibold text-lg">₱{{ number_format($order->total_price, 2) }}</p>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <h4 class="font-semibold mb-3">Order Items</h4>
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Product</th>
                                    <th class="px-4 py-2 text-right">Quantity</th>
                                    <th class="px-4 py-2 text-right">Unit Price</th>
                                    <th class="px-4 py-2 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderItems as $item)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $item->shoeProduct->name }} ({{ $item->shoeProduct->brand }})</td>
                                    <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                                    <td class="px-4 py-2 text-right">₱{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="px-4 py-2 text-right font-semibold">₱{{ number_format($item->line_total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Payments Section -->
                    @if($order->payments)
                    <div class="border-t pt-4">
                        <h4 class="font-semibold mb-3">Payments</h4>
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Date</th>
                                    <th class="px-4 py-2 text-left">Method</th>
                                    <th class="px-4 py-2 text-right">Amount</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($order->payments as $payment)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $payment->created_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-2">{{ $payment->payment_method ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 text-right">₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-2"><span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">{{ ucfirst($payment->status) }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-center text-gray-500">No payments recorded</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @endif

                    <div class="flex gap-2 border-t pt-4">
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this order?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">Delete Order</button>
                        </form>
                        <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md">Back</a>
                    </div>
                </div>
            </div>
            @endisset

            <!-- Orders List Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-6 text-gray-900 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold">All Orders</h3>
                    <a href="{{ route('orders.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-md">Create Order</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Order ID</th>
                                <th class="px-4 py-3 text-left font-semibold">Customer</th>
                                <th class="px-4 py-3 text-center font-semibold">Items</th>
                                <th class="px-4 py-3 text-right font-semibold">Total</th>
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                                <th class="px-4 py-3 text-left font-semibold">Date</th>
                                <th class="px-4 py-3 text-center font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders ?? [] as $orderItem)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold">#{{ $orderItem->id }}</td>
                                <td class="px-4 py-3">{{ $orderItem->user->name ?? 'Unknown' }}</td>
                                <td class="px-4 py-3 text-center">{{ $orderItem->orderItems->count() }}</td>
                                <td class="px-4 py-3 text-right">₱{{ number_format($orderItem->total_price, 2) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs font-semibold rounded
                                        @if($orderItem->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($orderItem->status === 'paid') bg-green-100 text-green-800
                                        @elseif($orderItem->status === 'shipped') bg-blue-100 text-blue-800
                                        @elseif($orderItem->status === 'delivered') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ ucfirst($orderItem->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $orderItem->created_at->format('M d, Y') }}</td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('orders.show', $orderItem) }}" class="text-blue-600 hover:underline">View</a>
                                    <a href="{{ route('orders.edit', $orderItem) }}" class="text-green-600 hover:underline">Edit</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">No orders found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        let itemCount = 1;

        function addItemRow() {
            const container = document.getElementById('items-container');
            const newRow = document.createElement('div');
            newRow.className = 'item-row flex gap-2';
            newRow.innerHTML = `
                <select name="items[${itemCount}][shoe_product_id]" class="flex-1 border-gray-300 rounded-md shadow-sm on-product-change" required onchange="updatePrice(this)">
                    <option value="">-- Select Product --</option>
                    @foreach ($products ?? [] as $product)
                    <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                        {{ $product->name }} - {{ $product->brand }} (₱{{ number_format($product->price, 2) }})
                    </option>
                    @endforeach
                </select>
                <input type="number" name="items[${itemCount}][quantity]" placeholder="Qty" min="1" class="w-24 border-gray-300 rounded-md shadow-sm" onchange="calculateTotal()" required>
                <input type="hidden" name="items[${itemCount}][unit_price]" class="unit-price">
                <button type="button" class="px-3 py-2 bg-red-600 text-white rounded-md remove-item" onclick="removeItemRow(this)">Remove</button>
            `;
            container.appendChild(newRow);
            itemCount++;
        }

        function removeItemRow(button) {
            button.parentElement.remove();
            calculateTotal();
        }

        function updatePrice(select) {
            const row = select.parentElement;
            const price = select.options[select.selectedIndex].dataset.price;
            row.querySelector('.unit-price').value = price;
            calculateTotal();
        }

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const select = row.querySelector('select');
                const quantity = row.querySelector('input[type="number"]').value || 0;
                const price = select.options[select.selectedIndex].dataset.price || 0;
                total += quantity * price;
            });
            document.getElementById('order-total').textContent = '₱' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
    </script>
</x-app-layout>
