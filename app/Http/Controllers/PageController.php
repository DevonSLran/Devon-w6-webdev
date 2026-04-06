<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home() {
        $features = [
            ['title' => 'Studio Quality', 'description' => 'Professional DSLR cameras and studio lighting.'],
            ['title' => 'Instant Printing', 'description' => 'High-speed dye-sublimation printers in under 15 seconds.'],
            ['title' => 'Custom Templates', 'description' => 'Every event gets a personalized photo border.']
        ];
        return view('index', compact('features'));
    }

    public function about() {
        return view('about');
    }
public function services() {
        
        // You must assign the array to the $packages variable!
        $packages = [
            [
                'name' => 'Basic Snap', 
                'price' => 'Rp 1.500.000', 
                'features' => ['Unlimited Prints (2x6)', 'Standard Backdrop', 'Fun Props Set', 'Online Gallery']
            ],
            [
                'name' => 'Premium Joy', 
                'price' => 'Rp 2.500.000', 
                'features' => ['Unlimited Premium Prints (4x6)', 'Custom Premium Backdrop', 'Themed High-End Props', 'Boomerang & GIF Creation', 'Scrapbook Station']
            ],
            [
                'name' => 'Wedding VIP', 
                'price' => 'Rp 4.000.000', 
                'features' => ['Everything in Premium', '360 Video Booth Included', 'Custom Photo Template Design', 'Instant Social Media Sharing Kiosk', 'Idle Time (1 hour free)']
            ]
        ];

        // This line is required to send the data to your blade file
        return view('service', compact('packages'));
    }

    public function contact() {
        return view('contact');
    }
}