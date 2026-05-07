<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Payment Management') }}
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

            <!-- Process Payment Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-6 text-gray-900 border-b">
                    <h3 class="text-lg font-semibold mb-4">Process New Payment</h3>
                </div>
                <form method="POST" action="{{ route('payments.store') }}" class="px-4 py-6">
                    @csrf
                    <div class="space-y-4 max-w-md">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Order</label>
                            <select name="order_id" class="w-full border-gray-300 rounded-md shadow-sm" onchange="updateOrderTotal()" required>
                                <option value="">-- Select Order --</option>
                                @foreach ($orders ?? [] as $order)
                                    <option value="{{ $order->id }}" data-total="{{ $order->total_price }}">
                                        Order #{{ $order->id }} - {{ $order->user->name }} - ₱{{ number_format($order->total_price, 2) }} ({{ ucfirst($order->status) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Order Total</label>
                            <input type="text" id="order-total-display" class="w-full border-gray-300 rounded-md shadow-sm bg-gray-100" readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Amount</label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="w-full border-gray-300 rounded-md shadow-sm" required placeholder="0.00">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Status</label>
                            <select name="status" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="failed">Failed</option>
                                <option value="partial">Partial</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                            <select name="payment_method" class="w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="">-- Select Method --</option>
                                <option value="cash">Cash</option>
                                <option value="credit_card">Credit Card</option>
                                <option value="debit_card">Debit Card</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="cheque">Cheque</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Transaction ID (Optional)</label>
                            <input type="text" name="transaction_id" class="w-full border-gray-300 rounded-md shadow-sm" placeholder="e.g., TXN-2024-001">
                        </div>

                        <div class="flex gap-2 pt-2">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-md">Record Payment</button>
                            <a href="{{ route('payments.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-md">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- View Payment Section -->
            @isset($payment)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-6 text-gray-900 border-b">
                    <h3 class="text-lg font-semibold">Payment #{{ $payment->id }}</h3>
                </div>
                <div class="px-4 py-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Order</p>
                            <p class="font-semibold">#{{ $payment->order->id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Customer</p>
                            <p class="font-semibold">{{ $payment->order->user->name ?? 'Unknown' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Amount</p>
                            <p class="font-semibold text-lg">₱{{ number_format($payment->amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">{{ ucfirst($payment->status) }}</span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Method</p>
                            <p class="font-semibold">{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? 'N/A')) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Date</p>
                            <p class="font-semibold">{{ $payment->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    @if($payment->transaction_id)
                    <div class="border-t pt-4">
                        <p class="text-sm text-gray-600">Transaction ID</p>
                        <p class="font-semibold">{{ $payment->transaction_id }}</p>
                    </div>
                    @endif

                    <div class="border-t pt-4">
                        <h4 class="font-semibold mb-3">Related Order Items</h4>
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Product</th>
                                    <th class="px-4 py-2 text-right">Qty</th>
                                    <th class="px-4 py-2 text-right">Price</th>
                                    <th class="px-4 py-2 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payment->order->orderItems as $item)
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

                    <div class="border-t pt-4">
                        <p class="text-sm text-gray-600 mb-1">Order Total:</p>
                        <p class="text-2xl font-bold">₱{{ number_format($payment->order->total_price, 2) }}</p>
                    </div>

                    <div class="flex gap-2 border-t pt-4">
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this payment record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">Delete Payment</button>
                        </form>
                        <a href="{{ route('payments.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md">Back</a>
                    </div>
                </div>
            </div>
            @endisset

            <!-- Payments List / Summary Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="px-4 py-6 text-gray-900 border-b flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Payment History & Transactions</h3>
                    <a href="{{ route('payments.create') }}" class="px-4 py-2 bg-green-600 text-white rounded-md">New Payment</a>
                </div>

                <!-- Summary Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 px-4 py-6 border-b bg-gray-50">
                    <div>
                        <p class="text-sm text-gray-600">Total Transactions</p>
                        <p class="text-2xl font-bold">{{ $payments->count() ?? 0 }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Paid</p>
                        <p class="text-2xl font-bold">₱{{ number_format($payments->where('status', 'paid')->sum('amount') ?? 0, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Pending Amount</p>
                        <p class="text-2xl font-bold text-yellow-600">₱{{ number_format(($payments->where('status', 'pending')->sum('amount') ?? 0) + ($payments->where('status', 'partial')->sum('amount') ?? 0), 2) }}</p>
                    </div>
                </div>

                <!-- Transactions Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Payment ID</th>
                                <th class="px-4 py-3 text-left font-semibold">Order</th>
                                <th class="px-4 py-3 text-left font-semibold">Customer</th>
                                <th class="px-4 py-3 text-right font-semibold">Amount</th>
                                <th class="px-4 py-3 text-left font-semibold">Method</th>
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                                <th class="px-4 py-3 text-left font-semibold">Date</th>
                                <th class="px-4 py-3 text-center font-semibold">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments ?? [] as $paymentItem)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-4 py-3 font-semibold">#{{ $paymentItem->id }}</td>
                                <td class="px-4 py-3">#{{ $paymentItem->order->id }}</td>
                                <td class="px-4 py-3">{{ $paymentItem->order->user->name ?? 'Unknown' }}</td>
                                <td class="px-4 py-3 text-right font-semibold">₱{{ number_format($paymentItem->amount, 2) }}</td>
                                <td class="px-4 py-3">{{ ucfirst(str_replace('_', ' ', $paymentItem->payment_method ?? 'N/A')) }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs font-semibold rounded
                                        @if($paymentItem->status === 'paid') bg-green-100 text-green-800
                                        @elseif($paymentItem->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($paymentItem->status === 'partial') bg-blue-100 text-blue-800
                                        @elseif($paymentItem->status === 'failed') bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($paymentItem->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm">{{ $paymentItem->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-4 py-3 text-center space-x-2">
                                    <a href="{{ route('payments.show', $paymentItem) }}" class="text-blue-600 hover:underline">View</a>
                                    <a href="{{ route('payments.edit', $paymentItem) }}" class="text-green-600 hover:underline">Edit</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-4 py-6 text-center text-gray-500">No payments recorded yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateOrderTotal() {
            const select = document.querySelector('select[name="order_id"]');
            const total = select.options[select.selectedIndex].dataset.total;
            document.getElementById('order-total-display').value = '₱' + parseFloat(total).toFixed(2);
        }
    </script>
</x-app-layout>
