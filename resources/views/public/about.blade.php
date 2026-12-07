@extends('layouts.public')
@section('title', 'Tentang Kami')

@section('content')
<div class="page-head"><h1 class="brand-font">Tentang Kami</h1></div>
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <h3 class="brand-font">{{ $company->name ?? '' }}</h3>
                <p style="white-space:pre-line">{{ $company->about ?? '' }}</p>
            </div>
            <div class="col-lg-4">
                <div class="card-item p-4 bg-white mb-3">
                    <h5 class="brand-font"><i class="bi bi-eye text-warning"></i> Visi</h5>
                    <p class="mb-0" style="white-space:pre-line">{{ $company->vision ?? 'Menjadi coffee shop yang dikenal sebagai tempat menikmati kopi berkualitas dengan cita rasa khas, pelayanan terbaik, serta suasana nyaman bagi pelanggan, sekaligus mampu berkembang dan bersaing di industri kopi.' }}</p>
                </div>
                <div class="card-item p-4 bg-white">
                    <h5 class="brand-font"><i class="bi bi-bullseye text-warning"></i> Misi</h5>
                    <p class="mb-0" style="white-space:pre-line">{{ $company->mission ?? 'Menyediakan produk kopi dan minuman berkualitas dengan cita rasa yang konsisten.
Memberikan pelayanan yang ramah, cepat, dan profesional kepada setiap pelanggan.
Menciptakan suasana tempat yang nyaman dan menarik untuk berkumpul, bekerja, maupun bersantai.
Mengembangkan variasi menu serta inovasi produk sesuai dengan kebutuhan dan selera pelanggan.
Menjaga kualitas bahan baku dan proses penyajian agar kepuasan pelanggan tetap terjaga.
Membangun hubungan baik dengan pelanggan serta meningkatkan loyalitas terhadap MONKEY HEAD COFFEE ROASTERS.' }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection