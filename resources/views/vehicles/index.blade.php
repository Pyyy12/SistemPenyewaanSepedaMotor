@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Master Vehicles</h4>
    <a href="{{ route('vehicles.create') }}" class="btn btn-primary">+ Tambah Vehicle</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Serial</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Type</th>
            <th width="160">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vehicles as $v)
        <tr>
            <td>{{ $v->serial_number }}</td>
            <td>{{ $v->brand }}</td>
            <td>{{ $v->model }}</td>
            <td>{{ $v->vehicleType->type_name }}</td>
            <td>
                <a href="{{ route('vehicles.edit',$v->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('vehicles.show',$v->id) }}" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
