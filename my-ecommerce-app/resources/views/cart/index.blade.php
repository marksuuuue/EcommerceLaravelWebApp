<x-guest-layout>
    <div class="container mx-auto px-4 py-8">

        <h1 class="text-3xl font-bold mb-6">Your Shopping Cart</h1>

        @if (session('success'))
            <div class="p-4 mb-4 bg-green-100 text-green-700">{{ session('success') }}</div>
        @endif
        
        @if (session('error'))
            <div class="p-4 mb-4 bg-red-100 text-red-700">{{ session('error') }}</div>
        @endif

        @if ($items->count() > 0)
            <table class="min-w-full bg-white shadow rounded overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-left">Price</th>
                        <th class="px-4 py-3 text-left">Qty</th>
                        <th class="px-4 py-3 text-left">Subtotal</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($items as $item)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $item->name }}</td>
                            <td class="px-4 py-3">${{ number_format($item->price, 2) }}</td>
                            <td class="px-4 py-3">{{ $item->quantity }}</td>
                            <td class="px-4 py-3">
                                ${{ number_format($item->price * $item->quantity, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800">Remove</button>
                                </form>
                                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear the entire cart?');" class="mt-4">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-gray-600 hover:text-red-600">Clear Cart</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    <tr class="font-bold bg-gray-50">
                        <td colspan="3" class="px-4 py-3 text-right">Total</td>
                        <td class="px-4 py-3">${{ Cart::getTotal() }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4 flex justify-between">
                <form action="{{ route('cart.clear') }}" method="POST"
                      onsubmit="return confirm('Clear entire cart?')">
                    @csrf
                    @method('DELETE')
                    <button class="text-gray-600 hover:text-red-600 text-sm">Clear Cart</button>
                </form>
            </div>
        @else
            <p class="text-center text-gray-500">Your cart is empty.</p>
        @endif
    </div>
</x-guest-layout>