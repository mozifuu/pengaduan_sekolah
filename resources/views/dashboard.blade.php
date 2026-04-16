<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>School Application Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght;600&display=swap" rel="stylesheet">
  <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    }
    body{
        display:flex;
        min-height:100vh;
        background:#e5eade;
    }

    .sidebar{
      width:240px;
      border-radius: 0 50px 0 0;
      background:#99AD7A;
      color:#fff;
      display:flex;
      flex-direction:column;
      padding:1.5rem;
    }
    .logo{
      font-size:1.8rem;
      font-weight:600;
      margin-bottom:2rem;
    }

    .nav a{
      display:block;
      padding:.8rem 0;
      color:#e8f5e9;
      text-decoration:none;
      margin:.4rem 0;
      font-size: 18px;
    }

    .nav a:hover{
        color: #6a7c50;
    }

    .auth{
      margin-top:auto;
      padding-top:1rem;
      border-top:1px solid #c2d3b5;
    }
    .auth button{
      width:100%;
      padding:.6rem;
      background:#7e925f;
      color:#fff;
      border:none;
      border-radius:4px;
      font-weight:600;
      cursor:pointer;
    }
    .auth button:hover{
      background:#6a7c50;
    }

    /* Main content */
    .main{
        flex:1;
        padding:2rem;
    }

    .card{
      background: linear-gradient(white, #e5eade);
      padding:1.5rem;
      border-radius: 30px 30px 5px 5px;
      padding: -10px 20px;
    }
    .card h2{color:#99AD7A;margin-bottom:.8rem;}

  </style>
</head>
<body>
  <aside class="sidebar">
    <div class="logo">Pengajuan Sekolah</div>
    <nav class="nav">
      <a href="#">Dashboard</a>
      <a href="#">Pengajuan Baru</a>
      <a href="#">Riwayat Pengajuan</a>
      <a href="#">Pengaturan</a>
    </nav>
    <div class="auth">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
      </form>
    </div>
  </aside>

  <section class="main">
    <div class="card">
      <h2>Selamat datang, <strong>{{ Auth::user()->nama }}</strong></h2>
      <p>Di dashboard aplikasi sekolah. Pilih menu di sebelah kiri untuk mengelola pengajuan.</p>
    </div>
  </section>
</body>
</html>
