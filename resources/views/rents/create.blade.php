@extends('layouts.app')

@section('content')
<h4>Sewa Kendaraan</h4>

<form method="POST" action="{{ route('rents.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">Pilih Kendaraan</label>
    <select name="vehicle_id" class="form-select">
        <option value="">-- Pilih --</option>
        @foreach($vehicles as $v)
            <option value="{{ $v->id }}">
                {{ $v->serial_number }} ({{ $v->model }})
            </option>
        @endforeach
    </select>
</div>

<div class="alert alert-info">
    Durasi sewa otomatis <strong>1 jam</strong>.  
    Harga ditentukan berdasarkan jenis kendaraan.
</div>

<button class="btn btn-success">Sewa</button>
<a href="{{ route('rents.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
