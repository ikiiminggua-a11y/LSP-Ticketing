@extends('layouts.app')

@section('title', 'Transaction Details - ' . $transaction->transaction_id)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6">
            <h1 class="text-2xl font-bold">Transaction Details</h1>
            <p class="text-green-100 mt-1">Transaction ID: {{ $transaction->transaction_id }}</p>
        </div>

        <!-- Transaction Summary -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Transaction Information -->
                <div>
                    <h3 class="font-semibold mb-3 text-gray-900">Transaction Information</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Transaction ID:</span>
                            <span class="font-medium">{{ $transaction->transaction_id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Amount:</span>
                            <span class="font-semibold text-lg">${{ number_format($transaction->amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Payment Method:</span>
                            <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Status:</span>
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                @if($transaction->status === 'completed') bg-green-100 text-green-800
                                @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Date:</span>
                            <span class="font-medium">{{ $transaction->created_at->format('M j, Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Order Information -->
                <div>
                    <h3 class="font-semibold mb-3 text-gray-900">Order Information</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Order ID:</span>
                            <span class="font-medium">#{{ $transaction->order->id }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Booking Reference:</span>
                            <span class="font-medium">{{ $transaction->order->booking_reference }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Order Status:</span>
                            <span class="inline-flex px-2 py-1 rounded-full text-xs font-medium
                                @if($transaction->order->status === 'confirmed') bg-green-100 text-green-800
                                @elseif($transaction->order->status === 'pending') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($transaction->order->status) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Number of Tickets:</span>
                            <span class="font-medium">{{ $transaction->order->quantity }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Order Date:</span>
                            <span class="font-medium">{{ $transaction->order->created_at->format('M j, Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flight Details -->
            <div class="border-t pt-6">
                <h3 class="font-semibold mb-3 text-gray-900">Flight Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Airline:</p>
                        <p class="font-medium">{{ $transaction->order->ticket->airline }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Flight Number:</p>
                        <p class="font-medium">{{ $transaction->order->ticket->flight_number }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Class:</p>
                        <p class="font-medium">{{ $transaction->order->ticket->class_type }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Route:</p>
                        <p class="font-medium">{{ $transaction->order->ticket->origin }} → {{ $transaction->order->ticket->destination }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Departure:</p>
                        <p class="font-medium">{{ $transaction->order->ticket->departure_time->format('M j, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Arrival:</p>
                        <p class="font-medium">{{ $transaction->order->ticket->arrival_time->format('M j, Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Price Breakdown -->
            <div class="border-t pt-6 mt-6">
                <h3 class="font-semibold mb-3 text-gray-900">Price Breakdown</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Price per ticket:</span>
                            <span>${{ number_format($transaction->order->ticket->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Number of tickets:</span>
                            <span>{{ $transaction->order->quantity }}</span>
                        </div>
                        <div class="border-t pt-2 flex justify-between font-semibold text-lg">
                            <span>Total Amount:</span>
                            <span>${{ number_format($transaction->amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between mt-6 pt-6 border-t">
                <a href="{{ route('transactions.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition-colors font-medium">
                    Back to Transactions
                </a>
                @if($transaction->order->status === 'confirmed')
                    <a href="{{ route('orders.confirmation', $transaction->order->id) }}" class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors font-medium">
                        View Booking Confirmation
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
