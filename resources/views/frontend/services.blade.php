@extends('layouts.frontend')
@php
    $pageTitle = 'Services';
@endphp
@section('page_title')
    {{ $pageTitle }}
@endsection

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/common/css/mc-services.css') }}">
@endsection

@section('style')
    <style type="text/css">
        .dlab-info-has.bg-black{
            background: rgba(0, 0, 0, 0.7) !important;
        }
    </style>
@endsection

@section('content')
    <h1 class="d-none">{{ $pageTitle }}</h1>

    <div class="page-content">

        <!-- Breadcrumb  row -->
        <div class="breadcrumb-row">
            <div class="container d-flex justify-content-end">
                <ul class="list-inline">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li>Services</li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb  row END -->
        <div class='mega' id='mega'></div>
        <div class="sw w" id="sw"></div>
        <div id="app"></div>


    </div>

@endsection

@section('footer-cta')
    @include('partials.frontend.footer-cta')
@endsection

@section('js')
    <script src="{{ asset('assets/common/js/mc-services.js') }}" defer></script>
@endsection

@section('script')
    <script>
        $(document).ready(function (){

        });
    </script>
@endsection
