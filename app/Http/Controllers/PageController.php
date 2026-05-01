<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Halaman Home
    public function home()
    {
        $data = [
            'title' => 'Home',
            'welcome' => 'Selamat Datang di Website Kami'
        ];
        return view('home', compact('data'));
    }

    // Halaman About
    public function about()
    {
        $data = [
            'title' => 'About Us',
            'description' => 'Kami adalah perusahaan yang bergerak di bidang teknologi informasi',
            'vision' => 'Menjadi perusahaan teknologi terdepan di Indonesia',
            'mission' => 'Menyediakan solusi teknologi terbaik untuk customer'
        ];
        return view('about', compact('data'));
    }

    // Halaman Services
    public function services()
    {
        $services = [
            ['icon' => 'fas fa-code', 'title' => 'Web Development', 'desc' => 'Pembuatan website profesional'],
            ['icon' => 'fas fa-mobile-alt', 'title' => 'Mobile App', 'desc' => 'Aplikasi Android & iOS'],
            ['icon' => 'fas fa-database', 'title' => 'Database Management', 'desc' => 'Manajemen database terintegrasi'],
            ['icon' => 'fas fa-chart-line', 'title' => 'Digital Marketing', 'desc' => 'Strategi pemasaran digital']
        ];

        $data = [
            'title' => 'Our Services',
            'services' => $services
        ];
        
        return view('services', compact('data'));
    }

    // Halaman Portfolio
    public function portfolio()
    {
        $portfolios = [
            ['image' => 'portfolio1.jpg', 'title' => 'Project A', 'category' => 'Web App'],
            ['image' => 'portfolio2.jpg', 'title' => 'Project B', 'category' => 'Mobile App'],
            ['image' => 'portfolio3.jpg', 'title' => 'Project C', 'category' => 'UI/UX Design'],
            ['image' => 'portfolio4.jpg', 'title' => 'Project D', 'category' => 'E-commerce'],
            ['image' => 'portfolio5.jpg', 'title' => 'Project E', 'category' => 'Company Profile'],
            ['image' => 'portfolio6.jpg', 'title' => 'Project F', 'category' => 'CMS']
        ];

        $data = [
            'title' => 'Our Portfolio',
            'portfolios' => $portfolios
        ];
        
        return view('portfolio', compact('data'));
    }

    // Halaman Contact
    public function contact()
    {
        $data = [
            'title' => 'Contact Us',
            'address' => 'Jl. Contoh No. 123, Jakarta',
            'phone' => '+62 812 3456 7890',
            'email' => 'info@example.com',
            'social_media' => [
                'facebook' => 'facebook.com/example',
                'instagram' => 'instagram.com/example',
                'twitter' => 'twitter.com/example'
            ]
        ];
        
        return view('contact', compact('data'));
    }
}