@extends('layouts.app')
@section('content_title', 'Dasboard')
@section('content')
    <div class="container-fluid">
        <div class="row">
            {{-- Welcome to POS Sapi Application, <strong class="capitalize"> {{ auth()->user()->name }}</strong> --}}
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-money-check"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Jumlah Sapi</span>
                        <span class="info-box-number">
                            {{ $totalSemua }} ekor
                            {{-- <small>%</small> --}}
                        </span>
                        <a href="{{ route('master-data.mastersapi.index') }}" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-thumbs-up"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">TerBooking</span>
                        <span class="info-box-number">{{ $totalDipesan }} ekor</span>
                        <a href="{{ route('master-data.mastersapi.index', ['status' => 'Booking']) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
            <!-- /.col -->

            <!-- fix for small devices only -->
            <div class="clearfix hidden-md-up"></div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Terjual</span>
                        <span class="info-box-number">{{ $totalTerjual }}</span>
                        <a href="{{ route('master-data.mastersapi.index', ['status' => 'Terjual']) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-store"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Sisa</span>
                        <span class="info-box-number">{{ $totalTersedia }}</span>
                        <a href="{{ route('master-data.mastersapi.index', ['status' => 'Tersedia']) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>

                </div>

            </div>

            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

                    <div class="info-box-content">
                        <span class="info-box-text">Non Aktif</span>
                        <span class="info-box-number">{{ $totalNonAktif }}</span>
                        <a href="{{ route('master-data.mastersapi.index', ['status' => 'NonAktif']) }}"
                            class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>

            {{-- <div class="small-box bg-info">
                <div class="inner">
                    <h3>150</h3>

                    <p>New Orders</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div> --}}

            <!-- /.col -->
        </div>
        <!-- /.row -->

    </div>
    </div>
@endsection
