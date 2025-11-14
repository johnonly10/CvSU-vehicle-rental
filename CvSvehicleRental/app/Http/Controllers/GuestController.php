<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class GuestController extends Controller
{
    /**
     * Show the homepage with available cars, motors, and vans.
     */
    public function home()
    {
        $vehicleTypes = ['cars', 'motor', 'van'];
        $vehicles = [];
    
        foreach ($vehicleTypes as $type) {
            $vehicles[$type] = Car::where('vehicle_type', $type)
                                  ->where('status', 'available')
                                  ->take(6)
                                  ->get();
        }
    
        return view('home', [
            'cars' => $vehicles['cars'],
            'motors' => $vehicles['motor'],
            'vans' => $vehicles['van']
        ]);
    }
    

    /**
     * Show the location page.
     */
    public function location()
    {
        return view('location');
    }

    /**
     * Show the privacy policy page.
     */
    public function privacyPolicy()
    {
        return view('Privacy_Policy');
    }

    /**
     * Show the terms and conditions page.
     */
    public function termsConditions()
    {
        return view('Terms_Conditions');
    }

    public function about()
    {
        $team = [
            [
                'name' => 'Jovenrylloyd Villaor',
                'image' => 'placeholder-1.jpg',
                'description' => 'Passionate about software development and system integration, with a keen eye for innovative technological solutions.',
                'skills' => ['Software Development', 'System Integration', 'Problem Solving']
            ],
            [
                'name' => 'Aarol Hintay',
                'image' => 'placeholder-2.jpg',
                'description' => 'Analytical thinker with strong problem-solving skills and a deep understanding of IT infrastructure.',
                'skills' => ['Network Management', 'Cybersecurity', 'Data Analysis']
            ],
            [
                'name' => 'John Gener',
                'image' => 'placeholder-3.jpg',
                'description' => 'Tech enthusiast focused on emerging technologies and their practical applications in real-world scenarios.',
                'skills' => ['Cloud Computing', 'Emerging Technologies', 'Project Management']
            ],
            [
                'name' => 'Jenson Buenaventura',
                'image' => 'placeholder-4.jpg',
                'description' => 'Forward-thinking IT professional with a passion for exploring cutting-edge technological innovations.',
                'skills' => ['Software Engineering', 'UI/UX Design', 'Technology Innovation']
            ]
        ];
    
        return view('about-us', compact('team'));
    }

}
