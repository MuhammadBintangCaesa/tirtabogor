@if ($destination != null)


  <div class="wow fadeInUp mr-lg-4">
    <div class="row justify-content-left">
      <div class="section-header mt-3">
        <div class="col-12">
          <div class="mb-3">
            <div class="text-dark" style="font-size: 40px; letter-spacing: .5px; line-height: 1.3;">
              {{$destination->title}}
            </div>
            <div class="mt-1">
              <small class="font-italic">Created At : {{date('d M Y', strtotime($destination->created_at))}} |</small>
            </div>
          </div>
          <img src="{{asset('destinations_image/'.$destination->image)}}" alt="" width="100%">
          <p class="mb-3 content text-justify">
            {!! $destination->content !!}
          </p>
        </div>
      </div>
    </div>
    <div class="text-center mt-4">
      <button class="btn btn-gradient-booking btn-lg shadow" style="background: linear-gradient(90deg,#1e90ff,#00bfae);color:#fff;font-size:1.2em;border-radius:30px;padding:12px 36px;box-shadow:0 4px 16px #1e90ff33;" onclick="openBookingModal()">
        <i class="fa fa-ticket"></i> Pesan Sekarang
      </button>
    </div>
  </div>

@else
  <style>
    .page {
        color: #636b6f;
        font-family: 'Nunito', sans-serif;
        font-weight: 100;
        height: 100vh;
    }

  </style>
  <div class="full-height bg-white mt-5 d-flex align-items-center justify-content-center" style="height: 10vh;">
    <div class="code font-weight-bold text-center" style="border-right: 3px solid; font-size: 60px; padding: 0 15px 0 15px;">
      404
    </div>
    <div class="text-center" style="padding: 10px; font-size: 46px;">
      Not Found
    </div>
  </div>
@endif
