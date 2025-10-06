<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = [
            [
                'title' => 'UI Design',
                'description' => 'Desain antarmuka aplikasi kesuburan tanah untuk mendukung petani dalam memantau kualitas dan tingkat kesuburan lahan secara digital. Fokus pada kemudahan penggunaan dan visualisasi data.',
                'image' => 'ui.png',
                'link' => '#'
            ],
            [
                'title' => 'FrontEnd Aplikasi Mobile',
                'description' => 'Aplikasi mobile perkantoran yang mempermudah pengelolaan jadwal, pembagian tugas, dan kolaborasi tim. Dibangun dengan fokus pada produktivitas, navigasi intuitif, dan tampilan profesional.',
                'image' => 'teams.png',
                'link' => '#'
            ],
            [
                'title' => 'FrontEnd Unity',
                'description' => 'Game horor 3D dengan nuansa mencekam dan visual yang imersif, dikembangkan menggunakan Unity. Fokus pada pembuatan antarmuka interaktif, integrasi UI dalam lingkungan 3D, serta pengalaman pemain yang menegangkan.',
                'image' => 'nightshift2.jpg',
                'link' => '#'
            ]
        ];

        

        return view('home', compact('sliders'));
    }
}

