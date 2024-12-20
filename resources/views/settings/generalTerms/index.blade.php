@extends('layout')
@section('title', 'General Terms and Conditions')
@section('customPageCSS')
@trixassets
<style>
    trix-editor{
        height: 500px;
    }
</style>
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Settings</a></li>
                                    <li class="breadcrumb-item active">General Terms And Conditions</li>
                                </ol>
                            </div>
                            <h4 class="page-title">General Terms And Conditions</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif
                {{-- ENDS HERE --}}
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-header">
                        <h5>General Terms and Condiitions</h5>
                        <small>Write the general terms and conditions.</small>
                      </div>
                      <div class="card-body">
                        <form action="/hotel/generalTermsAndConditions/store" method="POST">
                            @csrf
                            <input type="text" name="title" class="form-control mt-2 mb-2" placeholder="General Terms and Conditions" value="@if($termsAndConditions!=null) {{ $termsAndConditions['title'] }} @else {{ "General Terms and Conditions" }} @endif">
                            @trix(\App\Models\TermsAndConditions::class, 'content')
                            <a href="#" class="btn btn-primary float-left mt-4" style="width: 20%">Back</a>
                            <input type="submit" class="btn btn-success float-right mt-4" style="width: 20%">
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    <script>
        $(document).ready(function(){
            var termsAndConditions = '<?php echo json_encode($termsAndConditions) ?>';
            var content = termsAndConditions == null ? "" : "<?php echo $termsAndConditions['termsAndConditions'] ?>";
            $('.trix-content').val(content)
        })
    </script>
@endsection
