@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Vehicle Types</h4>
    <a href="{{ route('vehicle-types.create') }}" class="btn btn-primary">Tambah</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Type Name</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($types as $type)
        <tr>
            <td>{{ $type->type_name }}</td>
            <td>
                <a href="{{ route('vehicle-types.edit',$type->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('vehicle-types.show',$type->id) }}" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
