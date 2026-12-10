{{--
  Contact page: Figma PUBA-Website › Contact v3 (219:4936), 1728px frame.
  Intro + message form → The PUBA secretariat (map) → Quick answers.
  Styles: resources/css/contact-page.css. Form: ContactController@store.
--}}
@php
    $contact = config('contact');
    // "tel:" links from the displayed numbers (TODO: these are still the Figma placeholders, see config/contact.php)
    $tel = fn (string $number) => 'tel:'.str_replace([' ', '-'], '', $number);
@endphp

<x-layouts.app title="Contact" description="Write to the PUBA secretariat about membership, events or partnerships, visit us in Dhanmondi, Dhaka, or call the 24/7 blood hotline.">
  <div class="contact-page">
    @include('contact.intro')
    @include('contact.find-us')
    @include('contact.quick-answers')
  </div>

  @push('head')
    @vite('resources/js/contact.js')
  @endpush
</x-layouts.app>
