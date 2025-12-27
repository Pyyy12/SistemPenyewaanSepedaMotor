@extends('layouts.app')

@section('content')
<h4>Edit Vehicle</h4>

<form method="POST" action="{{ route('vehicles.update',$vehicle->id) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Serial Number</label>
    <input type="text" name="serial_number" class="form-control"
           value="{{ old('serial_number',$vehicle->serial_number) }}">
</div>

<div class="mb-3">
    <label class="form-label">Brand</label>
    <input type="text" name="brand" class="form-control"
           value="{{ old('brand',$vehicle->brand) }}">
</div>

<div class="mb-3">
    <label class="form-label">Model</label>
    <input type="text" name="model" class="form-control"
           value="{{ old('model',$vehicle->model) }}">
</div>

<div class="mb-3">
    <label class="form-label">Vehicle Type</label>
    <select name="vehicletype_id" class="form-select">
        @foreach($types as $type)
        <option value="{{ $type->id }}"
            {{ $vehicle->vehicletype_id == $type->id ? 'selected' : '' }}>
            {{ $type->type_name }}
        </option>
        @endforeach
    </select>
</div>

<button class="btn btn-success">Update</button>
<a href="{{ route('vehicles.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
