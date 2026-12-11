{{--
  Contact page, from contact.html (Figma 219:4936):
  intro + message form + photo → secretariat map card.
--}}
<x-layouts.app title="Contact" description="Write to the PUBA secretariat, find our office in Dhaka, or call the blood hotline.">
  <div class="contact">
    @include('contact.intro')
    @include('contact.find-us')
  </div>

  @push('scripts')
    @include('contact.form-script')
  @endpush
</x-layouts.app>
