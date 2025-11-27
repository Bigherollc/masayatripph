@extends('customer.components.layout')

@section('title', 'Masaya Trip - Destinations')
@section('customPageCSS')
    <style>
         .custom-font-h5 {
            font-weight: 500;
            font-size: 16px;
        }
        .custom-font-h6 {
            font-weight: 400;
            font-size: 14px;
        }

        .headerBg {
            position: relative;
            background-image: url('https://wallpaper.forfun.com/fetch/f3/f33575d66100db4c3830ca1f53b1efa5.jpeg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            min-height: 20rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .header-main{
            position: absolute;
            z-index: 2;
            color: white;
        }
        .header-gradient{
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }
        .header-content{
            max-width: 600px;
        }
        .btn-visa{
            background-color: #ffffff;
            transition: background-color 300ms ease 0s;
            
        }
        .btn-visa:hover{
            background: #F614CD;
            color: white;
            border: 0;
        }
        .buttonv1 {
          display: inline-block;
          padding: 12px 24px;
          border-radius: 10px;
          transition: all 0.2s ease-in;
          position: relative;
          overflow: hidden;
          font-size: 16px;
          cursor: pointer;
          color: black;
          z-index: 1;
        }

        .buttonv1:before {
          content: "";
          position: absolute;
          left: 50%;
          transform: translateX(-50%) scaleY(1) scaleX(1.25);
          top: 100%;
          width: 140%;
          height: 180%;
          background-color: rgba(0, 0, 0, 0.05);
          border-radius: 50%;
          display: block;
          transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
          z-index: -1;
        }

        .buttonv1:after {
          content: "";
          position: absolute;
          left: 55%;
          transform: translateX(-50%) scaleY(1) scaleX(1.45);
          top: 180%;
          width: 160%;
          height: 190%;
          background-color: #F614CD;
          border-radius: 50%;
          display: block;
          transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
          z-index: -1;
        }

        .buttonv1:hover {
          color: #ffffff;
          border: 1px solid #F614CD;
        }

        .buttonv1:hover:before {
          top: -35%;
          background-color: #F614CD;
          transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .buttonv1:hover:after {
          top: -45%;
          background-color: #F614CD;
          transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .buttonv2 {
          display: inline-block;
          padding: 12px 24px;
          border: 1px solid #4f4f4f;
          border-radius: 10px;
          transition: all 0.2s ease-in;
          position: relative;
          overflow: hidden;
          font-size: 16px;
          cursor: pointer;
     
          z-index: 1;
        }

        .buttonv2:before {
          content: "";
          position: absolute;
          left: 50%;
          transform: translateX(-50%) scaleY(1) scaleX(1.25);
          top: 100%;
          width: 140%;
          height: 180%;
          background-color: rgba(0, 0, 0, 0.05);
          border-radius: 50%;
          display: block;
          transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
          z-index: -1;
        }

        .buttonv2:after {
          content: "";
          position: absolute;
          left: 55%;
          transform: translateX(-50%) scaleY(1) scaleX(1.45);
          top: 180%;
          width: 160%;
          height: 190%;
          background-color: #17233E; 
          border-radius: 50%;
          display: block;
          transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
          z-index: -1;
        }

        .buttonv2:hover {
          color: #ffffff !important;
          border: 1px solid #17233E; 
        }

        .buttonv2:hover:before {
          top: -35%;
          background-color: #17233E; 
          transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }

        .buttonv2:hover:after {
          top: -45%;
          background-color: #17233E; 
          transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
        }
        .custom-offcanvas {
          width: 100%;
          max-width: 720px; 
        }
        .accordion-button:not(.collapsed) {
          background-color: transparent; 
        }
        .accordion-button:hover, 
        .accordion-button:focus {
          background-color: transparent; 
          box-shadow: none; 
        }
        .accordion-button {
          border: none;
        }



        .download-button {
          position: relative;
          width: 150px;
          height: 40px;
          cursor: pointer;
          display: flex;
          align-items: center;
          border: 1px solid #F614CD;
          background-color: #f355d6;
          overflow: hidden;
        }

        .download-button, .download-button__icon, .download-button__text {
          transition: all 0.3s;
        }

        .download-button .download-button__text {
          transform: translateX(22px);
          color: #fff;
          font-weight: 500;
          font-size: 14px;
        }

        .download-button .download-button__icon {
          position: absolute;
          transform: translateX(109px);
          height: 100%;
          width: 39px;
          background-color: #F614CD;
          display: flex;
          align-items: center;
          justify-content: center;
        }

        .download-button .download-svg {
          width: 20px;
          fill: #fff;
        }

        .download-button:hover {
          background: #F614CD;
        }

        .download-button:hover .download-button__text {
          color: transparent;
        }

        .download-button:hover .download-button__icon {
          width: 148px;
          transform: translateX(0);
        }

        .download-button:active .download-button__icon {
          background-color: #F614CD;
        }

        .download-button:active {
          border: 1px solid #F614CD;
        }

    </style>
@endsection
@section('content')
    <div class="container-fluid bg-dark headerBg ">
       <div class="container header-main">
            <div class="header-content">
                <div class="fs-1 fw-bold lh-1 mb-2">Choose Your Destination for Visa Information</div>
                <p class="mb-4">Select the country you're traveling to and discover the visa requirements, application process, and travel tips tailored to your journey.</p>
                <button class="buttonv2 bg-theme text-white" data-bs-toggle="modal" data-bs-target="#exploreVisa">Explore Visa</button>
            </div>
       </div>
       <div class="header-gradient"></div>
    </div>

    <div class="modal fade" id="exploreVisa" tabindex="-1" aria-labelledby="exploreVisaLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <div class="modal-title fs-5" id="exploreVisaLabel">Select Visa Country</div>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <div class=" mb-2 text-dark custom-font-h5">Asia / Middle East / Ocenia</div>
                <div class="d-flex flex-wrap gap-2 px-1">
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">South Korea</button>
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Japan</button>
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">China</button>
                </div>
              </div>
              <div class="mb-3">
                <div class=" mb-2 text-dark custom-font-h5">Africa</div>
                <div class="d-flex flex-wrap gap-2 px-1">
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">South Africa</button>
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Egypt</button>
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Ethiopia</button>
                </div>
              </div>
              <div class="mb-3">
                <div class=" mb-2 text-dark custom-font-h5">America</div>
                <div class="d-flex flex-wrap gap-2 px-1">
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">USA</button>
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Canada</button>
                </div>
              </div>
              <div class="mb-3">
                <div class=" mb-2 text-dark custom-font-h5">Europe</div>
                <div class="d-flex flex-wrap gap-2 px-1">
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Andorra</button>
                    <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Croatia</button>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
    <div class="modal fade" id="noVisa" tabindex="-1" aria-labelledby="noVisaLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <div class="modal-title fs-5" id="noVisaLabel">No Visa Countries</div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <div class=" mb-2 text-dark custom-font-h5">Asia / Middle East / Ocenia</div>
              <div class="d-flex flex-wrap gap-2 px-1">
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">South Korea</div>
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Japan</div>
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">China</div>
              </div>
            </div>
            <div class="mb-3">
              <div class=" mb-2 text-dark custom-font-h5">Africa</div>
              <div class="d-flex flex-wrap gap-2 px-1">
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">South Africa</div>
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Egypt</div>
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Ethiopia</div>
              </div>
            </div>
            <div class="mb-3">
              <div class=" mb-2 text-dark custom-font-h5">America</div>
              <div class="d-flex flex-wrap gap-2 px-1">
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">USA</div>
                  <div class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Canada</div>
              </div>
            </div>
            <div class="mb-3">
              <div class=" mb-2 text-dark custom-font-h5">Europe</div>
              <div class="d-flex flex-wrap gap-2 px-1">
                  <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Andorra</button>
                  <button class="shadow-sm border rounded-3 px-3 py-1 btn-visa text-capitalize custom-font-h6">Croatia</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


 
    <section class="trending pt-2 pb-5">
        <div class="container">
   
           <div class="border shadow-sm rounded p-3">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                    <div class="fs-4 custom-font-h5 text-dark">VISA INFO</div>
                    <div class="d-flex gap-2">
                        <button class="buttonv1 bg-white border shadow-sm" data-bs-toggle="modal" data-bs-target="#noVisa">No VISA Country</button>
                        <button class="buttonv2 bg-theme text-white border" data-bs-toggle="modal" data-bs-target="#exploreVisa">
                            
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"
                                style="width: 1.5rem" class="px-0">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                            </svg>
                           
                        </button>
                    </div>
                    
                </div>  
           </div>
           <div class="row mt-3">
                {{-- Visa Information --}}
                <div class="col-lg-6">
                    <div class="border shadow-sm rounded h-100">
                        <div class="d-flex flex-column justify-content-center align-items-center w-100 gap-1 p-3">
                          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSpaqCW_Bq-BiAfS23G7BNDgGCGwYdAoH3rEzYx3vnOtLECIgCYRUXWfUUFOe8&s=10" alt="Flag" style="max-width: 8rem;">
                          <a href="" class="fs-3 custom-font-h5 text-dark">Canada</a>
                        </div>
                        <table class="table table-hover mt-2">
                            <tbody class="">
                              <tr>
                                <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Visa Type</td>
                                <td class="border border-end-0 border-start-0 text-end custom-font-h6 px-3">SINGLE</td>
                              </tr>
                              <tr>
                                <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Processing Time</td>
                                <td class="border border-end-0 border-start-0 text-end custom-font-h6 px-3">minimum 15 working days</td>
                              </tr>
                              <tr>
                                <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Visa Fee</td>
                                <td class="border border-end-0 border-start-0 text-end custom-font-h6 px-3">Php 900</td>
                              </tr>
                              <tr>
                                <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Processing Fee (Visa Only)</td>
                                <td class="border border-end-0 border-start-0 text-end custom-font-h6 px-3">Php 1,000</td>
                              </tr>
                              <tr>
                                <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Processing Fee (With Tours)</td>
                                <td class="border border-end-0 border-start-0 text-end custom-font-h6 px-3">Php 500</td>
                              </tr>
                            </tbody>
                        </table>

                        <div class="px-3 pb-1 text-dark custom-font-h5">
                         
                          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                          </svg>
                          
                          Notice
                        </div>
                        <ul class="px-3 pb-3">
                            <li class="custom-font-h6 text-danger">- Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, et!</li>
                            <li class="custom-font-h6 text-danger">- Lorem ipsum dolor sit amet consectetur adipisicing elit. Ut, et!</li>
                        </ul>
                        <div class="d-flex  flex-column flex-md-row gap-2 p-3">
                          <button class="buttonv1 bg-white border w-100 shadow-sm"  type="button" data-bs-toggle="offcanvas" data-bs-target="#requirementsOffCanvas" aria-controls="requirementsOffCanvas">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                            </svg>
                            
                            Requirements
                          </button>

                          <button class="buttonv1 bg-white border w-100 shadow-sm" ype="button" data-bs-toggle="offcanvas" data-bs-target="#applicationFormOffCanvas" aria-controls="applicationFormOffCanvas">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            Application Form
                          </button>
                        </div>
                        <div class="p-3 w-100">
                          <button class="buttonv2 bg-theme border w-100 text-white">Book For Assistant</button>
                        </div>
                    </div>
                </div>

                {{-- Image --}}
                <div class="col-lg-6">
                  <div class="border shadow-sm rounded d-flex justify-content-center p-5" >
                    <img class="img-fluid" src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgB_eH0ZFTIOsZg1iXQ09LYfsyAL8zvRdOyQax6WS-ljaL6fZHtynCj6-yAVp2K_6riwqeXo3rMJd49AgKcliHeFyd7fRt3gmg-1EAWWZNfwd1i9pJy4iRcOW0a4WvCDaj49B2hTKusI4lzmKrui4QOvC8VtTPXedHVOL0sWRcY8bsojqKFwYlNOJ7Vd0s/s620/Screen%20Shot%202023-10-11%20at%206.24.24%20PM.png" alt="flow">
                  </div>
                </div>

                {{-- Frequently Asked Questions --}}
                <div class="col-12 mt-5">
                  <div class="border shadow-sm mt-3 rounded p-3">
                    <div class="my-2 fs-4 custom-font-h5 text-dark">Frequently Asked Questions</div>
                    <div class="trending-topic-main">
                      <!-- tab navs -->
                      <ul class="nav nav-tabs nav-pills nav-fill d-flex gap-2 flex-column flex-lg-row" role="tablist">
                          <li class="nav-item m-0" role="presentation">
                              <button aria-controls="before" aria-selected="false" class="nav-link active custom-font-h6"
                                  data-bs-target="#before" data-bs-toggle="tab" id="before-tab" role="tab"
                                  type="button">Before Application</button>
                          </li>
                          <li class="nav-item m-0" role="presentation">
                              <button aria-controls="during" aria-selected="true" class="nav-link custom-font-h6"
                                  data-bs-target="#during" data-bs-toggle="tab" id="during-tab" role="tab"
                                  type="button">During Application </button>
                          </li>
                          <li class="nav-item m-0" role="presentation">
                              <button aria-controls="others" aria-selected="true" class="nav-link custom-font-h6"
                                  data-bs-target="#others" data-bs-toggle="tab" id="others-tab" role="tab"
                                  type="button">Others</button>
                          </li>
                      </ul>
              
                      <!-- tab contents -->
                      <div class="tab-content" id="faq">
                          <!--  Before Application -->
                          <div aria-labelledby="before-tab" class="tab-pane fade active show" id="before" role="tabpanel">
                              <div class="mt-3">
                                <div class="accordion " id="accordionBeforeApplication">
                                  <div class="accordion-item">
                                    <div class="accordion-header">
                                      <button class="accordion-button text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBeforeApplicationOne" aria-expanded="true" aria-controls="collapseBeforeApplicationOne">
                                        WHAT ARE THE USEFUL TERMS I SHOULD KNOW?
                                      </button>
                                    </div>
                                    <div id="collapseBeforeApplicationOne" class="accordion-collapse collapse show" data-bs-parent="#accordionBeforeApplication">
                                      <div class="accordion-body">
                                        <ul class="d-flex flex-column gap-1">
                                          <p class="custom-font-h6 mb-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Pariatur omnis similique quis dignissimos dicta, illo enim recusandae modi accusamus sunt?</p>
                                          <li class="d-flex gap-1">
                                            <div class="theme" >
                                              <i class="fa fa-check "></i>
                                            </div>
                                            <div class="custom-font-h6">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo, consectetur.
                                            </div>
                                          </li>
                                          
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="accordion-item">
                                    <div class="accordion-header">
                                      <button class="accordion-button collapsed text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDuringApplicationTwo" aria-expanded="false" aria-controls="collapseDuringApplicationTwo">
                                        HOW CAN I SUBMIT MY VISA APPLICATION?
                                      </button>
                                    </div>
                                    <div id="collapseDuringApplicationTwo" class="accordion-collapse collapse" data-bs-parent="#accordionBeforeApplication">
                                      <div class="accordion-body">
                                        <ul class="d-flex flex-column gap-1">
                                          <p class="custom-font-h6 mb-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Pariatur omnis similique quis dignissimos dicta, illo enim recusandae modi accusamus sunt?</p>
                                          <li class="d-flex gap-1">
                                            <div class="theme" >
                                              <i class="fa fa-check "></i>
                                            </div>
                                            <div class="custom-font-h6">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo, consectetur.
                                            </div>
                                          </li>
                                          
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                          </div>
        
                          {{-- During Application --}}
                          <div aria-labelledby="during-tab" class="tab-pane fade" id="during" role="tabpanel">
                              <div class="mt-3">
                                <div class="accordion" id="accordionDuringApplication">
                                  <div class="accordion-item">
                                    <div class="accordion-header">
                                      <button class="accordion-button text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDuringApplicationOne" aria-expanded="true" aria-controls="collapseDuringApplicationOne">
                                          WHAT ELSE SHOULD I BRING WHEN I VISIT YOUR OFFICE TO SUBMIT MY VISA APPLICATION?
                                      </button>
                                    </div>
                                    <div id="collapseDuringApplicationOne" class="accordion-collapse collapse show" data-bs-parent="#accordionDuringApplication">
                                      <div class="accordion-body">
                                        <ul class="d-flex flex-column gap-1">
                                          <p class="custom-font-h6 mb-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Pariatur omnis similique quis dignissimos dicta, illo enim recusandae modi accusamus sunt?</p>
                                          <li class="d-flex gap-1">
                                            <div class="theme" >
                                              <i class="fa fa-check "></i>
                                            </div>
                                            <div class="custom-font-h6">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo, consectetur.
                                            </div>
                                          </li>
                                          
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="accordion-item">
                                    <div class="accordion-header">
                                      <button class="accordion-button collapsed text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDuringApplicationTwo" aria-expanded="false" aria-controls="collapseDuringApplicationTwo">
                                          DO YOU REQUIRE PERSONAL APPEARANCE UPON SUBMISSION OF DOCUMENTS IN YOUR OFFICE?
                                      </button>
                                    </div>
                                    <div id="collapseDuringApplicationTwo" class="accordion-collapse collapse" data-bs-parent="#accordionDuringApplication">
                                      <div class="accordion-body">
                                        <ul class="d-flex flex-column gap-1">
                                          <p class="custom-font-h6 mb-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Pariatur omnis similique quis dignissimos dicta, illo enim recusandae modi accusamus sunt?</p>
                                          <li class="d-flex gap-1">
                                            <div class="theme" >
                                              <i class="fa fa-check "></i>
                                            </div>
                                            <div class="custom-font-h6">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo, consectetur.
                                            </div>
                                          </li>
                                          
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                          </div>
        
                          {{-- Other --}}
                          <div aria-labelledby="others-tab" class="tab-pane fade" id="others" role="tabpanel">
                              <div class="mt-3">
                                <div class="accordion" id="accordionOthersApplication">
                                  <div class="accordion-item">
                                    <div class="accordion-header">
                                      <button class="accordion-button text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOthersApplicationOne" aria-expanded="true" aria-controls="collapseOthersApplicationOne">
                                        WHAT IF MY VISA APPLICATION HAS BEEN DENIED, WHEN CAN I RE-APPLY?
                                      </button>
                                    </div>
                                    <div id="collapseOthersApplicationOne" class="accordion-collapse collapse show" data-bs-parent="#accordionOthersApplication">
                                      <div class="accordion-body">
                                        <ul class="d-flex flex-column gap-1">
                                          <p class="custom-font-h6 mb-2">WHAT IF MY VISA APPLICATION HAS BEEN DENIED, WHEN CAN I RE-APPLY?</p>
                                          <li class="d-flex gap-1">
                                            <div class="theme" >
                                              <i class="fa fa-check "></i>
                                            </div>
                                            <div class="custom-font-h6">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo, consectetur.
                                            </div>
                                          </li>
                                          
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                  <div class="accordion-item">
                                    <div class="accordion-header">
                                      <button class="accordion-button collapsed text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOthersApplicationTwo" aria-expanded="false" aria-controls="collapseOthersApplicationTwo">
                                        HOW CAN I GET MY PASSPORT IN YOUR OFFICE?
                                      </button>
                                    </div>
                                    <div id="collapseOthersApplicationTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOthersApplication">
                                      <div class="accordion-body">
                                        <ul class="d-flex flex-column gap-1">
                                          <p class="custom-font-h6 mb-2">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Pariatur omnis similique quis dignissimos dicta, illo enim recusandae modi accusamus sunt?</p>
                                          <li class="d-flex gap-1">
                                            <div class="theme" >
                                              <i class="fa fa-check "></i>
                                            </div>
                                            <div class="custom-font-h6">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo, consectetur.
                                            </div>
                                          </li>
                                          
                                        </ul>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                          </div>
        
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Important Announcement --}}
                <div class="col-12">
                  <div id="announcement" class="border shadow-sm mt-3 rounded p-3">
                    <div class="my-2 fs-4 custom-font-h5 text-dark">Important Announcement</div>
                    <div class="row">
                      <div class="col-12 border-bottom py-2">
                        <a href="">
                          <div class="custom-font-h6">Jul 12, 2024</div>
                          <div class="text-dark custom-font-h5 text-truncate">Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque ea repellendus enim animi soluta non quibusdam necessitatibus. Illo, repellat praesentium?</div>
                        </a>
                      </div>
                      <div class="col-12 border-bottom py-2">
                        <a href="">
                          <div class="custom-font-h6">Jul 12, 2024</div>
                          <div class="text-dark custom-font-h5 text-truncate">Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque ea repellendus enim animi soluta non quibusdam necessitatibus. Illo, repellat praesentium?</div>
                        </a>
                      </div>
                      <div class="col-12 border-bottom py-2">
                        <a href="">
                          <div class="custom-font-h6">Jul 12, 2024</div>
                          <div class="text-dark custom-font-h5 text-truncate">Lorem ipsum dolor sit amet consectetur adipisicing elit. Doloremque ea repellendus enim animi soluta non quibusdam necessitatibus. Illo, repellat praesentium?</div>
                        </a>
                      </div>
                    </div>
                  </div>
                  
                </div>
           </div>

           
        </div>
    </section>

    {{-- Requirements Offcanvas --}}
    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="requirementsOffCanvas" aria-labelledby="requirementsOffCanvasLabel">
      <div class="offcanvas-header d-flex align-items-center">
        <div class="fs-5 custom-font-h5 text-dark" class="offcanvas-title" id="requirementsOffCanvasLabel">Canda VISA Requirements</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <div class="text-dark custom-font-h5 mb-2">General Requirements</div>
        <div class="border p-2">
          <ol type="1">
            <li class="custom-font-h6">Lorem ipsum dolor sit amet consectetur adipisicing elit. Qui, quae?</li>
            <li class="custom-font-h6">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Vel dolores tenetur laudantium!</li>
            <li class="custom-font-h6">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Corporis, odit. Quod tempora exercitationem adipisci debitis!</li>
          </ol>
        </div>
        <div class="text-dark custom-font-h5 mb-2 mt-3">Special Requirements</div>

        <div class="accordion" id="accordionRequirements">
          <div class="accordion-item">
            <div class="accordion-header">
              <button class="accordion-button text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                For Employees
              </button>
            </div>
            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionRequirements">
              <div class="accordion-body">
                <ul class="d-flex flex-column gap-1">
                  <li class="d-flex gap-1">
                    <div class="theme" >
                      <i class="fa fa-check "></i>
                    </div>
                    <div class="custom-font-h6">
                      Original employment certificate (must include applicant’s position, date hired, compensation, office address, HR landline numbers and e-mail address) office mobile number is not allowed as contact number of the company.
                    </div>
                  </li>
                  <li class="d-flex gap-1">
                    <div class="theme" >
                      <i class="fa fa-check "></i>
                    </div>
                    <div class="custom-font-h6">
                      Copy of PRC /IBP ID (if applicable only)
                    </div>
                  </li>
                  <li class="d-flex gap-1">
                    <div class="theme" >
                      <i class="fa fa-check "></i>
                    </div>
                    <div class="custom-font-h6">
                      Copy of company ID
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <div class="accordion-header">
              <button class="accordion-button collapsed text-dark custom-font-h5" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                For Businessmen
              </button>
            </div>
            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionRequirements">
              <div class="accordion-body">
                <ul class="d-flex flex-column gap-1">
                  <li class="d-flex gap-1">
                    <div class="theme" >
                      <i class="fa fa-check "></i>
                    </div>
                    <div class="custom-font-h6">
                      Copy of business registration from DTI or SEC
                    </div>
                  </li>
                  <li class="d-flex gap-1">
                    <div class="theme" >
                      <i class="fa fa-check "></i>
                    </div>
                    <div class="custom-font-h6">
                      Copy of business permit or mayor’s permit
                    </div>
                  </li>
                  <li class="d-flex gap-1">
                    <div class="theme" >
                      <i class="fa fa-check "></i>
                    </div>
                    <div class="custom-font-h6">
                      Copy of Certificate of Registration (COR)
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    {{-- ApplicationForm OffCanvas --}}
    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="applicationFormOffCanvas" aria-labelledby="applicationFormOffCanvasLabel">
      <div class="offcanvas-header d-flex align-items-center">
        <div class="fs-5 custom-font-h5 text-dark" class="offcanvas-title" id="applicationFormOffCanvasLabel">Canada Application Forms</div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body">
        <div class="text-dark custom-font-h5 mb-2">Download Forms</div>
      
        <table class="table table-hover mt-2">
          <tbody class="border">
            <tr>
              <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Visa Application Form</td>
              <td class="border border-end-0 border-start-0 px-3 d-flex justify-content-end">
                <button class="download-button" type="button">
                  <span class="download-button__text">Download</span>
                  <span class="download-button__icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 35 35" id="bdd05811-e15d-428c-bb53-8661459f9307" data-name="Layer 2" class="download-svg"><path d="M17.5,22.131a1.249,1.249,0,0,1-1.25-1.25V2.187a1.25,1.25,0,0,1,2.5,0V20.881A1.25,1.25,0,0,1,17.5,22.131Z"></path><path d="M17.5,22.693a3.189,3.189,0,0,1-2.262-.936L8.487,15.006a1.249,1.249,0,0,1,1.767-1.767l6.751,6.751a.7.7,0,0,0,.99,0l6.751-6.751a1.25,1.25,0,0,1,1.768,1.767l-6.752,6.751A3.191,3.191,0,0,1,17.5,22.693Z"></path><path d="M31.436,34.063H3.564A3.318,3.318,0,0,1,.25,30.749V22.011a1.25,1.25,0,0,1,2.5,0v8.738a.815.815,0,0,0,.814.814H31.436a.815.815,0,0,0,.814-.814V22.011a1.25,1.25,0,1,1,2.5,0v8.738A3.318,3.318,0,0,1,31.436,34.063Z"></path></svg></span>
                </button>
              </td>
            </tr>
            <tr>
              <td class="border border-end-0 border-start-0 custom-font-h5 px-3">Express Form</td>
              <td class="border border-end-0 border-start-0 px-3 d-flex justify-content-end">
                <button class="download-button" type="button">
                  <span class="download-button__text">Download</span>
                  <span class="download-button__icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 35 35" id="bdd05811-e15d-428c-bb53-8661459f9307" data-name="Layer 2" class="download-svg"><path d="M17.5,22.131a1.249,1.249,0,0,1-1.25-1.25V2.187a1.25,1.25,0,0,1,2.5,0V20.881A1.25,1.25,0,0,1,17.5,22.131Z"></path><path d="M17.5,22.693a3.189,3.189,0,0,1-2.262-.936L8.487,15.006a1.249,1.249,0,0,1,1.767-1.767l6.751,6.751a.7.7,0,0,0,.99,0l6.751-6.751a1.25,1.25,0,0,1,1.768,1.767l-6.752,6.751A3.191,3.191,0,0,1,17.5,22.693Z"></path><path d="M31.436,34.063H3.564A3.318,3.318,0,0,1,.25,30.749V22.011a1.25,1.25,0,0,1,2.5,0v8.738a.815.815,0,0,0,.814.814H31.436a.815.815,0,0,0,.814-.814V22.011a1.25,1.25,0,1,1,2.5,0v8.738A3.318,3.318,0,0,1,31.436,34.063Z"></path></svg></span>
                </button>
              </td>
            </tr>
            <tr>
              <td class="border border-end-0 border-start-0 custom-font-h5 px-3">KVAC Data Privacy Consent Form</td>
              <td class="border border-end-0 border-start-0 px-3 d-flex justify-content-end">
                <button class="download-button" type="button">
                  <span class="download-button__text">Download</span>
                  <span class="download-button__icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 35 35" id="bdd05811-e15d-428c-bb53-8661459f9307" data-name="Layer 2" class="download-svg"><path d="M17.5,22.131a1.249,1.249,0,0,1-1.25-1.25V2.187a1.25,1.25,0,0,1,2.5,0V20.881A1.25,1.25,0,0,1,17.5,22.131Z"></path><path d="M17.5,22.693a3.189,3.189,0,0,1-2.262-.936L8.487,15.006a1.249,1.249,0,0,1,1.767-1.767l6.751,6.751a.7.7,0,0,0,.99,0l6.751-6.751a1.25,1.25,0,0,1,1.768,1.767l-6.752,6.751A3.191,3.191,0,0,1,17.5,22.693Z"></path><path d="M31.436,34.063H3.564A3.318,3.318,0,0,1,.25,30.749V22.011a1.25,1.25,0,0,1,2.5,0v8.738a.815.815,0,0,0,.814.814H31.436a.815.815,0,0,0,.814-.814V22.011a1.25,1.25,0,1,1,2.5,0v8.738A3.318,3.318,0,0,1,31.436,34.063Z"></path></svg></span>
                </button>
              </td>
            </tr>
          </tbody>
        </table>

      
      </div>
    </div>
@endsection
@section('customPageJS')
    <script>
      document.addEventListener("DOMContentLoaded", function() {
       
        const row = document.querySelector('#announcement .row');
        
      
        const colElements = row.querySelectorAll('.col-12');
        
    
        if (colElements.length > 0) {
          colElements[colElements.length - 1].classList.remove('border-bottom');
        }
      });

    </script>
@endsection