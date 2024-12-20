@extends('layout')

@section('title', 'UI Settings')

@section('customPageCSS')
    <style>
        .color {
            padding:10px 16px;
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">UI Settings</a></li>
                </ol>
              </div>
            <h4 class="page-title">UI Settings</h4>
          </div><!--end page-title-box-->
        </div><!--end col-->
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">  
                
                <h4 class="header-title mt-0">Hotel UI Settings Details</h4>
                <div class="float-right">
                    @if ($settings)
                        <a href="/settings/{{ Crypt::encryptString($settings['id']) }}" class="btn btn-primary px-4 mt-0 mb-3"><i class="fa fa-edit"></i> Edit Hotel</a>
                    @else
                        <a href="/settings/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="fa fa-edit"></i> Create Hotel</a>
                    @endif
                </div>
                @if ($settings)
                <table class="table table-striped">
                    <tr>
                        <th>Hotel Name</th>
                        <td>{{ $settings['hotel']['hotelName'] }}</td>
                    </tr>
                    <tr>
                        <th>Font Style</th>
                        <td>{{ $settings['fontStyle'] }}<span style="font-family: {{ $settings['fontStyle'] }}"> (Sample Text)</span></td>
                    </tr>
                    <tr>
                        <th>Navigation Bar Color</th>
                        <td style="background-color: {{ $settings['navBarColor'] }}">{{ $settings['navBarColor'] }}</td>
                    </tr>
                    <tr>
                        <th>Tabs Color</th>
                        <td style="background-color: {{ $settings['tabColor'] }}">{{ $settings['tabColor'] }}</td>
                    </tr>
                    <tr>
                        <th>Background Color</th>
                        <td style="background-color: {{ $settings['backgroundColor'] }}">{{ $settings['backgroundColor'] }}</td>
                    </tr>
                    <tr>
                        <th>Background Image</th>
                        @if ($settings['backgroundImage'])
                        <td><img class="responsive" src="{{ Storage::url('public/'.$settings['backgroundImage']) }}" alt="" height="100px" width="100px"></td>
                        @else
                        <td>N/A</td>
                        @endif
                    </tr>
                    <tr>
                        <th>Logo / Branding</th>
                        <td><img class="responsive" src="{{ Storage::url('public/'.$settings['logo']) }}" alt="" height="100px" width="100px"></td>
                    </tr>
                    <tr>
                        <th>Banner</th>
                        <td>
                        @for ($i = 0; $i < count($settings['banner']); $i++)
                            <img class="responsive" src="{{ Storage::url('public/'.$settings['banner'][$i]['banner']) }}" alt="" height="100px">
                        @endfor
                        </td> 
                    </tr>
                </table>
                @else
                <table class="table table-striped">
                    <tr>
                        <th>Hotel Name</th>
                        <td>{{ $hotelName }}</td>
                    </tr>
                    <tr>
                        <th>Font Style</th>
                        <td>None</td>
                    </tr>
                    <tr>
                        <th>Navigation Bar Color</th>
                        <td>None</td>
                    </tr>
                    <tr>
                        <th>Tabs Color</th>
                        <td>None</td>
                    </tr>
                    <tr>
                        <th>Background Color</th>
                        <td>None</td>
                    </tr>
                    <tr>
                        <th>Background Image</th>
                        <td>None</td>
                    </tr>
                    <tr>
                        <th>Logo / Branding</th>
                        <td>None</td>
                    </tr>
                    <tr>
                        <th>Banner</th>
                        <td>None</td>
                    </tr>
                </table> 
                @endif                                       
            </div><!--end card-body--> 
          </div><!--end card--> 
        </div> <!--end col-->                               
      </div><!--end row--> 
    </div>
  </div>
</div>
@endsection
