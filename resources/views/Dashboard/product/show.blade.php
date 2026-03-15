@extends('layouts.master')
@section('css')
    <!-- Internal Data table css -->
    <link href="{{ URL::asset('assets/plugins/datatable/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/buttons.bootstrap4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.bootstrap4.min.css') }}" rel="stylesheet" />
    <link href="{{ URL::asset('assets/plugins/datatable/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/datatable/css/responsive.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <!--Internal  Nice-select css  -->
    <link href="{{ URL::asset('assets/plugins/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet" />
@endsection
@section('title')
    Products
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 mr-1 my-auto">Setting </h4> <span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    Show {{ $product->mainTitle }}</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    <!-- row -->
    <div class="row row-sm">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-body h-100">
                    <div class="row row-sm ">
                        <div class="col-xl-5 col-lg-12 col-md-12">
                            <div class="preview-pic tab-content">
                                <div class="tab-pane active" id="pic-1"><img
                                        src="{{ URL::asset('uploads/product_images/' . $product->image) }}" alt="image"
                                        style="height: 375px;" /></div>
                            </div>
                        </div>
                        <div class="details col-xl-7 col-lg-12 col-md-12 mt-4 mt-xl-0">
                            <h4 class="product-title mb-1"> {{ $product->mainTitle }} {{ $product->color }}</h4>
                            <p class="text-muted tx-13 mb-1">{{ $product->subTitle }}</p>
                            <div class="rating mb-1">
                                <div class="stars">
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star checked"></span>
                                    <span class="fa fa-star text-muted"></span>
                                    <span class="fa fa-star text-muted"></span>
                                </div>
                                <span class="review-no">41 reviews</span>
                            </div>
                            <h6 class="price">current price: <span
                                    class="h3 ml-2">${{ $product->price }}</span></h6>
                            <p class="product-description">{!! $product->description !!}.</p>
                            <p class="vote"><strong>91%</strong> of buyers enjoyed this product! <strong>(87
                                    votes)</strong></p>
                            <div class="sizes d-flex">sizes:
                                @php
                                    $sizes = explode(',', $product->size);
                                @endphp
                                @foreach ($sizes as $size)
                                    <span class="size d-flex" data-toggle="tooltip"><label class="rdiobox mb-0"><input
                                                name="rdio" type="radio">
                                            <span>{{ $size }}</span></label></span>
                                @endforeach
                            </div>
                            <div class="d-flex  mt-2">
                                <div class="mt-2 product-title">Quantity:</div>
                                <div class="d-flex ml-2">
                                    <ul class=" mb-0 qunatity-list">
                                        <li>
                                            <div class="form-group">
                                                <input type="text" class="form-control" style="width: 45px;" value="{{ $product->qty }}" readonly>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            {{-- <div class="d-flex  mt-2">
                                <div class="mt-2 product-title">Color:</div>
                                <div class="d-flex ml-2">
                                    <ul class=" mb-0 qunatity-list">
                                        <li>
                                            <div class="form-group">
                                                <div class="product-color">{{ $product->color }}</div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <hr>
                    <div class="row row-sm">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            @if (count($product->images) > 0)
                                <p>Sub Images:</p>
                                @foreach ($product->images as $key => $img)
                                    <img alt="{{ $key }}" class="img-thumbnail wd-100p wd-sm-200"
                                        style="height: 150px;margin:1px 50px 0 0;"
                                        src="{{ asset('uploads/product_images/sub_images/' . $img->image) }}">
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /row -->
@endsection
@section('js')
    <!-- Internal Select2.min js -->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ URL::asset('assets/js/select2.js') }}"></script>
    <!-- Internal Nice-select js-->
    <script src="{{ URL::asset('assets/plugins/jquery-nice-select/js/jquery.nice-select.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/jquery-nice-select/js/nice-select.js') }}"></script>
@endsection
