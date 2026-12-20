@extends('layouts.app') 
 
@section('title', 'Dashboard') 
 
@section('content') 
    <h3 class="mb-4">Dashboard</h3> 
 
    <div class="row g-3"> 
        <div class="col-md-4"> 
            <x-stat-card title="Total Barang" :value="$totalProducts" /> 
        </div> 
        <div class="col-md-4"> 
            <x-stat-card title="Barang Masuk (bulan ini)" :value="$stockIn" color="success" /> 
        </div> 
        <div class="col-md-4"> 
            <x-stat-card title="Barang Keluar (bulan ini)" :value="$stockOut" color="danger" /> 
        </div> 
        <div class="col-md-4"> 
            <x-stat-card title="Barang Baru (bulan ini)" :value="$stockNew" color="warning" /> 
        </div> 
    </div> 
@endsection 