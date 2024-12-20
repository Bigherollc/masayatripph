@extends('layout')
@section('title', 'Hotels')
@section('customPageCSS')
@trixassets
<!-- Place the first <script> tag in your HTML's <head> -->
    {{-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script> --}}

@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item active">List of Hotels</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotels</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h5>Filter Hotel by Property</h5>
                        <small>Select Hotel Property Type then click the filter button to view results.</small>
                      </div>
                      <div class="card-body">
                        <form action="/hotel/generalTermsAndConditions/store" method="POST">
                            @csrf
                            @trix(\App\GeneralTermsAndCondition::class, 'content')
                            <input type="submit">
                        </form>
                          {{-- <form action="/hotel/generalTermsAndConditions/store" method="POST">
                            @csrf
                            <textarea name="test">
                                Welcome to TinyMCE!
                                </textarea>

                                <button type="submit" class="btn btn-success">Submit</button>
                          </form> --}}
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')

    
    <!-- Place the following <script> and <textarea> tags your HTML's <body> -->
    {{-- <script>
        tinymce.init({
        selector: 'textarea',
        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage advtemplate ai mentions tinycomments tableofcontents footnotes mergetags autocorrect typography inlinecss markdown',
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
        tinycomments_mode: 'embedded',
        tinycomments_author: 'Author name',
        mergetags_list: [
            { value: 'First.Name', title: 'First Name' },
            { value: 'Email', title: 'Email' },
        ],
        ai_request: (request, respondWith) => respondWith.string(() => Promise.reject("See docs to implement AI Assistant")),
        });
    </script> --}}
@endsection
