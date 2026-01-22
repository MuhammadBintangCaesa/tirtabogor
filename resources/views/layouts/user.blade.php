<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tirta Sayaga Bogor</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Favicons -->
  <link href="{{asset('user/images/logo.png')}}" rel="icon">
  <link href="{{asset('user/images/1apple-touch-icon.png')}}" rel="1apple-touch-icon">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Poppins:300,400,500,700" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="{{asset('user/lib/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="{{asset('user/lib/font-awesome/css/font-awesome.min.css')}}" rel="stylesheet">
  <link href="{{asset('user/lib/animate/animate.min.css')}}" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="{{asset('user/css/style.css')}}" rel="stylesheet">

  <style>
    .btn-gradient-booking {
      background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
      color: #fff !important;
      border: none;
      border-radius: 30px;
      padding: 8px 24px;
      font-weight: bold;
      box-shadow: 0 4px 16px rgba(67,233,123,0.15);
      transition: background 0.3s, transform 0.2s, box-shadow 0.2s;
      letter-spacing: 1px;
    }
    .btn-gradient-booking i {
      margin-right: 8px;
    }
    .btn-gradient-booking:hover, .btn-gradient-booking:focus {
      background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
      color: #fff;
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 8px 24px rgba(67,233,123,0.25);
    }
    /* Modal Custom Style */
    .modal-content.booking-modal {
      border-radius: 24px;
      box-shadow: 0 8px 32px rgba(67,233,123,0.15);
      border: none;
    }
    .modal-header.booking-header {
      background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
      color: #fff;
      border-top-left-radius: 24px;
      border-top-right-radius: 24px;
      border-bottom: none;
      padding: 24px 24px 12px 24px;
      align-items: center;
    }
    .modal-header.booking-header .modal-title {
      font-weight: bold;
      font-size: 1.3rem;
      display: flex;
      align-items: center;
    }
    .modal-header.booking-header .modal-title i {
      margin-right: 10px;
      font-size: 1.5rem;
    }
    .modal-body {
      padding: 24px 24px 12px 24px;
    }
    .modal-footer {
      padding: 12px 24px 24px 24px;
      border-top: none;
    }
    .modal-content .form-control {
      border-radius: 16px;
      border: 1.5px solid #43e97b;
      margin-bottom: 16px;
      box-shadow: none;
      transition: border 0.2s;
    }
    .modal-content .form-control:focus {
      border-color: #11998e;
      box-shadow: 0 0 0 2px #38ef7d33;
    }
    .modal-content .btn-primary {
      background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
      border: none;
      border-radius: 20px;
      font-weight: bold;
      padding: 8px 32px;
      transition: background 0.3s, box-shadow 0.2s;
      box-shadow: 0 2px 8px rgba(67,233,123,0.10);
    }
    .modal-content .btn-primary:hover, .modal-content .btn-primary:focus {
      background: linear-gradient(90deg, #11998e 0%, #38ef7d 100%);
      box-shadow: 0 4px 16px rgba(67,233,123,0.18);
    }
    .modal-content .btn-secondary {
      border-radius: 20px;
      padding: 8px 24px;
    }
    .custom-success-toast {
      background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%) !important;
      color: #fff !important;
      border-radius: 18px !important;
      box-shadow: 0 8px 24px 0 rgba(67,233,123,0.18), 0 2px 8px rgba(67,233,123,0.10);
      border: none;
      animation: slideDownFade 0.7s;
      font-size: 1rem;
      z-index: 99999 !important;
      padding: 10px 20px 10px 20px;
      min-width: 220px;
      max-width: 90vw;
      text-align: center;
    }
    .custom-toast-header {
      background: transparent !important;
      border-bottom: none;
      color: #fff;
      font-weight: bold;
      font-size: 1.05rem;
      align-items: center;
      padding-top: 6px;
      padding-bottom: 0;
      border-radius: 18px 18px 0 0;
      justify-content: center;
    }
    .custom-toast-icon {
      color: #fff;
      font-size: 1.5rem;
      margin-right: 10px;
    }
    .custom-toast-close {
      color: #fff !important;
      opacity: 0.8;
      font-size: 1.5rem;
      outline: none;
      transition: opacity 0.2s;
    }
    .custom-toast-close:hover {
      opacity: 1;
    }
    .custom-success-toast .toast-body {
      padding: 6px 4px 10px 4px;
      font-size: 1rem;
      color: #fff;
      font-weight: 500;
    }
    @keyframes slideDownFade {
      0% { opacity: 0; transform: translateY(-30px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .nav-menu {
      display: flex !important;
      align-items: center !important;
      height: 60px;
      gap: 8px;
    }
    .nav-menu > li {
      display: flex;
      align-items: center;
      height: 40px;
      margin: 0 4px;
      padding: 0;
    }
    .nav-menu > li > a.btn, .nav-menu > li > a.btn-gradient-booking, .nav-menu > li > a.btn-outline-light {
      display: flex !important;
      align-items: center !important;
      justify-content: center;
      height: 40px !important;
      min-width: 0;
      margin: 0 !important;
      padding: 6px 18px !important;
      font-size: 1rem !important;
      border-radius: 30px !important;
      box-sizing: border-box;
    }
    .btn-outline-light {
      border: 2px solid #fff !important;
      color: #fff !important;
      background: transparent !important;
      font-weight: bold;
      transition: background 0.3s, color 0.3s;
    }
    .btn-outline-light:hover, .btn-outline-light:focus {
      background: #fff !important;
      color: #43e97b !important;
    }
    @media (max-width: 991px) {
      .nav-menu {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 0;
      }
      .nav-menu > li {
        width: 100%;
        margin: 0;
        height: auto;
      }
      .nav-menu > li > a.btn, .nav-menu > li > a.btn-gradient-booking, .nav-menu > li > a.btn-outline-light {
        width: 100%;
        margin-bottom: 8px !important;
        height: 40px !important;
      }
    }
    .akun-dropdown .dropdown-toggle::after {
      display: none;
    }
    .akun-dropdown-menu {
      margin-top: 8px;
      box-shadow: 0 8px 32px rgba(67,233,123,0.15);
      border: none;
      min-width: 160px;
      padding: 0.5rem 0;
    }
    .akun-dropdown .dropdown-item {
      font-size: 1rem;
      color: #333;
      font-weight: 500;
      transition: background 0.2s, color 0.2s;
      display: flex;
      align-items: center;
    }
    .akun-dropdown .dropdown-item i {
      margin-right: 8px;
      color: #43e97b;
      font-size: 1.1rem;
    }
    .akun-dropdown .dropdown-item:hover {
      background: #e3fcec;
      color: #43e97b;
    }
  </style>

  @yield('header')


</head>

<body>

  @php
        $url = request()->segment(1);
  @endphp

  <!--========================== Header ============================-->
  <header id="header">
    <div class="container">

      <div id="logo" class="pull-left">
        <a href="#hero">
          <img src="{{asset('user/images/logo1.png')}}" style="margin-right:5px"/></img>
          <h2 class="d-inline text-light">Tirta Sayaga</h2>
        </a>
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="{{$url=='home'?'menu-active':''}}"><a href="{{url('home')}}">Home</a></li>
          <li class="{{$url=='blog'?'menu-active':''}}"><a href="{{url('blog')}}">Blog</a></li>
          <li class="{{$url=='destination'?'menu-active':''}}"><a href="{{url('destination')}}">Fasilitas</a></li>
          <li class="{{$url=='contact'?'menu-active':''}}"><a href="{{url('contact')}}">Contact </a></li>
          <li class="{{$url=='galeri'?'menu-active':''}}"><a href="{{url('galeri')}}">Galeri </a></li>
          @guest
            <li class="dropdown akun-dropdown">
              <a href="#" class="btn btn-outline-light dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="display: flex; align-items: center;">
                <i class="fa fa-user"></i> <span style="margin-left: 6px;">Akun</span>
                <i class="fa fa-chevron-down ml-2" style="font-size: 12px;"></i>
              </a>
              <div class="dropdown-menu akun-dropdown-menu" style="border-radius: 15px; border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.1); min-width: 160px;">
                <a class="dropdown-item" href="{{ route('login-tes') }}" style="border-radius: 10px; padding: 10px 15px; transition: all 0.3s ease;">
                  <i class="fa fa-sign-in mr-2"></i>Login
                </a>
                <a class="dropdown-item" href="{{ route('register') }}" style="border-radius: 10px; padding: 10px 15px; transition: all 0.3s ease;">
                  <i class="fa fa-user-plus mr-2"></i>Register
                </a>
              </div>
            </li>
          @else
            @if(auth()->user()->email === 'danyadhi4149@gmail.com')
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="display: flex; align-items: center; padding: 8px 15px; border-radius: 20px; background: rgba(255,255,255,0.1); transition: all 0.3s ease;">
                  <i class="fas fa-user-shield" style="font-size: 20px; margin-right: 10px; color: #fff;"></i>
                  <span style="color: #fff;">{{ Auth::user()->name }}</span>
                  <i class="fa fa-chevron-down ml-2" style="font-size: 12px;"></i>
                </a>
                <div class="dropdown-menu" style="border-radius: 15px; border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.1); padding: 10px;">
                  <a class="dropdown-item" href="{{ route('admin.dashboard') }}" style="border-radius: 10px; padding: 10px 15px; transition: all 0.3s ease;">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                  </a>
                  <a class="dropdown-item" href="{{ route('admin.transactions') }}" style="border-radius: 10px; padding: 10px 15px; transition: all 0.3s ease;">
                    <i class="fas fa-list mr-2"></i>Transaksi
                  </a>
                  <div class="dropdown-divider"></div>
                  <a class="dropdown-item" href="{{ route('logout') }}" style="border-radius: 10px; padding: 10px 15px; transition: all 0.3s ease; color: #dc3545;"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                </div>
              </li>
            @else
              <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="display: flex; align-items: center; padding: 8px 15px; border-radius: 20px; background: rgba(255,255,255,0.1); transition: all 0.3s ease;">
                  <i class="fas fa-user" style="font-size: 20px; margin-right: 10px; color: #fff;"></i>
                  <span style="color: #fff;">{{ Auth::user()->name }}</span>
                  <i class="fa fa-chevron-down ml-2" style="font-size: 12px;"></i>
                </a>
                <div class="dropdown-menu" style="border-radius: 15px; border: none; box-shadow: 0 5px 25px rgba(0,0,0,0.1); padding: 10px;">
                  <a class="dropdown-item" href="{{ route('logout') }}" style="border-radius: 10px; padding: 10px 15px; transition: all 0.3s ease; color: #dc3545;"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt mr-2"></i>Logout
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                  </form>
                </div>
              </li>
            @endif
          @endguest
          <li>
            <a href="#" class="btn btn-gradient-booking pesan-btn" onclick="openBookingModal()">
              <i class="fa fa-ticket"></i> Pesan Sekarang
            </a>
          </li>
        </ul>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->

  <!--========================== Hero Section ============================-->
  <section id="hero">
    <div class="hero-container">
      @yield('hero')
    </div>
  </section>

  <main id="main">

    @yield('content')

  </main>

  <!--==========================
    Footer
  ============================-->
  <footer id="footer">
    <div class="footer-top">
      <div class="container">

      </div>
    </div>

    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong>TirtaSayagabogor</strong>. All Rights Reserved
      </div>
      <!-- <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div> -->
    </div>
  </footer><!-- #footer -->

  <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- Bootstrap 4.6.2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{asset('user/lib/easing/easing.min.js')}}"></script>
  <script src="{{asset('user/lib/wow/wow.min.js')}}"></script>

  <script src="{{asset('user/lib/superfish/superfish.min.js')}}"></script>

  <!-- Contact Form JavaScript File -->
  {{-- <script src="{{asset('user/contactform/contactform.js')}}"></script> --}}

  <!-- Template Main Javascript File -->
  <script src="{{asset('user/js/main.js')}}"></script>

  <!-- Modal Booking -->
  <div class="modal fade" id="bookingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Booking Fasilitas</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="bookingError" style="display:none" class="alert alert-danger"></div>
                <form id="bookingForm" method="POST" action="{{ route('booking.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>NIK</label>
                                <input type="text" name="nik" class="form-control" required pattern="[0-9]{16}" title="NIK harus 16 digit">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>No. Telepon</label>
                                <input type="tel" name="phone" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Jenis Tiket</label>
                                <select id="ticket_type" name="ticket_type" class="form-control" required>
                                    <option value="biasa">Momen Biasa</option>
                                    <option value="high">High Season</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jumlah Dewasa</label>
                                <input type="number" id="adult" name="adult" class="form-control" min="0" value="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jumlah Anak Diatas 3 Tahun</label>
                                <input type="number" id="child" name="child" class="form-control" min="0" value="0" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Jumlah Bayi Dibawah 3 Tahun</label>
                                <input type="number" id="baby" name="baby" class="form-control" min="0" value="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Fasilitas Tambahan</label>
                        <div id="facility-list" class="mt-2">
                            <!-- Facilities will be loaded here -->
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Total Harga</label>
                        <h4 id="total-price">Rp 0</h4>
                        <input type="hidden" name="total_price" id="total-price-input">
                    </div>
                    <button type="submit" class="btn btn-primary">Booking Sekarang</button>
                </form>
            </div>
        </div>
    </div>
  </div>
  <!-- End Modal Booking -->

  <!-- Toast Success -->
  <div aria-live="polite" aria-atomic="true" style="position: fixed; left: 50%; top: 24px; transform: translateX(-50%); min-width: 340px; z-index: 99999; display: flex; justify-content: center; align-items: flex-start;">
    <div class="toast custom-success-toast" id="successToast" data-delay="3500" role="alert" aria-live="assertive" aria-atomic="true" style="display:none;">
      <div class="toast-header custom-toast-header">
        <i class="fa fa-check-circle mr-2 custom-toast-icon"></i>
        <strong class="mr-auto">Sukses</strong>
        <button type="button" class="ml-2 mb-1 close custom-toast-close" data-dismiss="toast" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="toast-body" id="successToastBody">
        Pemesanan berhasil! Silakan cek email Anda untuk instruksi pembayaran.
      </div>
    </div>
  </div>

  <script>
  function openBookingModal() {
    $('#bookingModal').modal('show');
    loadFacilities();
  }

  function loadFacilities() {
    fetch('/api/facilities')
      .then(res => res.json())
      .then(data => {
        let html = '<div class="row">';
        data.forEach((facility, idx) => {
          if(idx > 0 && idx % 2 === 0) html += '</div><div class="row">';
          html += `<div class='col-md-6 mb-2'><div class='custom-control custom-checkbox'>
            <input type='checkbox' class='custom-control-input facility-check' id='facility_${facility.id}' name='facilities[]' value='${facility.id}' data-price='${facility.price}'>
            <label class='custom-control-label' for='facility_${facility.id}'>${facility.title} <span class='badge badge-info'>Rp ${facility.price.toLocaleString()}</span></label>
          </div></div>`;
        });
        html += '</div>';
        document.getElementById('facility-list').innerHTML = html;
        updateTotal();
        document.querySelectorAll('.facility-check').forEach(cb => cb.addEventListener('change', updateTotal));
      })
      .catch(error => {
        console.error('Error loading facilities:', error);
      });
  }

  function updateTotal() {
    let total = 0;
    let adult = parseInt(document.getElementById('adult').value) || 0;
    let child = parseInt(document.getElementById('child').value) || 0;
    let baby = parseInt(document.getElementById('baby').value) || 0;
    let ticketType = document.getElementById('ticket_type').value;
    let hargaDewasa = 15000;
    let hargaAnak = 12000;
    if(ticketType === 'high') {
        hargaDewasa = 15000;
        hargaAnak = 15000;
    }
    total += (hargaDewasa * adult) + (hargaAnak * child);
    // Fasilitas tambahan
    document.querySelectorAll('.facility-check:checked').forEach(cb => {
        total += parseInt(cb.getAttribute('data-price')) || 0;
    });
    document.getElementById('total-price').innerText = 'Rp ' + total.toLocaleString();
    document.getElementById('total-price-input').value = total;
  }

  document.getElementById('adult').addEventListener('input', updateTotal);
  document.getElementById('child').addEventListener('input', updateTotal);
  document.getElementById('baby').addEventListener('input', updateTotal);
  document.getElementById('ticket_type').addEventListener('change', updateTotal);

  function showSuccessToast(message) {
    document.getElementById('successToastBody').innerText = message;
    var $toast = $('#successToast');
    $toast.removeClass('show').addClass('hide');
    $toast.css('display', 'block');
    $toast.toast({ delay: 5000 });
    $toast.toast('show');
    $toast.off('hidden.bs.toast').on('hidden.bs.toast', function () {
      $toast.css('display', 'none');
    });
    setTimeout(function() {
      if (!$toast.hasClass('show')) {
        alert(message);
      }
    }, 700);
  }

  // Add event listener for form submission
  document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const formData = new FormData(form);

    // Add CSRF token to FormData
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    // Disable submit button
    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Memproses...';

    fetch('/booking', {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json'
      }
    })
    .then(response => {
      if (!response.ok) {
        return response.json().then(err => { throw { status: response.status, errors: err.errors }; });
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        document.getElementById('bookingError').style.display = 'none';
        document.getElementById('bookingError').innerHTML = '';
        $('#bookingModal').modal('hide');
        form.reset();
        showSuccessToast(data.message);
      } else {
        document.getElementById('bookingError').style.display = 'block';
        document.getElementById('bookingError').innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';
      }
    })
    .catch(error => {
      console.error('Error:', error);
      if (error.status === 422 && error.errors) {
        let msg = '';
        for (let key in error.errors) {
          msg += '<div>' + error.errors[key][0] + '</div>';
        }
        document.getElementById('bookingError').style.display = 'block';
        document.getElementById('bookingError').innerHTML = msg;
        $('.modal-body').animate({ scrollTop: 0 }, 200);
      } else {
        document.getElementById('bookingError').style.display = 'block';
        document.getElementById('bookingError').innerHTML = 'Terjadi kesalahan. Silakan coba lagi.';
      }
    })
    .finally(() => {
      submitBtn.disabled = false;
      submitBtn.innerHTML = 'Pesan Sekarang';
    });
  });

  $(function() {
    $('#successToast').removeClass('show').addClass('hide');
  });

  // Add date validation
  document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
    if (document.getElementById('end_date').value && document.getElementById('end_date').value < this.value) {
      document.getElementById('end_date').value = this.value;
    }
  });

  // Add NIK validation
  document.getElementById('nik').addEventListener('input', function() {
    if (this.value.length > 16) {
      this.value = this.value.slice(0, 16);
    }
  });
  </script>

</body>
</html>
