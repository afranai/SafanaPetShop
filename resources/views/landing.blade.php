<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Random Shot Pool and Cafe</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body{
            font-family: 'Poppins';
        }
        h1, h2, h3 {
            font-family: 'Bebas Neue';
        }
    </style>
</head>
<body class="bg-black text-white min-h-[200vh]">

<!-- Navbar -->
  <header class="fixed top-0 left-0 w-full bg-black/25 backdrop-blur-lg z-50">
    <div class="max-w-6xl mx-auto flex items-center justify-between px-0 py-3">
      <div class="flex items-center gap-3">
        <h1 class="text-5xl font-medium">RS</h1>
        <h2 class="text-xl font-medium leading-none tracking-wide">Random Shot<br>Pool and Cafe</h2>
      </div>

      <nav class="hidden md:flex gap-12 text-sm">
        <a href="#home" class="hover:text-gray-500">Beranda</a>
        <a href="#reservasi" class="hover:text-gray-500">Reservasi</a>
        <a href="#cafe" class="hover:text-gray-500">Cafe</a>
        <a href="#tentang" class="hover:text-gray-500">Tentang Kami</a>
        <a href="#kontak" class="hover:text-gray-500">Kontak Kami</a>
      </nav>

      <div class="flex gap-2">
        <button class="bg-gray-700 px-3 py-1 rounded-md text-sm hover:bg-gray-500 transition">Masuk</button>
        <button class="bg-white text-black px-3 py-1 rounded-md text-sm hover:bg-gray-300 transition">Daftar</button>
      </div>
    </div>
  </header>

<!-- Hero Section Start -->
<section id="beranda" 
    class="relative py-24 md:py-32 bg-[url('{{ asset('images/bglanding.png') }}')]
           bg-cover bg-center">
    <div class="container pt-24 mx-auto relative z-10">
        <div class="flex flex-wrap">
            <div class="w-full self-center px-10">
                <h1 class="text-white text-center text-9xl">RANDOM SHOT<br>POOL AND CAFE</h1>

                <div class="mt-8 flex justify-center mb-48">
                    <a href="#layanan" class="bg-gray-100/50 text-white px-5 py-2 rounded-md text-base font-medium 
                    hover:bg-black/75 transition shadow-lg">Lihat Layanan</a>
            </div>
        </section>
<section id="layanan" class="pt-20 pb-20 px-0 text-white">
    <div class="max-w-4xl mx-auto">
        <h2 class="text-5xl text-center mb-20">Kenapa Harus Random Shot Pool and Cafe?</h2>
    <div class="space-y-24">
        <div class="flex flex-col md:flex-row gap-6 items-center bg-white p-4 rounded-xl shadow-xl">
            <div class="w-full md:w-1/2">
                <img src="{{ asset('images/foto1.png') }}" alt="Orang Main Biliar" class="w-full h-auto rounded-md">
            </div>
            <div class="w-full md:w-1/2 text-justify">
                    <p class="text-xl font-semibold text-black">Rasakan pengalaman seru bermain biliar sambil menikmati suasana 
                        santai dan nyaman di Random Shot Pool and Cafe. Tempat ini bukan cuma sekadar arena biliar, tapi juga spot 
                        nongkrong ideal buat lepas penat setelah aktivitas seharian. Random Shot Pool and Cafe adalah pilihan pas buat ngumpul bareng teman, seru-seruan bareng komunitas, 
                        atau sekadar ngopi sambil nonton pertandingan biliar yang seru.</p>
                </div>
            </div>
    <div class="space-y-24">
        <div class="flex flex-col md:flex-row-reverse gap-6 items-center bg-white p-4 rounded-xl shadow-xl">
            <div class="w-full md:w-1/2">
                <img src="{{ asset('images/foto2.png') }}" alt="Orang Main Biliar" class="w-full h-auto rounded-md">
            </div>
            <div class="w-full md:w-1/2 text-justify">
                    <p class="text-xl font-semibold text-black">Random Shot Pool and Cafe dilengkapi dengan meja biliar berstandar tinggi yang bikin permainan makin seru dan nyaman. Area cafenya 
                        juga luas banget, cocok buat nongkrong rame-rame atau santai sendiri. Ditambah lagi dengan pelayanan yang ramah dan suasana hangat, dijamin bikin siapa pun 
                        betah berlama-lama di sini.</p>
                </div>
            </div>
    <div class="space-y-24">
        <div class="flex flex-col md:flex-row gap-6 items-center bg-white p-4 rounded-xl shadow-xl">
            <div class="w-full md:w-1/2">
                <img src="{{ asset('images/foto3.png') }}" alt="Orang Main Biliar" class="w-full h-auto rounded-md">
            </div>
            <div class="w-full md:w-1/2 text-justify">
                    <p class="text-xl font-semibold text-black">Ga cuma soal biliar aja, Random Shot Pool and Cafe juga punya menu cafe yang lengkap banget buat nemenin waktu santaimu. Mulai dari 
                        kopi panas yang aromanya ngangenin, sampai camilan ringan buat teman ngobrol bareng temen-temen. Pokoknya, mau datang buat main, nongkrong, atau sekadar nyari 
                        suasana baru, semuanya bisa di Random Shot Pool and Cafe!</p>
                </div>
            </div>


<footer class="bg-black py-12 border-t border-gray-700">
    <div class="max-w-4xl mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            
            <div class="mb-8 md:mb-0">
                
                <div class="flex items-center gap-3 text-white">
                    <div class="max-w-6xl mx-auto flex items-center justify-between px-0 py-3">
                    <div class="flex items-center gap-3">
                    <h1 class="text-5xl font-medium">RS</h1>
                    <h2 class="text-xl font-medium leading-none tracking-wide">Random Shot<br>Pool and Cafe</h2>
                     <p class="text-gray-400 text-sm mt-4 ml-[10px] font-['Poppins']">
                    Perumahan indogreen Blok D1 No 1,<br>
                    Gunung Sari, Citeureup, Bogor, Indonesia
                </p>
                    </div>
                </div>
                
               
            </div>

</body>
</html>