@extends('layouts.vendor.vendor')

@section('title', 'Buat Invoice')

@section('content')
<div class="container py-4">
    <h2>➕ Buat Invoice Baru</h2>

    <form action="{{ route('vendor.invoice.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="purchase_order_id" class="form-label"><strong>Pilih Purchase Order:</strong></label>
            <select name="purchase_order_id" id="purchase_order_id" class="form-select" required>
                <option value="">-- Pilih PO --</option>
                @foreach($purchaseOrders as $po)
                    <option value="{{ $po->id }}">
                        {{ $po->kode_po }} - {{ $po->penawaran->vendor->company_name ?? '-' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="total" class="form-label"><strong>Total Invoice (Rp):</strong></label>
            <input type="number" name="total" class="form-control" required placeholder="Contoh: 50000000" step="1000" min="1000">
        </div>

        <button type="submit" class="btn-action btn-success">Simpan Invoice</button>
        <a href="{{ route('vendor.invoice.index') }}" class="btn btn-secondary">
        ← Kembali
    </a>

    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('invoice_success'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({
            title: '✅ Invoice Berhasil!',
            text: 'Invoice telah berhasil dibuat.',
            icon: 'success',
            confirmButtonText: 'OK',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('vendor.invoice.index') }}";
            }
        });
    });
</script>
@endif
@endpush
