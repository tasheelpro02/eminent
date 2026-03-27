<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $company->name ?? config('app.name', 'Eminent Documents Clearing') }}</title>
  <!-- Font Awesome 6 (free) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- Google Font for elegant typography -->
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap"
    rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #030614;
      /* deep cosmic base */
      color: white;
      overflow-x: hidden;
      position: relative;
      min-height: 100vh;
    }

    /* ----- BEAUTIFUL GRADIENT ORB BACKGROUND (soft, dreamy, animated) ----- */
    .background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      background: radial-gradient(circle at 20% 30%, #13294e, #030614 70%);
      overflow: hidden;
    }

    /* floating orbs with blur and pastel colors */
    .orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(90px);
      opacity: 0.5;
      mix-blend-mode: screen;
      animation: floatOrb 18s infinite alternate ease-in-out;
    }

    .orb1 {
      width: 55vmax;
      height: 55vmax;
      background: radial-gradient(circle at 30% 30%, #6b8cff, #4a4dff);
      top: -15vh;
      right: -10vw;
      animation-duration: 22s;
      opacity: 0.45;
    }

    .orb2 {
      width: 60vmin;
      height: 60vmin;
      background: #ff96b9;
      background: radial-gradient(circle at 70% 20%, #ffb3c6, #ff6f91);
      bottom: 5vh;
      left: -5vw;
      animation-duration: 28s;
      animation-delay: -5s;
      opacity: 0.4;
    }

    .orb3 {
      width: 80vmin;
      height: 80vmin;
      background: #7ee0ff;
      background: radial-gradient(circle at 20% 80%, #9ad0ff, #3f87ce);
      top: 40vh;
      left: 30vw;
      animation-duration: 25s;
      animation-delay: -2s;
      opacity: 0.3;
      filter: blur(100px);
    }

    .orb4 {
      width: 90vmin;
      height: 90vmin;
      background: #cba4ff;
      background: radial-gradient(circle at 60% 40%, #dbb7ff, #9f7aff);
      bottom: -10vh;
      right: 10vw;
      animation-duration: 30s;
      animation-delay: -8s;
      opacity: 0.35;
    }

    @keyframes floatOrb {
      0% {
        transform: translate(0, 0) scale(1);
      }

      100% {
        transform: translate(4%, -3%) scale(1.1);
      }
    }

    /* subtle noise texture */
    .noise {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIj48ZmlsdGVyIGlkPSJmIj48ZmVUdXJidWxlbmNlIHR5cGU9ImZyYWN0YWxOb2lzZSIgYmFzZUZyZXF1ZW5jeT0iLjc1IiBudW1PY3RhdmVzPSIzIiAvPjwvZmlsdGVyPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbHRlcj0idXJsKCNmKSIgb3BhY2l0eT0iMC4wMjUiIC8+PC9zdmc+');
      opacity: 0.2;
      pointer-events: none;
      z-index: 1;
    }

    /* ----- MAIN CONTENT (high z, beautiful glass) ----- */
    .content {
      position: relative;
      z-index: 30;
      max-width: 1400px;
      margin: 0 auto;
      padding: 2rem 2.5rem 3rem;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ---- navigation ---- */
    .navbar {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      padding: 0.8rem 0 2rem 0;
    }

    /* elegant glass login button */
    .login-btn {
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      box-shadow: 0 15px 35px -10px rgba(0, 10, 30, 0.6);
      color: white;
      font-size: 1.1rem;
      font-weight: 500;
      padding: 0.8rem 2.2rem;
      border-radius: 60px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1);
      display: flex;
      align-items: center;
      gap: 12px;
      letter-spacing: 0.3px;
      border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .login-btn i {
      font-size: 1.1rem;
      color: #b0d5ff;
      transition: transform 0.2s;
    }

    .login-btn:hover {
      background: rgba(255, 255, 255, 0.15);
      border-color: rgba(255, 255, 255, 0.4);
      transform: scale(1.02) translateY(-2px);
      box-shadow: 0 25px 45px -8px #1d4c8c;
    }

    .login-btn:hover i {
      transform: translateX(4px);
    }

    /* ---- hero section (beautiful typography) ---- */
    .hero {
      text-align: center;
      margin: 2rem 0 3.5rem 0;
      animation: fadeUp 1.2s ease-out;
    }

    .hero h1 {
      font-size: 4.5rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      background: linear-gradient(115deg, #ffffff, #d6eaff, #b2d9ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 0.5rem;
      line-height: 1.1;
      text-shadow: 0 10px 30px rgba(0, 40, 80, 0.5);
    }

    .hero .tagline {
      font-size: 1.5rem;
      font-weight: 350;
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      display: inline-block;
      padding: 0.8rem 2.5rem;
      border-radius: 80px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 10px 25px -10px rgba(0, 0, 0, 0.4);
      color: #eaf4ff;
      margin-top: 0.5rem;
    }

    /* ---- services cards (gorgeous glass with transition) ---- */
    .services {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2rem;
      margin: 2.5rem 0 3rem;
    }

    .card {
      background: rgba(15, 25, 45, 0.3);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 40px;
      padding: 2.4rem 1.8rem 2rem 1.8rem;
      width: 260px;
      text-align: center;
      box-shadow: 0 40px 60px -25px rgba(0, 0, 0, 0.7);
      transition: all 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.1);
      color: #f0f8ff;
      transform: translateY(0);
      border-bottom: 2px solid rgba(120, 180, 255, 0.2);
    }

    .card:hover {
      transform: translateY(-18px) scale(1.02);
      background: rgba(30, 50, 80, 0.5);
      border-color: rgba(255, 255, 255, 0.25);
      box-shadow: 0 55px 80px -25px #1f4c9e;
      border-bottom: 2px solid #5f9eff;
    }

    .card-icon {
      font-size: 3rem;
      color: #b5dcff;
      margin-bottom: 1.2rem;
      filter: drop-shadow(0 8px 14px #1f4970);
      transition: 0.3s;
    }

    .card:hover .card-icon {
      transform: scale(1.1) rotate(2deg);
      color: #ddf0ff;
    }

    .card h3 {
      font-size: 1.8rem;
      font-weight: 600;
      margin-bottom: 0.8rem;
      letter-spacing: -0.3px;
    }

    .card p {
      font-size: 1rem;
      line-height: 1.6;
      opacity: 0.8;
      font-weight: 350;
    }

    /* CTA section */
    .cta-section {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2rem;
      margin-top: 1rem;
      margin-bottom: 2rem;
    }

    .btn-primary {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(8px);
      color: #0b1d33;
      border: none;
      padding: 1.2rem 4rem;
      border-radius: 80px;
      font-size: 1.5rem;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 0 25px 45px -10px #0e2f50;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.7);
      letter-spacing: 0.3px;
      display: inline-flex;
      align-items: center;
      gap: 12px;
    }

    .btn-primary:hover {
      background: white;
      transform: scale(1.04) translateY(-3px);
      box-shadow: 0 35px 55px -8px #275b99;
    }

    .trust-badge {
      font-size: 1.1rem;
      background: rgba(0, 5, 15, 0.25);
      backdrop-filter: blur(10px);
      padding: 0.8rem 2.2rem;
      border-radius: 50px;
      border: 1px solid rgba(255, 255, 255, 0.12);
      color: #d2e5ff;
    }

    .trust-badge i {
      color: #ffbc6c;
    }

    footer {
      margin-top: auto;
      padding: 2rem 0.5rem 1rem;
      text-align: center;
      font-size: 0.95rem;
      opacity: 0.7;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
      transition: 0.2s;
    }

    footer:hover {
      opacity: 1;
    }

    /* ----- LOGIN MODAL (ultra glass) ----- */
    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      z-index: 200;
      display: flex;
      align-items: center;
      justify-content: center;
      visibility: hidden;
      opacity: 0;
      transition: 0.3s ease;
    }

    .modal-overlay.active {
      visibility: visible;
      opacity: 1;
    }

    .modal-card {
      background: rgba(18, 28, 50, 0.5);
      backdrop-filter: blur(35px);
      -webkit-backdrop-filter: blur(35px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      border-radius: 60px;
      padding: 3rem 2.8rem 2.8rem;
      width: 440px;
      max-width: 90%;
      box-shadow: 0 70px 110px -30px #000000, 0 0 0 1px rgba(255, 255, 255, 0.05) inset;
      transform: scale(0.9) translateY(20px);
      transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.3, 1.2), opacity 0.3s;
      opacity: 0;
      color: white;
    }

    .active .modal-card {
      transform: scale(1) translateY(0);
      opacity: 1;
    }

    .modal-card h2 {
      font-size: 2.5rem;
      font-weight: 600;
      background: linear-gradient(135deg, #fff, #cde3ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.3rem;
    }

    .modal-sub {
      opacity: 0.6;
      margin-bottom: 2.2rem;
      font-weight: 300;
      border-bottom: 1px dashed rgba(255, 255, 255, 0.15);
      padding-bottom: 0.8rem;
    }

    .input-group {
      margin-bottom: 1.8rem;
      position: relative;
    }

    .input-group i {
      position: absolute;
      left: 20px;
      top: 50%;
      transform: translateY(-50%);
      color: #9bbfff;
      font-size: 1.2rem;
    }

    .input-group input {
      width: 100%;
      background: rgba(255, 255, 255, 0.03);
      border: 1.5px solid rgba(255, 255, 255, 0.1);
      border-radius: 60px;
      padding: 1rem 1rem 1rem 3.2rem;
      font-size: 1.1rem;
      color: white;
      outline: none;
      backdrop-filter: blur(5px);
      transition: 0.3s;
    }

    .input-group input:focus {
      border-color: #90b9ff;
      background: rgba(255, 255, 255, 0.08);
      box-shadow: 0 0 0 5px rgba(100, 160, 255, 0.2);
    }

    .input-group input::placeholder {
      color: rgba(220, 235, 255, 0.4);
      font-weight: 300;
    }

    .modal-actions {
      display: flex;
      gap: 1rem;
      margin: 2.5rem 0 1rem;
    }

    .modal-btn {
      flex: 1;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      padding: 0.9rem 0;
      border-radius: 60px;
      font-size: 1.2rem;
      font-weight: 500;
      color: white;
      cursor: pointer;
      transition: 0.25s;
      backdrop-filter: blur(10px);
    }

    .modal-btn.primary {
      background: rgba(255, 255, 255, 0.9);
      color: #0a1c36;
      border-color: white;
      font-weight: 600;
    }

    .modal-btn.primary:hover {
      background: white;
      transform: scale(1.02);
      box-shadow: 0 10px 30px #1e4e8f;
    }

    .modal-btn.secondary:hover {
      background: rgba(255, 255, 255, 0.15);
      border-color: rgba(255, 255, 255, 0.3);
    }

    .close-icon {
      position: absolute;
      top: 1.8rem;
      right: 2rem;
      font-size: 1.6rem;
      color: rgba(255, 255, 255, 0.4);
      cursor: pointer;
      transition: 0.2s;
    }

    .close-icon:hover {
      color: white;
      transform: rotate(90deg) scale(1.1);
    }

    @keyframes fadeUp {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* responsive */
    @media (max-width: 700px) {
      .hero h1 {
        font-size: 3rem;
      }

      .content {
        padding: 1.5rem;
      }

      .card {
        width: 220px;
        padding: 2rem 1rem;
      }
    }

    @media (max-width: 500px) {
      .hero h1 {
        font-size: 2.3rem;
      }
    }
  </style>
</head>

<body>
  <!-- beautiful animated orb background -->
  <div class="background">
    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>
    <div class="orb orb4"></div>
  </div>
  <div class="noise"></div>

  <!-- main content wrapper -->
  <div class="content">
    <!-- navbar with login button -->
    <div class="navbar">
      <button class="login-btn" id="loginBtn">
        <i class="fas fa-circle-user"></i> Login
        <i class="fas fa-arrow-right"></i>
      </button>
    </div>

    <!-- hero -->
    <div class="hero">
      @if($company && $company->logo)
          <img src="{{ $company->logo }}" style="width: 120px; height: 120px; object-contain: fit; border-radius: 30px; margin-bottom: 2rem; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
      @endif
      <h1>{{ $company->name ?? config('app.name', 'Eminent Documents Clearing') }}</h1>
      <div class="tagline">
        <i class="fas fa-file-shield"></i> {{ $company->industry ?? 'Clarity & Speed · Global Compliance' }}
      </div>
    </div>

    <!-- service cards (glass) -->
    <div class="services">
      <div class="card">
        <div class="card-icon"><i class="fas fa-passport"></i></div>
        <h3>Visa & Immigration</h3>
        <p>Work permits, residence, citizenship – seamless assistance.</p>
      </div>
      <div class="card">
        <div class="card-icon"><i class="fas fa-file-contract"></i></div>
        <h3>Legalisation & Apostille</h3>
        <p>Hague apostille, embassy legalisation for global validity.</p>
      </div>
      <div class="card">
        <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
        <h3>Education & HRD</h3>
        <p>Degree attestation, university credentials, HRD verification.</p>
      </div>
      <div class="card">
        <div class="card-icon"><i class="fas fa-building"></i></div>
        <h3>Commercial Docs</h3>
        <p>Certificates of origin, invoices, power of attorney.</p>
      </div>
    </div>

    <!-- call to action -->
    <div class="cta-section">
      <button class="btn-primary" onclick="alert('Thank you! An expert will reach out soon.')">
        <i class="fas fa-calendar-check"></i> Get An Appointment
      </button>
      <div class="trust-badge">
        <i class="fas fa-shield-heart"></i> 100% Data Privacy · Security · 24/7 Support
      </div>
    </div>

    <!-- footer -->
    <footer>
      <i class="far fa-copyright"></i> {{ $company->name ?? config('app.name', 'Eminent Documents Clearing') }} — {{ $company->established_date ? 'Wave of Reliability Since ' . $company->established_date->format('Y') : 'Your Trusted Partner' }}
    </footer>
  </div>

  <!-- LOGIN MODAL (glassmorphism masterpiece) -->
  <div class="modal-overlay" id="modalOverlay" wire:ignore.self>
    <div class="modal-card">
      <i class="fas fa-times close-icon" id="closeModalBtn" onclick="closeModal()"></i>
      <h2>Welcome Back!!</h2>
      
      <livewire:auth.login-form />

    </div>
  </div>

  <!-- simple JS for modal -->
  <script>
    const modalOverlay = document.getElementById('modalOverlay');
    const loginBtn = document.getElementById('loginBtn');

    function openModal() { modalOverlay.classList.add('active'); }
    function closeModal() { modalOverlay.classList.remove('active'); }

    loginBtn.addEventListener('click', openModal);
    
    modalOverlay.addEventListener('click', (e) => { if (e.target === modalOverlay) closeModal(); });
  </script>
</body>

</html>
