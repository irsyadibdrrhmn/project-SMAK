<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>SMAK Seminari Yohanes Penginjil Asmat</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>

html{
scroll-behavior:smooth;
}

/* Ken Burns Zoom */
.slide{
animation: zoom 10s linear infinite;
}

@keyframes zoom{
0%{transform:scale(1)}
100%{transform:scale(1.1)}
}

</style>

</head>

<body class="bg-gray-100">

<!-- NAVBAR -->
<header class="bg-white shadow fixed w-full top-0 z-50 transition-all">

<div class="max-w-7xl mx-auto px-4">

<div class="flex justify-between items-center h-16">

<div class="flex items-center space-x-3">

<img 
src="images/logo1.jpg"
class="w-10 h-10 object-contain">

<h1 class="font-bold text-gray-800 text-lg">
SMAK Seminari Yohanes
</h1>

</div>

<nav class="hidden md:flex space-x-8 font-medium">

<a href="#home" class="hover:text-blue-600">Home</a>
<a href="#profil" class="hover:text-blue-600">Profil</a>
<a href="#berita" class="hover:text-blue-600">Berita</a>
<a href="#galeri" class="hover:text-blue-600">Galeri</a>
<a href="#kontak" class="hover:text-blue-600">Kontak</a>

</nav>

<button id="menu-btn" class="md:hidden text-2xl">
☰
</button>

</div>

</div>

<div id="mobile-menu" class="hidden md:hidden bg-white border-t">

<a href="#home" class="block px-6 py-3 hover:bg-gray-100">Home</a>
<a href="#profil" class="block px-6 py-3 hover:bg-gray-100">Profil</a>
<a href="#berita" class="block px-6 py-3 hover:bg-gray-100">Berita</a>
<a href="#galeri" class="block px-6 py-3 hover:bg-gray-100">Galeri</a>
<a href="#kontak" class="block px-6 py-3 hover:bg-gray-100">Kontak</a>

</div>

</header>


<!-- HERO SLIDER -->
<section id="home" class="pt-24">

<div class="relative w-full h-[600px] overflow-hidden">

<!-- Slides -->

<img src="images/sekolah1.jpeg"
class="slide absolute w-full h-[600px] object-cover opacity-100 transition-opacity duration-1000">

<img src="images/sekolah2.jpeg"
class="slide absolute w-full h-[600px] object-cover opacity-0 transition-opacity duration-1000">

<img src="images/sekolah3.jpeg"
class="slide absolute w-full h-[600px] object-cover opacity-0 transition-opacity duration-1000">

<img src="images/sekolah4.jpeg"
class="slide absolute w-full h-[600px] object-cover opacity-0 transition-opacity duration-1000">


<!-- Overlay -->
<div class="absolute inset-0 bg-black/50 flex items-center justify-center">

<div class="text-center text-white px-4">

<h2 class="text-4xl md:text-6xl font-bold mb-6" data-aos="fade-up">
SMAK Seminari Yohanes Penginjil Asmat
</h2>

<p class="max-w-xl mx-auto text-lg mb-6" data-aos="fade-up" data-aos-delay="200">
Unggul dalam akademik, berkarakter Injili, toleran dan kreatif
</p>

<a href="#profil"
class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold"
data-aos="fade-up"
data-aos-delay="400">
Tentang Sekolah
</a>

</div>

</div>


<!-- Prev Button -->
<button id="prev"
class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl">
❮
</button>

<!-- Next Button -->
<button id="next"
class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl">
❯
</button>


<!-- Indicator -->
<div class="absolute bottom-6 w-full flex justify-center space-x-3">

<span class="dot w-3 h-3 bg-white rounded-full"></span>
<span class="dot w-3 h-3 bg-white/50 rounded-full"></span>
<span class="dot w-3 h-3 bg-white/50 rounded-full"></span>
<span class="dot w-3 h-3 bg-white/50 rounded-full"></span>

</div>

</div>

</section>


<!-- PROFIL -->
<section id="profil" class="py-20 bg-white">

<div class="max-w-6xl mx-auto px-4">

<h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">
Profil Sekolah
</h2>

<p class="text-gray-600 text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
SMAK Seminari Yohanes Penginjil Asmat berada di bawah Yayasan
Fumiripits Asmat dan Keuskupan Agats.
</p>

<div class="grid md:grid-cols-2 gap-10">

<div class="bg-gray-50 p-6 rounded-xl shadow" data-aos="fade-right">

<h3 class="text-xl font-semibold mb-3">Visi</h3>

<p class="text-gray-600">
Unggul dalam akademik, berkarakter Injili, toleran dan kreatif.
</p>

</div>

<div class="bg-gray-50 p-6 rounded-xl shadow" data-aos="fade-left">

<h3 class="text-xl font-semibold mb-3">Misi</h3>

<ul class="list-disc ml-6 text-gray-600 space-y-2">

