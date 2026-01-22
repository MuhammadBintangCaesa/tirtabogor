@extends('layouts.user')

@section('header')
    <style>
        #hero{
            background: url('{{asset('user/images/bg5.jpeg')}}') top center;
            background-repeat: no-repeat;
            width:100%;
            background-size:cover;
            
        }
    </style>    
@endsection

@section('hero')
    <h1>Contact Tirta Sayaga Bogor</h1>
    <h2>Hubungi kami dan liburan bersama kami</h2>
@endsection

@section('content')

  <section id="contact">
    <div class="container wow fadeInUp">
      <div class="section-header">
        <h3 class="section-title">Contact</h3>
        <p class="section-description">Hubungi Kami</p>
      </div>
    </div>

    {{-- <div id="google-map" data-latitude="40.713732" data-longitude="-74.0092704"></div> --}}

    <div class="container wow fadeInUp">
      <div class="row justify-content-center">

        <div class="col-lg-3 col-md-4">

          <div class="info">
            <div>
              <i class="fa fa-map-marker"></i>
              <a href="https://maps.app.goo.gl/i1aPcVXbhLcM52Uw8 " target="_blank" class="location">
              <p>Ciseeng,
                <br>Pemandian Air Panas Gunung Kapur (TIRTA SAYAGA)</p> </a>
            </div>

            <div>
              <i class="fa fa-envelope"></i>
              <a href="mailto:Tirtasayagabogor@gmail.com">
              <p>Tirtasayagabogor@gmail.com</p></a>
            </div>

            <div>
              <i class="fa fa-phone"></i>
              <a href="https://wa.me/6285591535872" target="_blank">
              <p>0855-9153-5872</p></a>
            </div>
          </div>

          <div class="social-links">
            <a href="https://www.facebook.com/tirta.sayaga.31/" class="facebook"><i class="fa fa-facebook"></i></a>
            <a href="https://www.instagram.com/tirtasayaga/" class="instagram"><i class="fa fa-instagram"></i></a>
            <a href="https://www.tiktok.com/@tirtasayagabogor" class="tiktok"><i class="fa fa-tiktok"></i></a>
          </div>

        </div>

        <div class="col-lg-5 col-md-8">
          <div class="form">
            <div id="sendmessage">Your message has been sent. Thank you!</div>
            <div id="errormessage"></div>
            <form action="" method="post" role="form" class="contactForm">
              <div class="form-group">
                <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
                <div class="validation"></div>
              </div>
              <div class="form-group">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" data-rule="email" data-msg="Please enter a valid email" />
                <div class="validation"></div>
              </div>
              <div class="form-group">
                <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                <div class="validation"></div>
              </div>
              <div class="form-group">
                <textarea class="form-control" name="message" rows="5" data-rule="required" data-msg="Please write something for us" placeholder="Message"></textarea>
                <div class="validation"></div>
              </div>
              <div class="text-center"><button type="submit">Send Message</button></div>
            </form>
          </div>
        </div>

      </div>

    </div>
  </section><!-- #contact -->
@endsection