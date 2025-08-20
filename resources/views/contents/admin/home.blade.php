@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Welcome Card --}}
    <div class="card text-white bg-gradient bg-primary shadow mb-4" style="background-color: #007bff !important;">
        <div class="card-body text-center py-5">
            <h2 class="mb-3">
                <i class="fas fa-store me-2"></i>
                Welcome, <strong>{{ auth()->user()->name }}</strong>
            </h2>
            <p class="lead mb-0">Manage your UMKM easily and efficiently!</p>
        </div>
    </div>

    {{-- Statistics Summary --}}
    <div class="row row-cols-1 row-cols-md-4 g-4 mb-4">
        @php
            $stats = [
                ['icon' => 'fas fa-user-tie', 'label' => 'Registered Sellers', 'value' => $sellerCount, 'color' => 'primary'],
                ['icon' => 'fas fa-user-shield', 'label' => 'Registered Admins', 'value' => $adminCount, 'color' => 'primary'],
                ['icon' => 'fas fa-users', 'label' => 'Registered Customers', 'value' => $customerCount, 'color' => 'primary'],
                ['icon' => 'fas fa-box-open', 'label' => 'Registered Products', 'value' => $productCount, 'color' => 'primary'],
            ];
        @endphp
        @foreach ($stats as $stat)
        <div class="col">
            <div class="card border-0 shadow-sm h-100 bg-light">
                <div class="card-body text-center">
                    <i class="{{ $stat['icon'] }} fa-2x text-{{ $stat['color'] }} mb-3"></i>
                    <h6 class="text-muted">{{ $stat['label'] }}</h6>
                    <h2 class="text-{{ $stat['color'] }}">{{ $stat['value'] }}</h2>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Sales & Purchase Percentage --}}
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="mb-3 text-primary">
                        <i class="fas fa-chart-line me-2"></i>Sales Percentage
                    </h6>
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar bg-primary" style="width: {{ $salesPercentage }}%;" aria-valuenow="{{ $salesPercentage }}">
                            <strong>{{ $salesPercentage }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="mb-3 text-primary">
                        <i class="fas fa-chart-pie me-2"></i>Purchase Percentage
                    </h6>
                    <div class="progress" style="height: 30px;">
                        <div class="progress-bar bg-primary" style="width: {{ $purchasePercentage }}%;" aria-valuenow="{{ $purchasePercentage }}">
                            <strong>{{ $purchasePercentage }}%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Review and Rating --}}
    <div class="row row-cols-1 row-cols-md-2 g-4 mb-4">
        <div class="col">
            <div class="card shadow-sm border-0 bg-light h-100">
                <div class="card-body text-center">
                    <i class="fas fa-star fa-2x text-primary mb-3"></i>
                    <h6 class="text-primary">Number of Reviews</h6>
                    <h2 class="text-primary">{{ $reviewCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card shadow-sm border-0 bg-light h-100">
                <div class="card-body text-center">
                    <i class="fas fa-star-half-alt fa-2x text-primary mb-3"></i>
                    <h6 class="text-primary">Average Rating</h6>
                    <h2 class="text-primary">{{ $averageRating }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
