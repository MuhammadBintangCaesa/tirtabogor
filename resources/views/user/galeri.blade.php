@extends('layouts.user')

@section('header')
    <style>
        #hero {
            background: url('{{ asset('user/images/galeri.jpeg') }}') top center;
            background-repeat: no-repeat;
            width: 100%;
            background-size: cover;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .form-control::placeholder {
            font-size: 0.95rem;
            color: #aaa;
            font-style: italic;
        }

        .article {
            line-height: 1.6;
            font-size: 15px;
        }

        /* Style khusus untuk galeri */
        .gallery {
            padding-top: 85px;
        }

        .gallery .full-img {
            background-size: cover;
            background-position: center;
            width: 100%;
            height: 200px;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .gallery .full-img:hover {
            transform: scale(1.05);
        }

        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-header h3 {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }

        .section-header p {
            color: #555;
            font-size: 16px;
            font-weight: 300;
        }
    </style>
@endsection

@section('hero')
    <h1>Galeri </h1>
    <h2>Kumpulan Galeri wisata dan kegiatan tirta sayaga bogor</h2>
@endsection

@section('content')
<section id="contact" class="gallery">
    <div class="container wow fadeInUp">
        <div class="section-header">
            <h3 class="section-title">Galeri</h3>
            <p class="section-description">Album kegiatan wisata tirta sayaga bogor</p>
        </div>
    </div>
    <section class="bg-light py-4 my-5">
    <div class="container">
        <div class="row">

        @foreach($gallery as $result)
            <div class="col-md-6 col-lg-4">
                <div class="card my-3">
                    <img src="{{ url('/data_file/'.$result->file) }}" class="card-image-top" alt="thumbnail">
                    <div class="card-body">
                        <h6 class="card-title" class="text-secondary" style="text-align: center; margin-bottom: 1px;">{{ $result->keterangan }}</h6>
                       
                    </div>
                </div>
            </div>
        @endforeach

        </div>
    </div>
</section>
@endsection
