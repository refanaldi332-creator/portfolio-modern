@extends('layouts.app')

@section('content')

<nav class="fixed top-0 w-full bg-black/40 backdrop-blur-md border-b border-slate-800">

    <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

        <h1 class="text-xl font-bold text-cyan-400">
            Portofolio 
        </h1>

        <ul class="flex gap-6">
             <li><a href="#home">Home</a></li>
             <li><a href="#about">About</a></li>
             <li><a href="#projects">Projects</a></li>
             <li><a href="#contact">Contact</a></li>
        </ul>
    </div>

</nav>

<section class="min-h-screen flex items-center justify-center">

    <div class="text-center">

        <h2 class="text-cyan-400 mb-4">
            Halo, Saya
        </h2>

        <h1 class="text-6xl font-bold mb-4">
            Reifan Aldi Putra Faisa
        </h1>

        <p class="text-slate-400 text-xl max-w-2xl mx-auto">

            Mahasiswa Teknik Informatika Universitas Malikussaleh
            yang berfokus pada pengembangan website modern
            menggunakan Laravel.

        </p>

        <div class="mt-8">

            <a href="#"
               class="bg-cyan-500 text-black px-8 py-3 rounded-full font-semibold">

                Lihat Project

            </a>

        </div>

    </div>

</section>
<section id="about" class="py-24 bg-slate-900">

    <div class="max-w-6xl mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-12 items-center">

            <div>

                <img
                src="{{ asset('images/profile.jpeg') }}"
                alt="Profile"
                class="w-80 mx-auto rounded-3xl shadow-2xl border border-slate-700 object-cover"
>

            </div>

            <div>

                <h2 class="text-4xl font-bold text-cyan-400 mb-6">
                    Tentang Saya
                </h2>

                <p class="text-slate-300 leading-relaxed text-lg">

                    Saya adalah mahasiswa Teknik Informatika
                    Universitas Malikussaleh yang memiliki minat
                    besar dalam pengembangan website modern.

                    Saya senang mempelajari Laravel, PHP,
                    JavaScript, dan berbagai teknologi web
                    untuk membangun aplikasi yang cepat,
                    responsif, dan mudah digunakan.

                </p>

            </div>

        </div>

    </div>

</section>
<section id="skills" class="py-24">

    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-center text-4xl font-bold text-cyan-400 mb-14">
            Skills
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($skills as $skill)

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 text-center hover:border-cyan-400 transition duration-300">

                <h3 class="font-semibold text-lg">
                    {{ $skill }}
                </h3>

            </div>

            @endforeach

        </div>

    </div>

</section>
<section id="projects" class="py-24 bg-slate-900">

    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-center text-4xl font-bold text-cyan-400 mb-14">
            Projects
        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-slate-950 rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-400 hover:-translate-y-2 transition duration-300">
                <div class="h-48 bg-slate-800"></div>

                <div class="p-6">

                    <h3 class="text-xl font-bold mb-3">
                        Website Portfolio
                    </h3>

                    <p class="text-slate-400">
                        Website portofolio pribadi menggunakan Laravel dan Tailwind CSS.
                    </p>

                </div>

            </div>

            <div class="bg-slate-950 rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-400 hover:-translate-y-2 transition duration-300">

                <div class="h-48 bg-slate-800"></div>

                <div class="p-6">

                    <h3 class="text-xl font-bold mb-3">
                        Sistem Akademik
                    </h3>

                    <p class="text-slate-400">
                        Aplikasi manajemen data akademik berbasis web.
                    </p>

                </div>

            </div>

            <div class="bg-slate-950 rounded-2xl overflow-hidden border border-slate-800 hover:border-cyan-400 hover:-translate-y-2 transition duration-300">

                <div class="h-48 bg-slate-800"></div>

                <div class="p-6">

                    <h3 class="text-xl font-bold mb-3">
                        Sistem Inventaris
                    </h3>

                    <p class="text-slate-400">
                        Sistem pencatatan dan pengelolaan barang inventaris.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<section id="contact" class="py-24">

    <div class="max-w-4xl mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold text-cyan-400 mb-8">
            Contact Me
        </h2>

        <p class="text-slate-400 mb-10">
            Hubungi saya melalui platform berikut.
        </p>

        <div class="flex justify-center gap-6 flex-wrap">

            <a href="#"
               class="bg-cyan-500 text-black px-6 py-3 rounded-xl font-semibold">
                WhatsApp
            </a>

            <a href="#"
               class="bg-slate-800 px-6 py-3 rounded-xl font-semibold">
                GitHub
            </a>

            <a href="#"
               class="bg-slate-800 px-6 py-3 rounded-xl font-semibold">
                Email
            </a>

        </div>

    </div>

</section>
<footer class="bg-slate-950 border-t border-slate-800 py-8">

    <div class="max-w-6xl mx-auto px-6 text-center">

        <p class="text-slate-500">
            © 2026 Reifan Aldi Putra Faisa.
            Built with Laravel & Tailwind CSS.
        </p>

    </div>

</footer>
@endsection