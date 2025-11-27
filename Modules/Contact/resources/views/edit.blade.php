@extends('layout')

@section('title', config('app.name') . ' - View Enquiry')

@section('content')
<div class="page-wrapper">
    <div class="page-content-tab">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('contact.index') }}">Contact</a></li>
                                <li class="breadcrumb-item active">View Enquiry</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Contact Enquiry Detail</h4>
                    </div>
                </div>
            </div>

            <!-- Enquiry Card -->
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="mb-4">Enquiry Information</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Name:</label>
                            <div class="form-control-plaintext">{{ $contact->name }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email:</label>
                            <div class="form-control-plaintext">{{ $contact->email }}</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone:</label>
                            <div class="form-control-plaintext">{{ $contact->phone ?: '—' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Subject:</label>
                            <div class="form-control-plaintext">{{ $contact->subject }}</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Message:</label>
                        <div class="border rounded p-3 bg-light">
                            {!! $contact->message !!}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Submitted At:</label>
                        <div class="form-control-plaintext">
                            {{ $contact->created_at->format('d M Y, h:i A') }}
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('contact.index') }}" class="btn btn-secondary">← Back to List</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
