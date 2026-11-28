@extends('layouts.app')

@section('content')

<h2>Record Router Transaction</h2>

@if ($errors->any())
<div style="color: red;">
  @foreach ($errors->all() as $error)
  <p>{{ $error }}</p>
  @endforeach
</div>
@endif

<form action="{{ route('router-transactions.store') }}" method="POST">
  @csrf

  <div>
    <label>Device:</label>

    <select name="device_id" required>
      <option value="">Select Device</option>

      @foreach ($devices as $device)
      <option
        value="{{ $device->id }}"
        {{ old('device_id') == $device->id ? 'selected' : '' }}>
        {{ $device->product->brand }}
        - {{ $device->product->model_name }}

        (Serial: {{ $device->serial_number ?? 'N/A' }},
        MAC: {{ $device->mac_address ?? 'N/A' }})
      </option>
      @endforeach
    </select>
  </div>

  <div>
    <label>Organization:</label>

    <select name="organization_id" required>
      <option value="">Select Organization</option>

      @foreach ($organizations as $organization)
      <option
        value="{{ $organization->id }}"
        {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
        {{ $organization->name }}
      </option>
      @endforeach
    </select>
  </div>

  <div>
    <label>Delivery Date:</label>

    <input
      type="date"
      name="delivery_date"
      value="{{ old('delivery_date', date('Y-m-d')) }}"
      required>
  </div>

  <div>
    <label>Quantity:</label>
    <input type="number" value="1" readonly>
    <small>One transaction records one individually tracked device.</small>
  </div>

  <div>
    <label>Status:</label>
    <input type="text" value="Delivered (Automatic)" readonly>
  </div>

  <div>
    <label>Remarks:</label>

    <textarea name="remarks">{{ old('remarks') }}</textarea>
  </div>

  <button type="submit">Save Transaction</button>

  <a href="{{ route('router-transactions.index') }}">Cancel</a>
</form>

@endsection