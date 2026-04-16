@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Search Results</h1>
    
    <div class="mb-6">
        <p class="text-gray-600">Found {{ $tickets->total() }} flights</p>
    </div>

    <!-- Flight Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($tickets as $ticket)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $ticket->airline }}</h3>
                            <p class="text-sm text-gray-600">{{ $ticket->flight_number }}</p>
                        </div>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ $ticket->class_type }}</span>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xs text-gray-500">From</p>
                                <p class="font-medium">{{ $ticket->origin }}</p>
                            </div>
                            <div class="text-center">
                                <p class="text-xs text-gray-500">To</p>
                                <p class="font-medium">{{ $ticket->destination }}</p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <p class="text-xs text-gray-500">Departure</p>
                                <p>{{ $ticket->departure_time->format('M j, H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Arrival</p>
                                <p>{{ $ticket->arrival_time->format('M j, H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center pt-3 border-t">
                            <div>
                                <p class="text-2xl font-bold text-blue-600">${{ number_format($ticket->price, 2) }}</p>
                                <p class="text-xs text-gray-500">{{ $ticket->available_seats }} seats left</p>
                            </div>
                            <a href="{{ route('tickets.show', $ticket->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No flights available matching your criteria.</p>
                <a href="{{ route('tickets.index') }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    View All Flights
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($tickets->hasPages())
        <div class="mt-8">
            {{ $tickets->links() }}
        </div>
    @endif
</div>
@endsection
