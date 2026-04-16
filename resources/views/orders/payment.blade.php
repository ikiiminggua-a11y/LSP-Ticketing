@extends('layouts.app')

@section('title', 'Pembayaran - Pesanan #' . $order->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-600 to-green-700 text-white p-6">
            <h1 class="text-2xl font-bold">Lengkapi Pembayaran Anda</h1>
            <p class="text-green-100 mt-1">Referensi Pemesanan: {{ $order->booking_reference }}</p>
        </div>

        <!-- Order Summary -->
        <div class="p-6 border-b">
            <h2 class="text-lg font-semibold mb-4">Ringkasan Pesanan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-medium mb-2">Detail Penerbangan</h3>
                    <div class="space-y-1 text-sm">
                        <p><span class="text-gray-500">Maskapai:</span> {{ $order->ticket->airline }}</p>
                        <p><span class="text-gray-500">Penerbangan:</span> {{ $order->ticket->flight_number }}</p>
                        <p><span class="text-gray-500">Rute:</span> {{ $order->ticket->origin }} → {{ $order->ticket->destination }}</p>
                        <p><span class="text-gray-500">Keberangkatan:</span> {{ $order->ticket->departure_time->format('d M Y H:i') }}</p>
                        <p><span class="text-gray-500">Kelas:</span> {{ $order->ticket->class_type }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-medium mb-2">Detail Pemesanan</h3>
                    <div class="space-y-1 text-sm">
                        <p><span class="text-gray-500">Jumlah tiket:</span> {{ $order->quantity }}</p>
                        <p><span class="text-gray-500">Harga per tiket:</span> {{ format_rupiah($order->ticket->price) }}</p>
                        <p><span class="text-gray-500">Total:</span> <span class="font-semibold text-lg">{{ format_rupiah($order->total_price) }}</span></p>
                        <p><span class="text-gray-500">Status:</span> <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">{{ $order->status }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="p-6">
            <form action="{{ route('orders.processPayment', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Bank Transfer Info - Selalu Tampil -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
                    <div class="flex items-start mb-4">
                        <span class="text-3xl mr-3">🏦</span>
                        <div>
                            <h4 class="font-bold text-blue-900 text-lg">Informasi Rekening Bank</h4>
                            <p class="text-sm text-blue-700 mt-1">Silakan transfer ke rekening berikut:</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border-2 border-blue-300">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Nama Bank</p>
                                <p class="text-lg font-bold text-gray-900">Bank Central Asia (BCA)</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Nomor Rekening</p>
                                <p class="text-lg font-bold text-gray-900 font-mono">1234 5678 9012 3456</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Atas Nama (A/N)</p>
                                <p class="text-lg font-bold text-gray-900">Achmad Rizqi</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold">Total Transfer</p>
                                <p class="text-lg font-bold text-green-600">{{ format_rupiah($order->total_price) }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 bg-yellow-100 border border-yellow-300 rounded-lg p-3">
                        <p class="text-sm text-yellow-800">
                            <span class="font-bold">⚠️ Penting:</span> Pastikan jumlah transfer sesuai dengan total yang tertera (termasuk kode unik jika ada) untuk memudahkan verifikasi.
                        </p>
                    </div>
                </div>

                <!-- Validation Errors -->
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <span class="text-xl mr-3">❌</span>
                        <div>
                            <h4 class="font-semibold text-red-900">Terjadi Kesalahan!</h4>
                            <ul class="text-sm text-red-800 mt-1 list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Warning Box -->
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start">
                        <span class="text-2xl mr-3">⚠️</span>
                        <div>
                            <h4 class="font-semibold text-orange-900">Perhatian!</h4>
                            <p class="text-sm text-orange-800 mt-1">
                                <strong>WAJIB mengupload bukti pembayaran!</strong> 
                                Setelah transfer, upload screenshot/struk bukti transfer. Tanpa bukti, transaksi tidak dapat diproses.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Data Diri yang Sudah Diisi (Read Only) -->
                <div class="mb-6 bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <span class="text-2xl mr-2">👤</span> Data Diri Pemesan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Nama Lengkap:</p>
                            <p class="font-medium">{{ $order->full_name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Nomor Telepon:</p>
                            <p class="font-medium">{{ $order->phone ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Email:</p>
                            <p class="font-medium">{{ $order->email ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">NIK/KTP:</p>
                            <p class="font-medium font-mono">{{ $order->id_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Bank Anda:</p>
                            <p class="font-medium">{{ $order->bank_name ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-500">Nama di Rekening:</p>
                            <p class="font-medium">{{ $order->account_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Kursi yang Dipilih -->
                <div class="mb-6 bg-green-50 rounded-lg p-6 border border-green-200">
                    <h3 class="text-lg font-semibold mb-4 flex items-center text-green-900">
                        <span class="text-2xl mr-2">💺</span> Kursi yang Dipilih
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        @if($order->seats && is_array($order->seats))
                            @foreach($order->seats as $seat)
                                <span class="bg-green-600 text-white px-3 py-2 rounded-lg font-semibold">{{ $seat }}</span>
                            @endforeach
                        @else
                            <span class="text-gray-500">Tidak ada kursi dipilih</span>
                        @endif
                    </div>
                    <p class="text-sm text-green-800 mt-3">
                        Total: {{ $order->quantity }} tiket | {{ count($order->seats ?? []) }} kursi
                    </p>
                </div>

                <!-- Hidden input untuk payment_method (hanya transfer bank) -->
                <input type="hidden" name="payment_method" value="bank_transfer">

                <!-- Informasi Transfer Bank -->
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🏦</span>
                        <div>
                            <h3 class="font-semibold text-blue-900">Metode Pembayaran: Transfer Bank</h3>
                            <p class="text-sm text-blue-700">Silakan transfer ke rekening yang tertera di atas</p>
                        </div>
                    </div>
                </div>

                <!-- Upload Bukti Pembayaran - WAJIB -->
                <div class="mb-6" id="upload-section">
                    <h3 class="text-lg font-semibold mb-4">Upload Bukti Transfer <span class="text-red-600">*</span></h3>
                    <p class="text-sm text-gray-600 mb-3">Upload screenshot atau foto struk bukti transfer bank Anda.</p>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" />
                        </svg>
                        <div class="mt-4">
                            <label for="payment_proof" class="cursor-pointer">
                                <span class="mt-2 block text-sm font-medium text-gray-900">
                                    Klik untuk upload bukti pembayaran
                                </span>
                                <input id="payment_proof" name="payment_proof" type="file" class="sr-only" accept="image/*" onchange="previewFile(this)" required>
                            </label>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF hingga 10MB</p>
                        </div>
                        <div id="preview" class="mt-4 hidden">
                            <img id="preview-image" class="mx-auto h-32 w-32 object-cover rounded-lg" alt="Preview">
                            <p id="preview-name" class="mt-2 text-sm text-gray-600"></p>
                        </div>
                    </div>
                </div>

                <!-- Important Notice -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h4 class="font-medium text-blue-900 mb-2">Informasi Penting</h4>
                    <ul class="text-sm text-blue-800 space-y-1">
                        <li>• Transfer ke rekening <strong>BCA a/n Achmad Rizqi</strong></li>
                        <li>• <strong>WAJIB</strong> upload bukti transfer setelah pembayaran</li>
                        <li>• Pemesanan dikonfirmasi setelah admin verifikasi</li>
                        <li>• Pastikan jumlah transfer sesuai total yang tertera</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between">
                    <a href="{{ route('orders.index') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit" id="submit-btn" class="bg-green-600 text-white px-6 py-3 rounded-md hover:bg-green-700 transition-colors font-medium">
                        Bayar {{ format_rupiah($order->total_price) }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentProofInput = document.getElementById('payment_proof');
    const form = document.querySelector('form');
    const uploadSection = document.getElementById('upload-section');

    // Validasi sebelum submit - wajib upload bukti transfer
    form.addEventListener('submit', function(e) {
        if (!paymentProofInput.files || !paymentProofInput.files[0]) {
            e.preventDefault();
            alert('⚠️ WAJIB upload bukti transfer bank!');
            uploadSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
    });
});

function previewFile(input) {
    const preview = document.getElementById('preview');
    const previewImage = document.getElementById('preview-image');
    const previewName = document.getElementById('preview-name');

    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Check file size (max 10MB)
        if (file.size > 10 * 1024 * 1024) {
            alert('Ukuran file terlalu besar. Maksimal 10MB.');
            input.value = '';
            return;
        }

        // Check file type
        if (!file.type.startsWith('image/')) {
            alert('Hanya file gambar yang diperbolehkan (PNG, JPG, GIF).');
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewName.textContent = file.name;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
    }
}
</script>
@endsection
