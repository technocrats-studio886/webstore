<?php

use Livewire\Component;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    public array $items = [];
    public ?string $role = null;
    public string $tes = "tes";

    public function mount()
    {
        $this->role = Auth::user()?->getRoleNames()->first();
        $this->items = Item::select('id','name', 'description','price','image_path')->get()->toArray();
    }
};
?>

<div class="w-full flex flex-col justify-center items-center">
    {{-- Header --}}
    <header class="w-full text-sm mb-6 ">
        <button class="hidden max-md:block" id="menu"><i data-lucide="menu" class="text-black"></i></button>
        <div class="flex max-md:flex-col justify-center items-center max-md:items-start gap-60 max-md:hidden max-md:mt-3"
            id="navbar">
            {{-- <div class="text-lg w-32">
                       <h1>Technocrats Studio</h1>
               </div> --}}
               <div>
              
                <ul
                    class="flex dark:text-white items-center justify-center gap-20 text-center max-md:items-start font-medium text-lg max-md:flex-col">
                    <li><a href="#home">Home</a></li>
                    <li><a href="{{ route('template') }}">Products</a></li>
                    <li><a href="#contact">Contact Us</a></li>
                    <li><a href="#faq">FAQ</a></li>
                </ul>
            </div>
            @if (!$role)
    <a href="{{ route('login') }}">
        <x-button class="btn-primary">
            Sign In / Sign Up
        </x-button>
    </a>
@else
    <a href="{{ route('template') }}">
        <x-button class="btn-primary">
            Dashboard
        </x-button>
    </a>
@endif

            

        </div>
    </header>
    {{-- Home --}}
    <section class="pt-40 pb-60 text-center flex flex-col items-center justify-center headline max-md:pb-10 max-md:pt-12" id="home">
        <h1 class="dark:text-white text-8xl max-md:text-6xl font-bold w-4/6 text-center max-md:w-full">
            Empowering Innovation, Crafting Excellence
        </h1>
        <p class="mt-20 mb-10 max-md:mt-10 max-md:mb-5 heid text-2xl w-4xl text-gray-500  text-center max-md:w-full max-md:text-lg">At Technocrats Studio, we are dedicated to pushing the boundaries of what's possible in technology and design. Our team of experts is committed to delivering innovative solutions that drive growth and success for our clients.</p>
        <a href="#contact" class="bg-blue-500 text-white text-lg px-5 py-3 rounded max-md:text-base">
            Get Started
    </a>
    </section>

    {{-- Product --}}
    {{-- <section id="products" class="max-w-7xl">
    <h1 class="font-bold mb-5 text-2xl">Explore existing products</h1>
    <div class="grid grid-cols-4 gap-3">
        @foreach ($items as $item)
            @livewire(
                'item-card',
                [
                  'id' => $item['id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'image_path' => $item['image_path'],
                    'price' => $item['price']
                ],
                key('item-' . $loop->index)
            )
        @endforeach

    </div>
    </section> --}}
    {{-- Contact --}}
    <section class=" dark:text-white pt-10 pb-20 max-w-7xl max-md:w-full max-md:pt-0 max-md:pl-0" id="contact">
        <div class="flex flex-col  ">
            
                <h1 class="text-3xl font-bold mb-5 max-md:text-2xl fade-down">Let's Get Started</h1>
            
            <div class="flex items-start gap-20 max-md:flex-col max-md:gap-8">
                <div class="w-1/2 max-md:w-full fade-left">
                    <p class="text-gray-500 text-xl mb-5 max-md:text-base">We're excited to collaborate with you on your next project. Contact us today to discuss how we can help bring your vision to life.</p>
                    <div id="map"></div>
                </div>
                <div class="flex flex-col gap-2 max-md:gap-1 fade-right">
                    <p class="text-blue-500 text-2xl font-bold max-md:text-lg"> Get in touch with us</p>
                    <p class="font-bold text-xl max-md:text-base">Instagram</p>
                    <p class="text-lg max-md:text-base">Follow us for updates and insights. @technocrats_academy</p>
                    <p class="font-bold text-xl max-md:text-base">WhatsApp</p>
                    <p class="text-lg max-md:text-base">Chat with us directly. +6285212345678</p>
                    <p class="font-bold text-xl max-md:text-base">Email</p>
                    <p class="text-lg max-md:text-base">For any inquiries, please reach out to us at info@technocrats.studio</p>
                    <p class="font-bold text-xl max-md:text-base">Location</p>
                    <p class="text-lg max-md:text-base">Visit us at: </p>
                </div>
            </div>
        </div>
    </section>
    {{-- FAQ --}}
    <section class=" pt-20 pb-40 text-center max-md:pt-10 max-md:pb-10" id="faq">
        <div class="fade-down">
          <h2 class="text-blue-500 text-2xl font-medium max-md:text-lg">FAQ</h2>
          <h1 class="dark:text-white text-4xl font-extrabold mt-2 mb-10 max-md:text-2xl max-md:mb-5">
            Common Questions
          </h1>
        </div>
                          <div class="fade-up accordion w-5xl">
    <div class="accordion-item">
      <div class="accordion-header">What services do you offer?</div>
      <div class="accordion-body">
        <p>We offer a wide range of services including web development, mobile app development, UI/UX design, and digital marketing.</p>
      </div>
    </div>
  
    <div class="accordion-item">
      <div class="accordion-header">How can I get started with your company?</div>
      <div class="accordion-body">
        <p>Simply reach out to us through our contact page or email us at info@technocrats.studio. We'll get back to you within 24 hours.</p>
      </div>
    </div>
  
    <div class="accordion-item">
      <div class="accordion-header">What is your pricing structure?</div>
      <div class="accordion-body">
        <p>Our pricing varies depending on the scope and complexity of your project. We offer competitive rates and flexible payment options.</p>
      </div>
    </div>
      <div class="accordion-item">
      <div class="accordion-header">Do you provide ongoing support after project completion?</div>
      <div class="accordion-body">
        <p>Yes, we offer ongoing support and maintenance packages to ensure your project continues to perform optimally after completion.</p>
      </div>
    </div>
      <div class="accordion-item">
      <div class="accordion-header">How long does a typical project take to complete?</div>
      <div class="accordion-body">
        <p>The timeline for project completion varies based on the project's requirements. We work closely with our clients to establish realistic deadlines.</p>
      </div>
  </div>
  
                      </section>
    <footer class="max-md:text-sm dark:text-white text-center pt-6">
        © 2026 Technocrats Studio. All rights reserved.
    </footer>
</div>
