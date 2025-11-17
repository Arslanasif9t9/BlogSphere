@extends('layouts.app')

@section('title', 'Contact BlogSphere - Get in Touch | Collaboration & Support')

@section('content')
    <!-- Breadcrumb -->
    <section class="bg-white py-4 border-b">
        <div class="container mx-auto px-4">
            <nav class="flex text-sm" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary transition-colors">Home</a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                            <span class="text-primary font-medium">Contact Us</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-serif font-bold mb-6">Get In Touch</h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Contact Information -->
                <div class="lg:col-span-1">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-6">Let's Start a Conversation</h2>
                    <p class="text-lg text-gray-600 mb-8">
                        Have questions about our content? Interested in collaborating? We're here to help and value your feedback. Reach out to us through any of the channels below.
                    </p>
                    
                    <div class="space-y-6">
                        <!-- Email -->
                        <div class="flex items-start">
                            <div class="bg-primary rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-envelope text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Email Us</h3>
                                <p class="text-gray-600 mb-1">For general inquiries and feedback</p>
                                <a href="mailto:{{ $contactInfo['email'] }}" class="text-primary hover:text-secondary transition-colors font-medium">{{ $contactInfo['email'] }}</a>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="flex items-start">
                            <div class="bg-green-500 rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-phone text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Call Us</h3>
                                <p class="text-gray-600 mb-1">Mon-Fri from 9am to 6pm</p>
                                <a href="tel:{{ $contactInfo['phone'] }}" class="text-primary hover:text-secondary transition-colors font-medium">{{ $contactInfo['phone'] }}</a>
                            </div>
                        </div>
                        
                        <!-- Office -->
                        <div class="flex items-start">
                            <div class="bg-accent rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-map-marker-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Visit Our Office</h3>
                                <p class="text-gray-600 mb-1">
                                    {{ $contactInfo['address']['street'] }}<br>
                                    {{ $contactInfo['address']['city'] }}, {{ $contactInfo['address']['state'] }} {{ $contactInfo['address']['zip'] }}<br>
                                    {{ $contactInfo['address']['country'] }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Social Media -->
                        <div class="flex items-start">
                            <div class="bg-purple-500 rounded-full p-3 mr-4 mt-1">
                                <i class="fas fa-share-alt text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold mb-2">Follow Us</h3>
                                <p class="text-gray-600 mb-3">Stay connected on social media</p>
                                <div class="flex space-x-4">
                                    <a href="{{ $contactInfo['social_media']['facebook'] }}" class="text-gray-400 hover:text-primary transition-colors text-xl">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="{{ $contactInfo['social_media']['twitter'] }}" class="text-gray-400 hover:text-primary transition-colors text-xl">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="{{ $contactInfo['social_media']['instagram'] }}" class="text-gray-400 hover:text-primary transition-colors text-xl">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <a href="{{ $contactInfo['social_media']['linkedin'] }}" class="text-gray-400 hover:text-primary transition-colors text-xl">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-light rounded-2xl p-8">
                        <h3 class="text-2xl font-bold mb-6">Send Us a Message</h3>
                        
                        @if(session('success'))
                        <div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                        @endif
                        
                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- First Name -->
                                <div>
                                    <label for="first-name" class="block text-gray-700 font-medium mb-2">First Name *</label>
                                    <input type="text" id="first-name" name="first_name" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors"
                                           value="{{ old('first_name') }}">
                                    @error('first_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <!-- Last Name -->
                                <div>
                                    <label for="last-name" class="block text-gray-700 font-medium mb-2">Last Name *</label>
                                    <input type="text" id="last-name" name="last_name" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors"
                                           value="{{ old('last_name') }}">
                                    @error('last_name')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-gray-700 font-medium mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" required 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors"
                                       value="{{ old('email') }}">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Subject -->
                            <div>
                                <label for="subject" class="block text-gray-700 font-medium mb-2">Subject *</label>
                                <select id="subject" name="subject" required 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors">
                                    <option value="" disabled selected>Select a topic</option>
                                    <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>General Inquiry</option>
                                    <option value="collaboration" {{ old('subject') == 'collaboration' ? 'selected' : '' }}>Collaboration</option>
                                    <option value="feedback" {{ old('subject') == 'feedback' ? 'selected' : '' }}>Feedback</option>
                                    <option value="technical" {{ old('subject') == 'technical' ? 'selected' : '' }}>Technical Support</option>
                                    <option value="advertising" {{ old('subject') == 'advertising' ? 'selected' : '' }}>Advertising</option>
                                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('subject')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Message -->
                            <div>
                                <label for="message" class="block text-gray-700 font-medium mb-2">Message *</label>
                                <textarea id="message" name="message" rows="6" required 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-colors"
                                          placeholder="Tell us how we can help you...">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Submit Button -->
                            <div>
                                <button type="submit" class="bg-primary text-white font-bold px-8 py-3 rounded-lg hover:bg-secondary transition-colors w-full md:w-auto">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-12 md:py-16 bg-light">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Common Questions</h2>
                    <p class="text-lg text-gray-600">Quick answers to frequently asked questions</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($faqs as $faq)
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="text-xl font-bold mb-3 flex items-center">
                            <i class="fas fa-question-circle text-primary mr-3"></i>
                            {{ $faq['question'] }}
                        </h3>
                        <p class="text-gray-600">{{ $faq['answer'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-12 md:py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-dark mb-4">Find Us</h2>
                <p class="text-lg text-gray-600">Visit our office or connect with us remotely</p>
            </div>
            
            <div class="bg-light rounded-2xl p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Office Hours -->
                    <div class="lg:col-span-1">
                        <h3 class="text-2xl font-bold mb-6">Office Hours</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between border-b border-gray-200 pb-3">
                                <span class="font-medium">Monday - Friday</span>
                                <span class="text-gray-600">{{ $contactInfo['office_hours']['weekdays'] }}</span>
                            </div>
                            <div class="flex justify-between border-b border-gray-200 pb-3">
                                <span class="font-medium">Saturday</span>
                                <span class="text-gray-600">{{ $contactInfo['office_hours']['saturday'] }}</span>
                            </div>
                            <div class="flex justify-between border-b border-gray-200 pb-3">
                                <span class="font-medium">Sunday</span>
                                <span class="text-gray-600">{{ $contactInfo['office_hours']['sunday'] }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-8 p-4 bg-primary bg-opacity-10 rounded-lg border border-primary border-opacity-20">
                            <h4 class="font-bold text-primary mb-2">Emergency Contact</h4>
                            <p class="text-gray-600 text-sm">For urgent technical issues outside business hours, email <a href="mailto:support@blogsphere.com" class="text-primary hover:underline">support@blogsphere.com</a></p>
                        </div>
                    </div>
                    
                    <!-- Map Placeholder -->
                    <div class="lg:col-span-2">
                        <div class="bg-gradient-to-br from-blue-100 to-indigo-200 rounded-xl h-80 flex items-center justify-center">
                            <div class="text-center">
                                <i class="fas fa-map-marked-alt text-5xl text-primary mb-4"></i>
                                <h3 class="text-xl font-bold text-dark mb-2">Interactive Map</h3>
                                <p class="text-gray-600">Map integration would appear here</p>
                                <button class="mt-4 bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition-colors">
                                    View on Google Maps
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 md:py-16 bg-gradient-to-r from-primary to-secondary text-white">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Ready to Collaborate?</h2>
                <p class="text-xl mb-8 opacity-90">Let's work together to create amazing content and reach new audiences</p>
                
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('contact.store') }}" class="bg-accent text-dark font-bold px-6 py-3 rounded-lg hover:bg-yellow-500 transition-colors">Start a Project</a>
                    <a href="{{ route('contact.store') }}" class="bg-white text-primary font-bold px-6 py-3 rounded-lg hover:bg-gray-100 transition-colors">Become a Writer</a>
                </div>
            </div>
        </div>
    </section>




    <script>
    // Mobile Menu Toggle
    document.getElementById('mobile-menu-button')?.addEventListener('click', function() {
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenu.classList.toggle('hidden');
    });

    // Auto-hide success message after 5 seconds
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 5000);
    }

    // Form validation styling
    const form = document.querySelector('form');
    const inputs = form?.querySelectorAll('input, select, textarea');
    
    inputs?.forEach(input => {
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.classList.add('border-red-300');
            } else {
                this.classList.remove('border-red-300');
            }
        });
    });
</script>
@endsection