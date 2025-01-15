<style>
    .tab{
        margin-right: 40px;
    }
    .tab.active{
        border-bottom: 3px solid #f614cd;
        color: black;
    }
</style>
<div class="customer-information">


      <div class="trending-topic-main">
          <!-- tab navs -->
          <ul class="nav nav-tabs nav-pills nav-fill d-flex gap-2 flex-column flex-lg-row" role="tablist">
              <li class=" m-0" role="presentation">
                  <button aria-controls="{{$booking}}" aria-selected="false" class="tab pb-2 active custom-font-h4" data-bs-target="#{{$booking}}" data-bs-toggle="tab" id="{{$booking}}-tab" role="tab"
                      type="button">Upcoming</button>
              </li>
              <li class="m-0" role="presentation">
                  <button aria-controls="{{$successBooking}}" aria-selected="true" class="tab pb-2 custom-font-h4" data-bs-target="#{{$successBooking}}" data-bs-toggle="tab"
                      id="{{$successBooking}}-tab" role="tab" type="button">Completed </button>
              </li>
              <li class="m-0" role="presentation">
                  <button aria-controls="{{$cancelledBooking}}" aria-selected="true" class="tab pb-2 custom-font-h4" data-bs-target="#{{$cancelledBooking}}" data-bs-toggle="tab"
                      id="{{$cancelledBooking}}-tab" role="tab" type="button">Cancelled </button>
              </li>
          </ul>

          <!-- tab contents -->
          <div class="tab-content" style="margin-top: -34px;" id="postsTabContent1">

              <div aria-labelledby="{{$booking}}-tab" class="tab-pane fade active show" id="{{$booking}}" role="tabpanel">
                  {{ $slotBooking }}
              </div>

              <div aria-labelledby="{{$successBooking}}-tab" class="tab-pane fade" id="{{$successBooking}}" role="tabpanel">
                  {{ $slotSuccess }}
              </div>

              <div aria-labelledby="{{$cancelledBooking}}-tab" class="tab-pane fade" id="{{$cancelledBooking}}" role="tabpanel">
                  {{ $slotCancelled }}
              </div>

          </div>
      </div>

  </div>
