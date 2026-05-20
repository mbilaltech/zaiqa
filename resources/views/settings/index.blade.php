@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Restaurant Name</label>
                            <input type="text" class="form-control" name="restaurant_name" value="{{ $settings['restaurant_name'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone" value="{{ $settings['phone'] }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="2" required>{{ $settings['address'] }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tax Percentage (%)</label>
                            <input type="number" step="0.01" class="form-control" name="tax_percentage" value="{{ $settings['tax_percentage'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Currency Symbol</label>
                            <input type="text" class="form-control" name="currency_symbol" value="{{ $settings['currency_symbol'] }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Receipt Footer Text</label>
                            <textarea class="form-control" name="receipt_footer" rows="2">{{ $settings['receipt_footer'] }}</textarea>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-primary btn-large px-5">Save Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
