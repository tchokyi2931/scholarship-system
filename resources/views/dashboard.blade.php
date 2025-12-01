@extends('layouts.app')

@section('content')

<div class="container">
    <h2 class="mb-4 fw-bold">Dashboard</h2>

    <div class="row">

        <!-- Total Students -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-primary">{{ $totalStudents }}</h4>
                    <p class="text-muted mb-0">Total Students</p>
                </div>
            </div>
        </div>

        <!-- Total Scholarships -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-success">{{ $totalScholarships }}</h4>
                    <p class="text-muted mb-0">Scholarships Available</p>
                </div>
            </div>
        </div>

        <!-- Total Amount -->
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h4 class="fw-bold text-warning">₹ {{ number_format($totalAmount) }}</h4>
                    <p class="text-muted mb-0">Total Scholarship Amount</p>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
