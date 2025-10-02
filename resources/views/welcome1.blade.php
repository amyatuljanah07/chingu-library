<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chingu Library - Perpustakaan Digital Modern</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@300;400;500;700;900&family=Quicksand:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'sans': ['Quicksand', 'Noto Sans KR', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      overflow-x: hidden;
      background: #fafafa;
    }

    .korean-hero {
      background: linear-gradient(180deg, #fff5f7 0%, #ffffff 100%);
      position: relative;
    }

    .korean-pattern {
      background-image: 
        radial-gradient(circle at 20% 50%, rgba(255, 182, 193, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(173, 216, 230, 0.1) 0%, transparent 50%);
    }

    .text-shadow-soft {
      text-shadow: 2px 2px 20px rgba(0,0,0,0.05);
    }

    .korean-card {
      background: white;
      border: 1px solid #f5f5f5;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }

    .korean-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 182, 193, 0.1), transparent);
      transition: left 0.6s;
    }

    .korean-card:hover::before {
      left: 100%;
    }

    .korean-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(255, 182, 193, 0.15);
      border-color: #ffb6c1;
    }

    .pastel-btn {
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .pastel-btn::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.3);
      transform: translate(-50%, -50%);
      transition: width 0.6s, height 0.6s;
    }

    .pastel-btn:hover::after {
      width: 300px;
      height: 300px;
    }

    .cute-badge {
      display: inline-block;
      padding: 8px 24px;
      background: linear-gradient(135deg, #ffb6c1 0%, #ffc0cb 100%);
      border-radius: 50px;
      font-size: 13px;
      font-weight: 600;
      color: white;
      margin-bottom: 16px;
      box-shadow: 0 4px 15px rgba(255, 182, 193, 0.3);
    }

    .section-title {
      font-weight: 700;
      font-size: 2.5rem;
      line-height: 1.3;
      color: #2d3748;
      letter-spacing: -0.02em;
    }

    .floating-slow {
      animation: floatingSlow 4s ease-in-out infinite;
    }

    @keyframes floatingSlow {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-15px); }
    }

    .soft-shadow {
      box-shadow: 0 15px 35px rgba(255, 182, 193, 0.2);
    }

    .aesthetic-line {
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, #ffb6c1 0%, #add8e6 100%);
      border-radius: 10px;
    }

    .nav-korean {
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 182, 193, 0.1);
    }

    .korean-icon-box {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #ffb6c1 0%, #ffc0cb 50%, #add8e6 100%);
      border-radius: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 32px;
      margin: 0 auto 24px;
      transition: all 0.4s ease;
      box-shadow: 0 10px 30px rgba(255, 182, 193, 0.3);
    }

    .korean-card:hover .korean-icon-box {
      transform: scale(1.05) rotate(-5deg);
      box-shadow: 0 15px 40px rgba(255, 182, 193, 0.5);
    }

    .stats-korean {
      background: white;
      border-radius: 24px;
      padding: 32px;
      border: 2px solid #f8f9fa;
      text-align: center;
      transition: all 0.3s ease;
    }

    .stats-korean:hover {
      border-color: #ffb6c1;
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(255, 182, 193, 0.15);
    }

    .korean-gradient-text {
      background: linear-gradient(135deg, #ff6b9d 0%, #c06c84 50%, #6c5b7b 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .fade-in-up {
      animation: fadeInUp 0.8s ease-out forwards;
    }

    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    .delay-4 { animation-delay: 0.4s; opacity: 0; }

    .book-spine {
      width: 4px;
      height: 60%;
      position: absolute;
      left: 0;
      top: 20%;
      background: linear-gradient(180deg, #ffb6c1, #add8e6);
      border-radius: 0 4px 4px 0;
      opacity: 0;
      transition: opacity 0.3s;
    }

    .korean-card:hover .book-spine {
      opacity: 1;
    }

    .cherry-blossom {
      position: absolute;
      width: 20px;
      height: 20px;
      background: radial-gradient(circle, #ffb6c1 0%, transparent 70%);
      border-radius: 50%;
      opacity: 0.3;
      animation: float 20s infinite;
    }

    @keyframes float {
      0% { transform: translateY(0) rotate(0deg); }
      100% { transform: translateY(-100vh) rotate(360deg); }
    }

    .cherry-blossom:nth-child(1) { left: 10%; animation-delay: 0s; }
    .cherry-blossom:nth-child(2) { left: 30%; animation-delay: 2s; }
    .cherry-blossom:nth-child(3) { left: 50%; animation-delay: 4s; }
    .cherry-blossom:nth-child(4) { left: 70%; animation-delay: 6s; }
    .cherry-blossom:nth-child(5) { left: 90%; animation-delay: 8s; }
  </style>
</head>
<body>

  <!-- Minimalist Navbar -->
  <nav class="nav-korean fixed w-full z-50">
    <div class="max-w-6xl mx-auto px-6 py-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <div class="w-11 h-11 bg-gradient-to-br from-pink-300 to-blue-200 rounded-2xl flex items-center justify-center shadow-lg">
            <i class="fas fa-book-open text-white text-lg"></i>
          </div>
          <span class="text-2xl font-bold text-gray-800">Chingu Library</span>
        </div>
        <div class="hidden md:flex items-center space-x-8">
          <a href="#home" class="text-gray-600 hover:text-pink-400 font-medium transition">Beranda</a>
          <a href="#features" class="text-gray-600 hover:text-pink-400 font-medium transition">Fitur</a>
          <a href="#about" class="text-gray-600 hover:text-pink-400 font-medium transition">Tentang</a>
          <a href="#contact" class="text-gray-600 hover:text-pink-400 font-medium transition">Kontak</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="home" class="korean-hero korean-pattern min-h-screen flex items-center justify-center pt-20 relative overflow-hidden">
    <!-- Cherry Blossom Effect -->
    <div class="cherry-blossom"></div>
    <div class="cherry-blossom"></div>
    <div class="cherry-blossom"></div>
    <div class="cherry-blossom"></div>
    <div class="cherry-blossom"></div>

    <div class="max-w-6xl mx-auto px-6 py-24 relative z-10">
      <div class="text-center space-y-6">
        <div class="fade-in-up delay-1">
          <span class="cute-badge">✨ Selamat Datang di Chingu Library</span>
        </div>
        
        <h1 class="section-title fade-in-up delay-2 text-shadow-soft text-5xl md:text-6xl">
          Temukan Dunia Baru<br/>
          Melalui <span class="korean-gradient-text">Setiap Halaman</span>
        </h1>
        
        <p class="text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed fade-in-up delay-3">
          Perpustakaan digital dengan sentuhan modern Korea.<br/>
          Nikmati kemudahan akses ribuan buku favorit kapan saja, di mana saja.
        </p>

        <!-- Login Cards -->
        <div class="grid md:grid-cols-3 gap-6 max-w-5xl mx-auto mt-16 fade-in-up delay-4">
          <a href="#" class="korean-card p-8 rounded-3xl relative">
            <div class="book-spine"></div>
            <div class="korean-icon-box">
              <i class="fas fa-crown"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-xl mb-2">Admin Panel</h3>
            <p class="text-gray-500 text-sm mb-4">Kelola seluruh sistem perpustakaan</p>
            <div class="text-pink-400 font-semibold text-sm flex items-center justify-center space-x-2">
              <span>Masuk Sekarang</span>
              <i class="fas fa-arrow-right text-xs"></i>
            </div>
          </a>

          <a href="#" class="korean-card p-8 rounded-3xl relative">
            <div class="book-spine"></div>
            <div class="korean-icon-box">
              <i class="fas fa-user-tie"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-xl mb-2">Petugas</h3>
            <p class="text-gray-500 text-sm mb-4">Layani anggota dengan efisien</p>
            <div class="text-pink-400 font-semibold text-sm flex items-center justify-center space-x-2">
              <span>Masuk Sekarang</span>
              <i class="fas fa-arrow-right text-xs"></i>
            </div>
          </a>

          <a href="#" class="korean-card p-8 rounded-3xl relative">
            <div class="book-spine"></div>
            <div class="korean-icon-box">
              <i class="fas fa-book-reader"></i>
            </div>
            <h3 class="font-bold text-gray-800 text-xl mb-2">Anggota</h3>
            <p class="text-gray-500 text-sm mb-4">Jelajahi koleksi buku terbaik</p>
            <div class="text-pink-400 font-semibold text-sm flex items-center justify-center space-x-2">
              <span>Masuk Sekarang</span>
              <i class="fas fa-arrow-right text-xs"></i>
            </div>
          </a>
        </div>

        <!-- Minimal Stats -->
        <div class="flex justify-center gap-12 mt-16 fade-in-up delay-4 flex-wrap">
          <div class="text-center">
            <div class="text-4xl font-bold text-gray-800 mb-1">10,000+</div>
            <div class="text-gray-500 text-sm">Koleksi Buku</div>
          </div>
          <div class="hidden md:block w-px bg-gray-200"></div>
          <div class="text-center">
            <div class="text-4xl font-bold text-gray-800 mb-1">5,000+</div>
            <div class="text-gray-500 text-sm">Anggota Aktif</div>
          </div>
          <div class="hidden md:block w-px bg-gray-200"></div>
          <div class="text-center">
            <div class="text-4xl font-bold text-gray-800 mb-1">98%</div>
            <div class="text-gray-500 text-sm">Kepuasan</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="features" class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">
      <div class="text-center mb-16">
        <span class="cute-badge">💫 Fitur Unggulan</span>
        <h2 class="section-title mt-4 mb-3">Mengapa Chingu Library?</h2>
        <div class="aesthetic-line mx-auto mb-4"></div>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Sistem perpustakaan yang dirancang dengan perhatian detail dan user experience terbaik
        </p>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <div class="korean-card p-8 rounded-3xl text-center relative">
          <div class="book-spine"></div>
          <div class="korean-icon-box">
            <i class="fas fa-search"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-800 mb-3">Pencarian Cerdas</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Temukan buku impian Anda dengan mudah menggunakan AI search yang intuitif dan cepat.
          </p>
        </div>

        <div class="korean-card p-8 rounded-3xl text-center relative">
          <div class="book-spine"></div>
          <div class="korean-icon-box">
            <i class="fas fa-mobile-alt"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-800 mb-3">Mobile Friendly</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Akses perpustakaan dari smartphone Anda. Responsive design untuk pengalaman optimal.
          </p>
        </div>

        <div class="korean-card p-8 rounded-3xl text-center relative">
          <div class="book-spine"></div>
          <div class="korean-icon-box">
            <i class="fas fa-chart-bar"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-800 mb-3">Dashboard Analitik</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Pantau aktivitas peminjaman dan statistik perpustakaan secara real-time dengan visual menarik.
          </p>
        </div>

        <div class="korean-card p-8 rounded-3xl text-center relative">
          <div class="book-spine"></div>
          <div class="korean-icon-box">
            <i class="fas fa-lock"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-800 mb-3">Keamanan Terjamin</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Data Anda aman dengan sistem enkripsi dan role-based access control yang ketat.
          </p>
        </div>

        <div class="korean-card p-8 rounded-3xl text-center relative">
          <div class="book-spine"></div>
          <div class="korean-icon-box">
            <i class="fas fa-bell"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-800 mb-3">Notifikasi Pintar</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Reminder otomatis untuk tanggal pengembalian dan update buku baru yang sesuai minat Anda.
          </p>
        </div>

        <div class="korean-card p-8 rounded-3xl text-center relative">
          <div class="book-spine"></div>
          <div class="korean-icon-box">
            <i class="fas fa-qrcode"></i>
          </div>
          <h3 class="font-bold text-xl text-gray-800 mb-3">QR Code System</h3>
          <p class="text-gray-600 text-sm leading-relaxed">
            Pinjam dan kembalikan buku cukup dengan scan QR code. Cepat, mudah, dan higienis.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-24 bg-gradient-to-b from-pink-50/50 to-blue-50/50">
    <div class="max-w-6xl mx-auto px-6">
      <div class="grid md:grid-cols-2 gap-16 items-center">
        <div class="space-y-6">
          <span class="cute-badge">🌸 Tentang Kami</span>
          <h2 class="section-title">
            Perpustakaan Digital<br/>
            <span class="korean-gradient-text">dengan Sentuhan Korea</span>
          </h2>
          <div class="aesthetic-line"></div>
          <p class="text-gray-600 leading-relaxed text-lg">
            Chingu Library menghadirkan pengalaman perpustakaan yang berbeda. Terinspirasi dari perpustakaan modern Korea yang aesthetic, nyaman, dan penuh inovasi.
          </p>
          <p class="text-gray-600 leading-relaxed">
            Kami percaya bahwa membaca adalah petualangan yang menyenangkan. Oleh karena itu, kami menciptakan ruang digital yang tidak hanya fungsional, tetapi juga menyenangkan untuk dijelajahi.
          </p>
          <div class="space-y-4 pt-4">
            <div class="flex items-start space-x-4">
              <div class="w-10 h-10 bg-gradient-to-br from-pink-300 to-blue-200 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-heart text-white"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-800 mb-1">Design yang Menenangkan</h4>
                <p class="text-gray-600 text-sm">Interface aesthetic dengan color palette yang eye-friendly</p>
              </div>
            </div>
            <div class="flex items-start space-x-4">
              <div class="w-10 h-10 bg-gradient-to-br from-pink-300 to-blue-200 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-headset text-white"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-800 mb-1">Support 24/7</h4>
                <p class="text-gray-600 text-sm">Tim kami siap membantu Anda kapan saja</p>
              </div>
            </div>
            <div class="flex items-start space-x-4">
              <div class="w-10 h-10 bg-gradient-to-br from-pink-300 to-blue-200 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fas fa-sync text-white"></i>
              </div>
              <div>
                <h4 class="font-bold text-gray-800 mb-1">Update Berkala</h4>
                <p class="text-gray-600 text-sm">Fitur baru dan improvement setiap bulan</p>
              </div>
            </div>
          </div>
        </div>

        <div class="floating-slow">
          <img src="https://images.unsplash.com/photo-1507842217343-583bb7278b66?auto=format&fit=crop&w=800&q=80" 
               alt="Perpustakaan Modern" 
               class="rounded-3xl soft-shadow w-full">
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-20">
        <div class="stats-korean">
          <i class="fas fa-users text-4xl mb-3 text-pink-400"></i>
          <div class="text-3xl font-bold text-gray-800 mb-1">5,000+</div>
          <div class="text-gray-500 text-sm">Pengguna Aktif</div>
        </div>
        <div class="stats-korean">
          <i class="fas fa-book text-4xl mb-3 text-blue-400"></i>
          <div class="text-3xl font-bold text-gray-800 mb-1">10,000+</div>
          <div class="text-gray-500 text-sm">Koleksi Buku</div>
        </div>
        <div class="stats-korean">
          <i class="fas fa-exchange-alt text-4xl mb-3 text-pink-400"></i>
          <div class="text-3xl font-bold text-gray-800 mb-1">50,000+</div>
          <div class="text-gray-500 text-sm">Peminjaman</div>
        </div>
        <div class="stats-korean">
          <i class="fas fa-star text-4xl mb-3 text-yellow-400"></i>
          <div class="text-3xl font-bold text-gray-800 mb-1">4.9/5</div>
          <div class="text-gray-500 text-sm">Rating</div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-6 text-center">
      <span class="cute-badge">🚀 Ayo Mulai</span>
      <h2 class="section-title mt-4 mb-4">
        Siap Bergabung dengan Chingu?
      </h2>
      <div class="aesthetic-line mx-auto mb-6"></div>
      <p class="text-gray-600 text-lg leading-relaxed mb-10 max-w-2xl mx-auto">
        Ribuan pembaca sudah merasakan kemudahan dan kenyamanan<br/>
        membaca bersama Chingu Library. Sekarang giliran Anda!
      </p>
      <div class="flex flex-col sm:flex-row justify-center gap-4">
        <a href="#" class="pastel-btn bg-gradient-to-r from-pink-400 to-pink-300 text-white px-10 py-4 rounded-full font-semibold inline-flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl relative z-10">
          <span>Daftar Gratis</span>
          <i class="fas fa-arrow-right text-sm"></i>
        </a>
        <a href="#features" class="pastel-btn bg-white border-2 border-gray-200 text-gray-700 px-10 py-4 rounded-full font-semibold inline-flex items-center justify-center space-x-2 hover:border-pink-300 relative z-10">
          <i class="fas fa-play-circle"></i>
          <span>Lihat Demo</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer id="contact" class="py-16 bg-gray-50 border-t border-gray-100">
    <div class="max-w-6xl mx-auto px-6">
      <div class="grid md:grid-cols-4 gap-12 mb-12">
        <div class="space-y-4">
          <div class="flex items-center space-x-3 mb-4">
            <div class="w-11 h-11 bg-gradient-to-br from-pink-300 to-blue-200 rounded-2xl flex items-center justify-center">
              <i class="fas fa-book-open text-white"></i>
            </div>
            <span class="text-xl font-bold text-gray-800">Chingu Library</span>
          </div>
          <p class="text-gray-600 text-sm leading-relaxed">
            Perpustakaan digital modern dengan sentuhan aesthetic Korea. Membaca jadi lebih menyenangkan!
          </p>
        </div>

        <div>
          <h4 class="font-bold text-gray-800 mb-4">Menu</h4>
          <ul class="space-y-3 text-sm">
            <li><a href="#home" class="text-gray-600 hover:text-pink-400 transition">Beranda</a></li>
            <li><a href="#features" class="text-gray-600 hover:text-pink-400 transition">Fitur</a></li>
            <li><a href="#about" class="text-gray-600 hover:text-pink-400 transition">Tentang</a></li>
            <li><a href="#contact" class="text-gray-600 hover:text-pink-400 transition">Kontak</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-bold text-gray-800 mb-4">Bantuan</h4>
          <ul class="space-y-3 text-sm">
            <li><a href="#" class="text-gray-600 hover:text-pink-400 transition">Panduan</a></li>
            <li><a href="#" class="text-gray-600 hover:text-pink-400 transition">FAQ</a></li>
            <li><a href="#" class="text-gray-600 hover:text-pink-400 transition">Kebijakan Privasi</a></li>
            <li><a href="#" class="text-gray-600 hover:text-pink-400 transition">Syarat & Ketentuan</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-bold text-gray-800 mb-4">Hubungi Kami</h4>
          <ul class="space-y-3 text-sm">
            <li class="flex items-center space-x-3 text-gray-600">
              <i class="fas fa-envelope text-pink-400"></i>
              <span>hello@chingulibrary.id</span>
            </li>
            <li class="flex items-center space-x-3 text-gray-600">
              <i class="fas fa-phone text-pink-400"></i>
              <span>+62 812 3456 7890</span>
            </li>
            <li class="flex items-center space-x-3 text-gray-600">
              <i class="fas fa-map-marker-alt text-pink-400"></i>
              <span>Jakarta, Indonesia</span>
            </li>
          </ul>
        </div>
      </div>

      <div class="border-t border-gray-200 pt-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">