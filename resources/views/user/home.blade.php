@extends('layouts.user')

@section('header')
    <style>
        .full-img {
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            height: 180px;
            
        }
        #hero{
            background: url('{{asset('user/images/bg1.jpeg')}}') center;
            background-repeat: no-repeat;
            width:100%;
            background-size:cover;
        }
        .image-center{
          display: block;
          margin-left: 6.5px;
          margin-right: 6.5px;
          width: 100%;
        } 
    </style>    
@endsection

@section('hero')
    <h1>Welcome to  Tirta Sayaga Bogor</h1>
    <h2>Pemandian air panas Belerang Manage By Sayaga Wisata</h2>
    <a href="#about" class="btn-get-started">Get Started</a>
@endsection


@section('content')

      <!--========================== About Us Section ============================-->
      <section id="about">
        <div class="container">
          <div class="row about-container">

          @forelse ($about as $result)
            <div class="col-lg-7 content order-lg-1 order-2">
              <h2 class="title">Tentang Kami</h2>
                <p> {!!$result->caption!!}</p>

                          
   
            </div>
  
            <div class="col-lg-5 background order-lg-2 order-1 wow fadeInRight" 
                style="background: url('{{asset('about_image/'.$result->image)}}') center top no-repeat; background-size: cover;"></div>
            </div>
            @empty
            <div></div>
          @endforelse

  
        </div>
      </section>
  
      <!--========================== Services Section ============================-->
      <section id="services">
        <div class="container wow fadeIn">
          <div class="section-header">
            <h3 class="section-title">Mengapa Memilih Kami?</h3>
            <p class="section-description">Kolam air panas kami berasal langsung dari sumber alami dengan kandungan mineral yang baik untuk kesehatan. Berendam di air panas dipercaya dapat membantu meredakan stres, 
              mengurangi nyeri otot, serta meningkatkan sirkulasi darah.</p>
          </div>
          <div class="row">
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
              <div class="box">
                <div class="icon"><i class="fa fa-shield"></i></div>
                <h4 class="title">Keamanan Berkendara</h4>
                <p class="description">Dengan lokasi strategis yang aman dan nyaman bagi pengunjung.</p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.4s">
              <div class="box">
                <div class="icon"><i class="fa fa-money"></i></div>
                <h4 class="title">Harga Ekonomis</h4>
                <p class="description">Dengan harga yang terjangkau, Pemandian Air Panas Tirta Sayaga menawarkan pengalaman relaksasi berkualitas tinggi.</p>
              </div>
            </div>
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.6s">
              <div class="box">
                <div class="icon"><i class="fa fa-thumbs-up"></i></div>
                <h4 class="title">Kenyamanan Pelanggan</h4>
                <p class="description">Kami memastikan setiap fasilitas dirancang dengan baik, kebersihan selalu terjaga, dan suasana yang tenang untuk memberikan pengalaman relaksasi yang sempurna.
            </div>
          </div>
  
        </div>
      </section><!-- #services -->
  
      <!--========================== Call To Action Section ============================-->
      <section id="call-to-action">
        <div class="container wow fadeIn">
          <div class="row">
            <div class="col-lg-9 text-center text-lg-left">
              <h3 class="cta-title">Hubungi Kami</h3>
              <p class="cta-text"> Hubungi kami sekarang dan nikmati pengalaman relaksasi tak terlupakan di pemandian air panas kami! Dengan layanan terbaik dan suasana alami yang menyegarkan, kami siap menyambut Anda untuk merasakan kenyamanan serta kehangatan alam</p>
            </div>
            <div class="col-lg-3 cta-btn-container text-center">
              <a class="cta-btn align-middle" href="{{url('contact')}}">>Contact</a>
            </div>
          </div>
  
        </div>
      </section>
  
      <!--========================== category Section ============================-->
      <section id="category">
        <div class="container wow fadeInUp">
          <div class="section-header">
            <h3 class="section-title">Blog Kami</h3>
            <p class="section-description">Infromasi tentang manfaat</p>
          </div>
          <div class="row">
  
          <div class="row" id="category-wrapper">
            @foreach ($categories as $category)
                <div class="col-md-4 col-sm-12 category-item filter-app" >
                      <a href="{{url('blog')}}">
                        <img src="{{asset('category_image/'.$category->image)}}" class="image-center">
                        <div class="details">
                          <h4>{{$category->name}}</h4>
                          <span>{{$category->description}}</span>
                        </div>
                      </a>
                </div>
            @endforeach  
          </div>
  
        </div>
      </section>
  
      <!--========================== Gallery Section ============================-->
      <section id="contact" style="padding-bottom:85px">
        <div class="container wow fadeInUp">
          <div class="section-header">
            <h3 class="section-title">Album</h3>
            <!-- <p class="section-description">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque</p> -->
          </div>
        </div>
  <br>
  <br>
        <div class="container wow fadeInUp">
          <div class="row justify-content-center">
            <div class="col-lg-12 col-md-4">
              <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/bg20.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/15.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/bg1.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/bg2.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/bg5.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/11.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/13.jpeg')}})">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 full-img" style="background-image: url({{asset('user/images/gallery/23.jpeg')}})">
                </div>
              </div>
            </div>
  
          </div>
  
        </div>
      </section>
@endsection