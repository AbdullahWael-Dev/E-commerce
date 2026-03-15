@extends('layouts.master')
@section('css')
    <!--- Internal Select2 css-->
    <link href="{{ URL::asset('assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <!---Internal Fileupload css-->
    <link href="{{ URL::asset('assets/plugins/fileuploads/css/fileupload.css') }}" rel="stylesheet" type="text/css" />
    <!---Internal Fancy uploader css-->
    <link href="{{ URL::asset('assets/plugins/fancyuploder/fancy_fileupload.css') }}" rel="stylesheet" />
    <!--Internal Sumoselect css-->
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/sumoselect/sumoselect.css') }}">
    <!--Internal  TelephoneInput css-->
    <link rel="stylesheet" href="{{ URL::asset('assets/plugins/telephoneinput/telephoneinput.css') }}">
@endsection
@section('title')
    Add Products
@endsection
@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 mr-1 my-auto">Setting </h4> <span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    Product</span><span class="text-muted mt-1 tx-13 mr-2 mb-0">/
                    Add Product</span>
            </div>
        </div>
    </div>
    <!-- breadcrumb -->
@endsection
@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>{{ session()->get('Add') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- row -->
    <div class="row">

        <div class="col-lg-12 col-md-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('dashboard.product.store') }}" method="POST" enctype="multipart/form-data"
                        autocomplete="off">
                        {{ csrf_field() }}
                        {{-- 1 --}}

                        <div class="row">
                            <div class="col">
                                <label for="inputName" class="control-label"> Main Title </label>
                                <input type="text" class="form-control" id="inputName" name="mainTitle" required>
                            </div>
                            <div class="col">
                                <label for="inputName2" class="control-label"> Sub Title </label>
                                <input type="text" class="form-control" id="inputName2" name="subTitle" required>
                            </div>

                        </div>
                        <br>
                        {{-- 2 --}}
                        <div class="row">
                            <div class="col">
                                <label for="exampleTextarea">Description</label>
                                <textarea class="form-control" id="exampleTextarea" name="description" rows="3"></textarea>
                            </div>
                        </div>
                        <br>
                        {{-- 3 --}}
                        <div class="row">
                            <div class="col">
                                <label for="inputName4" class="control-label"> Price </label>
                                <input type="number" class="form-control" id="inputName4" name="price" required>
                            </div>
                            <div class="col">
                                <label for="sale_price" class="control-label"> Sale Price </label>
                                <input type="number" class="form-control" id="sale_price" name="sale_price">
                            </div>
                        </div>
                        <br>

                        <div class="row">
                            <div class="col">
                                <label for="inputName3" class="control-label"> Quantity </label>
                                <input type="number" class="form-control" id="inputName3" name="qty" required>
                            </div>
                            <div class="col">
                                <label for="color">Color</label>
                                <input class="form-control" id="color" name="color" type="text" required>
                            </div>
                            <div class="col">
                                <label for="size">Size</label>
                                <input class="form-control" id="size" name="size" type="text">
                            </div>
                        </div>
                        <br>
                        {{-- 4 --}}
                        <div class="row">

                            <div class="col">
                                <label for="inputName" class="control-label">Category</label>
                                <select name="category" class="form-control SlectBox" onclick="console.log($(this).val())"
                                    onchange="console.log('change is firing')">
                                    <!--placeholder-->
                                    <option value="" selected disabled> -- Choose A Category -- </option>
                                    @foreach ($categories as $section)
                                        <option value="{{ $section->id }}"> {{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="col">
                                <label for="inputName" class="control-label">Sub Category</label>
                                <select id="sub_category" name="sub_category" class="form-control">
                                    <option value="" selected disabled> -- Choose A Sub Category -- </option>
                                </select>
                            </div>

                        </div>
                        <br>
                        <h5 class="card-title">Main Image</h5>

                        <div class="col-sm-12 col-md-12">
                            <input type="file" name="image" class="dropify" data-height="70" required />
                        </div><br>
                        <br>
                        <h5 class="card-title">Sub Images</h5>
                        <div class="col-sm-12 col-md-12">
                            <input type="file" id="images" name="sub_images[]" required multiple class="form-control m02"
                                data-height="70" placeholder="Choose images" />
                        </div><br>
                        <div class="col-12">
                            <div class="mt-1 text-center">
                                <div style="" class="images-preview-div"> </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button type="submit" style="margin-top: 10px;" class="btn btn-primary"> Create </button>
                        </div>


                    </form>
                </div>
            </div>
        </div>
    </div>

    </div>

    <!-- row closed -->
    </div>
    <!-- Container closed -->
    </div>
    <!-- main-content closed -->
@endsection
@section('js')
    <!-- Internal Select2 js-->
    <script src="{{ URL::asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <!--Internal Fileuploads js-->
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fileuploads/js/file-upload.js') }}"></script>
    <!--Internal Fancy uploader js-->
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.ui.widget.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.iframe-transport.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/jquery.fancy-fileupload.js') }}"></script>
    <script src="{{ URL::asset('assets/plugins/fancyuploder/fancy-uploader.js') }}"></script>
    <!--Internal  Form-elements js-->
    <script src="{{ URL::asset('assets/js/advanced-form-elements.js') }}"></script>
    <script src="{{ URL::asset('assets/js/select2.js') }}"></script>
    <!--Internal Sumoselect js-->
    <script src="{{ URL::asset('assets/plugins/sumoselect/jquery.sumoselect.js') }}"></script>
    <!--Internal  Datepicker js -->
    <script src="{{ URL::asset('assets/plugins/jquery-ui/ui/widgets/datepicker.js') }}"></script>
    <!--Internal  jquery.maskedinput js -->
    <script src="{{ URL::asset('assets/plugins/jquery.maskedinput/jquery.maskedinput.js') }}"></script>
    <!--Internal  spectrum-colorpicker js -->
    <script src="{{ URL::asset('assets/plugins/spectrum-colorpicker/spectrum.js') }}"></script>
    <!-- Internal form-elements js -->
    <script src="{{ URL::asset('assets/js/form-elements.js') }}"></script>

    <script>
        var date = $('.fc-datepicker').datepicker({
            dateFormat: 'yy-mm-dd'
        }).val();
    </script>

    <script>
        $(document).ready(function() {
            $('select[name="category"]').on('change', function() {
                var SectionId = $(this).val();
                if (SectionId) {
                    $.ajax({
                        url: "{{ URL::to('dashboard/section') }}/" + SectionId,
                        method: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('select[name="sub_category"]').empty();
                            $('select[id="size"]').empty();
                            $.each(data, function(key, value) {
                                $('select[name="sub_category"]').append(
                                    '<option value="' +
                                    key + '">' + value + '</option>');
                            });
                        },
                    });

                } else {
                    console.log('AJAX load did not work');
                }
            });
            $('select[name="sub_category"]').on('click', function() {
                var SubSectionId = $(this).val();
                if (SubSectionId) {
                    $.ajax({
                        url: "{{ URL::to('dashboard/sub_section') }}/" + SubSectionId,
                        method: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('select[id="size"]').empty();
                            $.each(data, function(key, value) {
                                $('select[id="size"]').append(
                                    '<option value="' +
                                    key + '">' + value + '</option>');
                            });
                        },
                    });

                } else {
                    console.log('AJAX load did not work');
                }
            });
            $(function() {
                // Multiple images preview with JavaScript
                var previewImages = function(input, imgPreviewPlaceholder) {
                    if (input.files) {
                        $('div.images-preview-div').empty();
                        var filesAmount = input.files.length;
                        for (i = 0; i < filesAmount; i++) {
                            var reader = new FileReader();
                            reader.onload = function(event) {
                                $($.parseHTML(
                                    '<img style="width: 200px;height: 100px;margin: 0 3px;">'
                                )).attr('src', event.target.result).appendTo(
                                    imgPreviewPlaceholder);
                            }
                            reader.readAsDataURL(input.files[i]);
                        }
                    }
                };
                $('#images').on('change', function() {
                    previewImages(this, 'div.images-preview-div');
                });
            });

        });
    </script>
@endsection