<li>Pembelajaran berkualitas</li>
<li>Membentuk karakter moral</li>
<li>Mengembangkan bakat seni</li>
<li>Menumbuhkan kepedulian sosial</li>

</ul>

</div>

</div>

</div>

</section>


<!-- BERITA -->
<section id="berita" class="py-20 bg-gray-100">

<div class="max-w-6xl mx-auto px-4">

<h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">
Portal Berita
</h2>

<div class="grid md:grid-cols-3 gap-8">

<div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden group" data-aos="zoom-in">

<img src="https://picsum.photos/400/250"
class="group-hover:scale-110 transition duration-500">

<div class="p-5">

<h3 class="font-semibold text-lg mb-2">
Kegiatan Sekolah
</h3>

<p class="text-gray-600 text-sm">
Kegiatan terbaru siswa SMAK Seminari Yohanes.
</p>

</div>

</div>


<div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden group" data-aos="zoom-in" data-aos-delay="150">

<img src="https://picsum.photos/401/250"
class="group-hover:scale-110 transition duration-500">

<div class="p-5">

<h3 class="font-semibold text-lg mb-2">
Prestasi Siswa
</h3>

<p class="text-gray-600 text-sm">
Prestasi siswa dalam berbagai perlombaan.
</p>

</div>

</div>


<div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden group" data-aos="zoom-in" data-aos-delay="300">

<img src="https://picsum.photos/402/250"
class="group-hover:scale-110 transition duration-500">

<div class="p-5">

<h3 class="font-semibold text-lg mb-2">
Pengumuman Sekolah
</h3>

<p class="text-gray-600 text-sm">
Informasi terbaru dari pihak sekolah.
</p>

</div>

</div>

</div>

</div>

</section>


<!-- GALERI -->
<section id="galeri" class="py-20 bg-white">

<div class="max-w-6xl mx-auto px-4">

<h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">
Galeri Sekolah
</h2>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">

<img src="https://picsum.photos/300/300" class="rounded-lg hover:scale-110 transition duration-500" data-aos="zoom-in">
<img src="https://picsum.photos/301/300" class="rounded-lg hover:scale-110 transition duration-500" data-aos="zoom-in">
<img src="https://picsum.photos/302/300" class="rounded-lg hover:scale-110 transition duration-500" data-aos="zoom-in">
<img src="https://picsum.photos/303/300" class="rounded-lg hover:scale-110 transition duration-500" data-aos="zoom-in">

</div>

</div>

</section>


<!-- KONTAK -->
<section id="kontak" class="py-20 bg-gray-100">

<div class="max-w-6xl mx-auto px-4">

<h2 class="text-3xl font-bold text-center mb-10" data-aos="fade-up">
Kontak Sekolah
</h2>

<div class="grid md:grid-cols-2 gap-10">

<div data-aos="fade-right">

<p class="mb-3">
📍 Jl. Pombai, Kampung Mbait, Distrik Agats,
Kab. Asmat, Papua Selatan 99777
</p>

<p class="mb-3">
📞 0852 1235 2411
</p>

<p>
📧 smakseminariyohanespenginjilas@gmail.com
</p>

</div>

<div data-aos="fade-left">

<iframe
class="w-full h-64 rounded"
src="https://maps.google.com/maps?q=agats%20asmat&t=&z=13&ie=UTF8&iwloc=&output=embed">
</iframe>

</div>

</div>

</div>

</section>


<footer class="bg-gray-800 text-white text-center py-6">

<p>
© 2026 SMAK Seminari Yohanes Penginjil Asmat
</p>

</footer>



<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
AOS.init({
duration:1000,
once:true
});
</script>


<!-- Mobile Menu -->
<script>

const btn=document.getElementById("menu-btn");
const menu=document.getElementById("mobile-menu");

btn.addEventListener("click",()=>{
menu.classList.toggle("hidden");
})

</script>


<!-- HERO SLIDER SCRIPT -->
<script>

let slideIndex=0;

const slides=document.querySelectorAll(".slide");
const dots=document.querySelectorAll(".dot");

function showSlide(n){

slides.forEach((slide)=>{
slide.style.opacity="0";
});

dots.forEach((dot)=>{
dot.classList.remove("bg-white");
dot.classList.add("bg-white/50");
});

slides[n].style.opacity="1";

dots[n].classList.remove("bg-white/50");
dots[n].classList.add("bg-white");

}

function nextSlide(){
slideIndex++;
if(slideIndex>=slides.length){slideIndex=0}
showSlide(slideIndex);
}

function prevSlide(){
slideIndex--;
if(slideIndex<0){slideIndex=slides.length-1}
showSlide(slideIndex);
}

document.getElementById("next").onclick=nextSlide;
document.getElementById("prev").onclick=prevSlide;

setInterval(nextSlide,3000);

</script>


</body>
</html>