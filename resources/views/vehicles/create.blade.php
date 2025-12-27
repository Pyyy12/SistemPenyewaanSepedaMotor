@extends('layouts.app')

@section('content')
<h4>Tambah Vehicle</h4>

<form method="POST" action="{{ route('vehicles.store') }}">
@csrf

<div class="mb-3">
    <label class="form-label">Serial Number</label>
    <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number') }}">
</div>

<div class="mb-3">
    <label class="form-label">Brand</label>
    <input type="text" name="brand" class="form-control" value="{{ old('brand') }}">
</div>

<div class="mb-3">
    <label class="form-label">Model</label>
    <input type="text" name="model" class="form-control" value="{{ old('model') }}">
</div>

<div class="mb-3">
    <label class="form-label">Vehicle Type</label>
    <select name="vehicletype_id" class="form-select">
        <option value="">-- Pilih --</option>
        @foreach($types as $type)
            <option value="{{ $type->id }}">{{ $type->type_name }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
