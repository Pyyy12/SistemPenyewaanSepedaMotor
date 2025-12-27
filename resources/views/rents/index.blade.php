@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Transaksi Sewa</h4>
    <a href="{{ route('rents.create') }}" class="btn btn-primary">+ Sewa Kendaraan</a>
</div>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>Tanggal</th>
    <th>Kendaraan</th>
    <th>Type</th>
    <th>Durasi</th>
    <th>Harga</th>
</tr>
</thead>
<tbody>
@foreach($rents as $r)
<tr>
    <td>{{ $r->order_date }}</td>
    <td>{{ $r->vehicle->serial_number }} ({{ $r->vehicle->model }})</td>
    <td>{{ $r->vehicle->vehicleType->type_name }}</td>
    <td>{{ $r->duration }} jam</td>
    <td>Rp {{ number_format($r->price,0,',','.') }}</td>
</tr>
@endforeach
</tbody>
</table>
@endsection
