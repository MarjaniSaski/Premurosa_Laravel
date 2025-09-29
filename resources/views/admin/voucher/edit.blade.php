@extends('template.header_admin')

@section('content')
<style>
    .error-message {
        color: red;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
</style>

<div class="main-content mt-8 p-6">
    <div class="bg-white p-6 rounded-2xl shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Edit Voucher</h2>
            <a href="{{ route('admin.voucher.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-5 py-2 rounded-lg transition">
                Kembali
            </a>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
            <p>{{ session('success') }}</p>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.voucher.update', $voucher['voucher_code']) }}" id="editVoucherForm">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <!-- Nama Voucher -->
                <div>
                    <label for="voucher_name" class="block text-sm font-medium mb-1">Nama Voucher</label>
                    <input type="text" id="voucher_name" name="voucher_name" value="{{ old('voucher_name', $voucher['voucher_name']) }}" class="w-full border rounded px-3 py-2">
                </div>

                <!-- Kode Voucher -->
                <div>
                    <label for="voucher_code" class="block text-sm font-medium mb-1">Kode Voucher</label>
                    <input type="text" name="voucher_code" value="{{ $voucher['voucher_code'] }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
                </div>

                <!-- Diskon -->
                <div>
                    <label for="discount" class="block text-sm font-medium mb-1">Diskon (%)</label>
                    <input type="number" id="discount" name="discount" value="{{ old('discount', $voucher['discount']) }}" class="w-full border rounded px-3 py-2">
                </div>

                <!-- Poin -->
                <div>
                    <label for="points" class="block text-sm font-medium mb-1">Poin</label>
                    <input type="number" id="points" name="points" value="{{ old('points', $voucher['points']) }}" class="w-full border rounded px-3 py-2">
                </div>

                <!-- Periode Penggunaan -->
                <div>
                    <label for="usage_period" class="block text-sm font-medium mb-1">Periode Penggunaan</label>
                    <input type="datetime-local" id="usage_period" name="usage_period" value="{{ old('usage_period', $voucher['usage_period']) }}" class="w-full border rounded px-3 py-2">
                    <p id="usage_period_error" class="error-message hidden"></p>
                </div>

                <!-- Maksimum Penggunaan -->
                <div>
                    <label for="max_period" class="block text-sm font-medium mb-1">Maksimum Penggunaan</label>
                    <input type="datetime-local" id="max_period" name="max_period" value="{{ old('max_period', $voucher['max_period']) }}" class="w-full border rounded px-3 py-2">
                    <p id="max_period_error" class="error-message hidden"></p>
                </div>

                <!-- Kuota Penggunaan -->
                <div>
                    <label for="usage_quota" class="block text-sm font-medium mb-1">Kuota Penggunaan</label>
                    <input type="number" id="usage_quota" name="usage_quota" value="{{ old('usage_quota', $voucher['usage_quota']) }}" class="w-full border rounded px-3 py-2">
                </div>

                <!-- Harga Maksimum -->
                <div>
                    <label for="max_amount" class="block text-sm font-medium mb-1">Harga Maksimum</label>
                    <input type="number" id="max_amount" name="max_amount" value="{{ old('max_amount', $voucher['max_amount']) }}" class="w-full border rounded px-3 py-2">
                </div>
            </div>

            <div class="flex justify-end mt-6 space-x-4">
                <a href="{{ route('admin.voucher.index') }}" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Cancel</a>
                <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editVoucherForm');
        const usagePeriodInput = document.getElementById('usage_period');
        const maxPeriodInput = document.getElementById('max_period');
        const usagePeriodError = document.getElementById('usage_period_error');
        const maxPeriodError = document.getElementById('max_period_error');

        const now = new Date();
        const localISOTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
        usagePeriodInput.min = localISOTime;

        usagePeriodInput.addEventListener('change', () => {
            maxPeriodInput.min = usagePeriodInput.value;
            if (maxPeriodInput.value && maxPeriodInput.value < usagePeriodInput.value) {
                maxPeriodError.textContent = 'Batas pemakaian tidak boleh kurang dari masa pemakaian';
                maxPeriodError.classList.remove('hidden');
            } else {
                maxPeriodError.classList.add('hidden');
            }
        });

        if (usagePeriodInput.value) {
            maxPeriodInput.min = usagePeriodInput.value;
        }

        form.addEventListener('submit', function(event) {
            let isValid = true;
            usagePeriodError.classList.add('hidden');
            maxPeriodError.classList.add('hidden');

            const usagePeriod = new Date(usagePeriodInput.value);
            const maxPeriod = new Date(maxPeriodInput.value);

            if (usagePeriod < now) {
                usagePeriodError.textContent = 'Periode penggunaan tidak boleh tanggal yang sudah lewat';
                usagePeriodError.classList.remove('hidden');
                isValid = false;
            }

            if (maxPeriod < usagePeriod) {
                maxPeriodError.textContent = 'Batas pemakaian tidak boleh kurang dari masa pemakaian';
                maxPeriodError.classList.remove('hidden');
                isValid = false;
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    });
</script>
@endsection
