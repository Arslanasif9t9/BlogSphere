<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        // Contact information
        $contactInfo = [
            'email' => 'contact@blogsphere.com',
            'phone' => '+1 (555) 0123',
            'address' => [
                'street' => '123 Blog Street',
                'city' => 'San Francisco',
                'state' => 'CA',
                'zip' => '94105',
                'country' => 'United States'
            ],
            'office_hours' => [
                'weekdays' => '9:00 AM - 6:00 PM',
                'saturday' => '10:00 AM - 4:00 PM',
                'sunday' => 'Closed'
            ],
            'social_media' => [
                'facebook' => '#',
                'twitter' => '#',
                'instagram' => '#',
                'linkedin' => '#'
            ]
        ];

        // FAQ data
        $faqs = [
            [
                'question' => 'How long does it take to get a response?',
                'answer' => 'We typically respond to all inquiries within 24 hours during business days. For urgent matters, please call us directly.'
            ],
            [
                'question' => 'Do you accept guest posts?',
                'answer' => 'Yes! We welcome quality guest contributions. Please mention "Guest Post" in your subject line and include writing samples.'
            ],
            [
                'question' => 'Can I advertise on your website?',
                'answer' => 'We offer various advertising opportunities. Please select "Advertising" in the contact form subject for faster processing.'
            ],
            [
                'question' => 'Do you have a media kit?',
                'answer' => 'Yes, we provide a comprehensive media kit for potential advertisers and partners. Request it through the contact form.'
            ]
        ];

        return view('contact', compact('contactInfo', 'faqs'));
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10'
        ]);

        // In a real application, you would:
        // 1. Save to database
        // 2. Send email notification
        // 3. Maybe send auto-responder

        // For now, we'll just return success
        return back()->with('success', 'Thank you! Your message has been sent successfully. We\'ll get back to you within 24 hours.');
    }
}