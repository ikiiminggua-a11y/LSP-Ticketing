@extends('layouts.app')

@section('title', 'Transaction History')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Transaction History</h1>

    @forelse($transactions as $transaction)
        <div class="bg-white rounded-lg shadow-md mb-6 overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Transaction {{ $transaction->transaction_id }}</h3>
                        <p class="text-sm text-gray-600">{{ $transaction->order->ticket->airline }} - {{ $transaction->order->ticket->flight_number }}</p>
                        <p class="text-xs text-gray-500 mt-1">Date: {{ $transaction->created_at->format('M j, Y H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-medium
                            @if($transaction->status === 'completed') bg-green-100 text-green-800
                            @elseif($transaction->status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst($transaction->status) }}
                        </span>
                        <p class="text-lg font-bold text-blue-600 mt-2">${{ number_format($transaction->amount, 2) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Payment Method</p>
                        <p class="font-medium">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Booking Reference</p>
                        <p class="font-medium">{{ $transaction->order->booking_reference }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Route</p>
                        <p class="font-medium">{{ $transaction->order->ticket->origin }} → {{ $transaction->order->ticket->destination }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Departure</p>
                        <p class="font-medium">{{ $transaction->order->ticket->departure_time->format('M j, Y') }}</p>
                    </div>
                </div>

                <div class="flex justify-between items-center mt-4 pt-4 border-t">
                    <div class="text-sm text-gray-600">
                        <p>{{ $transaction->order->quantity }} ticket(s) • Order #{{ $transaction->order->id }}</p>
                    </div>
                    <div class="space-x-2">
                        <a href="{{ route('transactions.show', $transaction->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                            View Details
                        </a>
                        @if($transaction->order->status === 'confirmed')
                            <a href="{{ route('orders.confirmation', $transaction->order->id) }}" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors text-sm">
                                View Booking
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-12">
            <div class="text-gray-400 mb-4">
                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No transactions yet</h3>
            <p class="text-gray-500 mb-4">You haven't made any payments yet.</p>
            <a href="{{ route('tickets.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                Book a Flight
            </a>
        </div>
    @endforelse

    <!-- Pagination -->
    @if($transactions->hasPages())
        <div class="mt-8">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
