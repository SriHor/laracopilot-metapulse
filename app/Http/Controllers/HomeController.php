<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'featured_events' => [
                [
                    'id' => 1,
                    'title' => 'Classical Music Concert',
                    'theater' => 'Grand Theater',
                    'date' => '2024-01-20',
                    'time' => '7:00 PM',
                    'price' => 1500,
                    'image' => 'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400'
                ],
                [
                    'id' => 2,
                    'title' => 'Shakespeare Drama Festival',
                    'theater' => 'Royal Theater',
                    'date' => '2024-01-21',
                    'time' => '6:30 PM',
                    'price' => 2000,
                    'image' => 'https://images.unsplash.com/photo-1507924538820-ede94a04019d?w=400'
                ],
                [
                    'id' => 3,
                    'title' => 'Contemporary Dance Show',
                    'theater' => 'Cultural Center',
                    'date' => '2024-01-22',
                    'time' => '8:00 PM',
                    'price' => 1200,
                    'image' => 'https://images.unsplash.com/photo-1518834107812-67bb7c58434?w=400'
                ]
            ],
            'theaters' => [
                [
                    'id' => 1,
                    'name' => 'Grand Theater',
                    'capacity' => 500,
                    'location' => 'Downtown Cultural District',
                    'description' => 'Premier venue for classical performances and orchestral concerts'
                ],
                [
                    'id' => 2,
                    'name' => 'Royal Theater',
                    'capacity' => 350,
                    'location' => 'Heritage Arts Quarter',
                    'description' => 'Intimate setting perfect for drama and theatrical performances'
                ],
                [
                    'id' => 3,
                    'name' => 'Cultural Center',
                    'capacity' => 800,
                    'location' => 'Modern Arts Complex',
                    'description' => 'Contemporary venue for dance, music, and multimedia shows'
                ]
            ]
        ];

        return view('welcome', compact('data'));
    }

    public function events()
    {
        $events = [
            [
                'id' => 1,
                'title' => 'Classical Music Concert',
                'theater' => 'Grand Theater',
                'date' => '2024-01-20',
                'time' => '7:00 PM',
                'price' => 1500,
                'available_seats' => 450,
                'description' => 'An evening of classical masterpieces performed by renowned musicians'
            ],
            [
                'id' => 2,
                'title' => 'Shakespeare Drama Festival',
                'theater' => 'Royal Theater',
                'date' => '2024-01-21',
                'time' => '6:30 PM',
                'price' => 2000,
                'available_seats' => 320,
                'description' => 'Experience the timeless works of Shakespeare in an intimate setting'
            ],
            [
                'id' => 3,
                'title' => 'Contemporary Dance Show',
                'theater' => 'Cultural Center',
                'date' => '2024-01-22',
                'time' => '8:00 PM',
                'price' => 1200,
                'available_seats' => 750,
                'description' => 'Modern dance performances showcasing innovative choreography'
            ]
        ];

        return view('events', compact('events'));
    }

    public function theaters()
    {
        $theaters = [
            [
                'id' => 1,
                'name' => 'Grand Theater',
                'capacity' => 500,
                'location' => 'Downtown Cultural District',
                'description' => 'Premier venue for classical performances and orchestral concerts',
                'facilities' => ['Air Conditioning', 'Parking', 'Wheelchair Access', 'Restaurant'],
                'upcoming_events' => 3
            ],
            [
                'id' => 2,
                'name' => 'Royal Theater',
                'capacity' => 350,
                'location' => 'Heritage Arts Quarter',
                'description' => 'Intimate setting perfect for drama and theatrical performances',
                'facilities' => ['Historic Architecture', 'Premium Seating', 'Bar', 'Gift Shop'],
                'upcoming_events' => 2
            ],
            [
                'id' => 3,
                'name' => 'Cultural Center',
                'capacity' => 800,
                'location' => 'Modern Arts Complex',
                'description' => 'Contemporary venue for dance, music, and multimedia shows',
                'facilities' => ['Modern Sound System', 'LED Screens', 'Cafeteria', 'Exhibition Hall'],
                'upcoming_events' => 4
            ]
        ];

        return view('theaters', compact('theaters'));
    }

    public function booking($event)
    {
        $eventData = [
            'id' => $event,
            'title' => 'Classical Music Concert',
            'theater' => 'Grand Theater',
            'date' => '2024-01-20',
            'time' => '7:00 PM',
            'price' => 1500,
            'available_seats' => 450
        ];

        return view('booking', compact('eventData'));
    }

    public function storeBooking(Request $request)
    {
        // In a real application, this would save to database
        return redirect()->route('booking.success');
    }

    public function bookingSuccess()
    {
        return view('booking-success');
    }
}