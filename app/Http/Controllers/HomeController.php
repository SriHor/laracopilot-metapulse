<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'hero' => [
                'title' => 'Transform Your Business with Premium Solutions',
                'subtitle' => 'Innovative technology solutions designed to accelerate growth and maximize efficiency',
                'cta' => 'Get Started Today',
                'features' => ['24/7 Support', 'Enterprise Security', 'Scalable Solutions']
            ],
            'services' => [
                [
                    'title' => 'Digital Transformation',
                    'description' => 'Modernize your business processes with cutting-edge technology',
                    'icon' => 'rocket'
                ],
                [
                    'title' => 'Cloud Solutions',
                    'description' => 'Secure, scalable cloud infrastructure for modern businesses',
                    'icon' => 'cloud'
                ],
                [
                    'title' => 'Data Analytics',
                    'description' => 'Turn your data into actionable business insights',
                    'icon' => 'chart'
                ]
            ],
            'stats' => [
                ['label' => 'Happy Clients', 'value' => '2,500+'],
                ['label' => 'Projects Completed', 'value' => '10,000+'],
                ['label' => 'Years Experience', 'value' => '15+'],
                ['label' => 'Team Members', 'value' => '200+']
            ]
        ];

        return view('welcome', compact('data'));
    }
}