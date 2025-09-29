@extends('template.header_admin')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
    }

    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .main-content {
        flex: 1;
        overflow-y: auto;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .popup-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1100;
        visibility: hidden;
        opacity: 0;
        transition: visibility 0.2s, opacity 0.2s;
    }

    .popup-container.active {
        visibility: visible;
        opacity: 1;
    }

    .popup {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px;
        width: 500px;
        max-width: 90%;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .error-message {
        color: red;
        font-size: 0.8rem;
        margin-top: 0.25rem;
    }
</style>

<div class="main-content mt-8 p-6">
    <div class="mt-4 flex-1 overflow-y-auto">
        <div class="bg-white p-6 rounded-2xl shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Daftar Voucher</h2>
                <button onclick="showPopupAddVoucher()" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                    <i class="fa-solid fa-plus"></i> + Tambahkan Voucher Baru
                </button>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-purple-100">
                        <tr>
                            <th class="px-6 py-3 text-center">Nama Voucher</th>
                            <th class="px-6 py-3 text-center">Kode Voucher</th>
                            <th class="px-6 py-3 text-center">Diskon</th>
                            <th class="px-6 py-3 text-center">Poin</th>
                            <th class="px-6 py-3 text-center">Masa Pemakaian</th>
                            <th class="px-6 py-3 text-center">Batas Pemakaian</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="voucher-table-body">
                        @foreach($vouchers as $voucher)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-3 text-center">{{ $voucher->voucher_name }}</td>
                                <td class="px-6 py-3 text-center">{{ $voucher->voucher_code }}</td>
                                <td class="px-6 py-3 text-center">{{ $voucher->discount }}%</td>
                                <td class="px-6 py-3 text-center">{{ $voucher->points }}</td>
                                <td class="px-6 py-3 text-center">{{ $voucher->usage_period }}</td>
                                <td class="px-6 py-3 text-center">{{ $voucher->max_period }}</td>
                                <td>
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('admin.voucher.edit', $voucher->voucher_code) }}">
                                            <button class="flex justify-center items-center px-2 py-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 20h9" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 3.5a2.121 2.121 0 013 0l1.5 1.5a2.121 2.121 0 010 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                </svg>
                                            </button>
                                        </a>
                                        <form action="{{ route('admin.voucher.destroy', $voucher->voucher_code) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex justify-center items-center px-2 py-1"
                                                    onclick="return confirm('Yakin akan menghapus data?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-2 14H7l-2-14m4-4h8a2 2 0 012 2v1H6V5a2 2 0 012-2z" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Pop-Up Add Voucher -->
<div id="popup-add-voucher" class="popup-container">
    <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-2xl">
        <h2 class="text-lg font-bold mb-4">Tambah Voucher</h2>
        <form method="POST" action="{{ route('admin.voucher.store') }}" id="voucherForm">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                @foreach ([
                    'voucher_name' => 'Nama Voucher',
                    'voucher_code' => 'Kode Voucher',
                    'discount' => 'Diskon (%)',
                    'points' => 'Poin',
                ] as $name => $label)
                    <div>
                        <label class="block text-sm font-medium mb-1">{{ $label }}</label>
                        <input 
                            type="{{ in_array($name, ['discount', 'points']) ? 'number' : 'text' }}" 
                            name="{{ $name }}" 
                            placeholder="Tambah {{ strtolower($label) }}" 
                            class="w-full border rounded px-3 py-2"
                            value="{{ old($name) }}">
                        @error($name)
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach

                <div>
                    <label class="block text-sm font-medium mb-1">Periode Penggunaan</label>
                    <input 
                        type="datetime-local" 
                        name="usage_period" 
                        id="usage_period"
                        class="w-full border rounded px-3 py-2"
                        value="{{ old('usage_period') }}">
                    @error('usage_period')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                    <p id="usage_period_error" class="error-message hidden"></p>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Maksimum Penggunaan</label>
                    <input 
                        type="datetime-local" 
                        name="max_period" 
                        id="max_period"
                        class="w-full border rounded px-3 py-2"
                        value="{{ old('max_period') }}">
                    @error('max_period')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                    <p id="max_period_error" class="error-message hidden"></p>
                </div>

                @foreach ([
                    'usage_quota' => 'Kuota Penggunaan',
                    'max_amount' => 'Harga Maksimum'
                ] as $name => $label)
                    <div>
                        <label class="block text-sm font-medium mb-1">{{ $label }}</label>
                        <input 
                            type="number" 
                            name="{{ $name }}" 
                            placeholder="Tambah {{ strtolower($label) }}" 
                            class="w-full border rounded px-3 py-2"
                            value="{{ old($name) }}">
                        @error($name)
                            <p class="error-message">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
            <div class="flex justify-end mt-6 space-x-4">
                <button type="button" onclick="hidePopupAddVoucher()" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showPopupAddVoucher() {
        document.getElementById('popup-add-voucher').classList.add('active');
        setMinDates();
    }

    function hidePopupAddVoucher() {
        document.getElementById('popup-add-voucher').classList.remove('active');
    }

    function setMinDates() {
        const now = new Date();
        const localISOTime = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
        document.getElementById('usage_period').min = localISOTime;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('voucherForm');
        const usagePeriodInput = document.getElementById('usage_period');
        const maxPeriodInput = document.getElementById('max_period');
        const usagePeriodError = document.getElementById('usage_period_error');
        const maxPeriodError = document.getElementById('max_period_error');

        setMinDates();

        usagePeriodInput.addEventListener('change', function () {
            maxPeriodInput.min = usagePeriodInput.value;
            if (maxPeriodInput.value && maxPeriodInput.value < usagePeriodInput.value) {
                maxPeriodError.textContent = 'Batas pemakaian tidak boleh kurang dari masa pemakaian';
                maxPeriodError.classList.remove('hidden');
            } else {
                maxPeriodError.classList.add('hidden');
            }
        });

        form.addEventListener('submit', function (event) {
            let isValid = true;
            const now = new Date();
            const usagePeriod = new Date(usagePeriodInput.value);
            const maxPeriod = new Date(maxPeriodInput.value);

            usagePeriodError.classList.add('hidden');
            maxPeriodError.classList.add('hidden');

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

    window.onload = hidePopupAddVoucher;
</script>
@endsection
