<form wire:submit="submit" novalidate class="space-y-4 rounded-2xl border border-rule bg-white p-6 sm:p-8">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <x-form-field id="contact-full-name" label="Your name" model="fullName" :error="$errors->first('fullName')" required autocomplete="name" />
        <x-form-field id="contact-business-name" label="Business name" model="businessName" :error="$errors->first('businessName')" required autocomplete="organization" />
        <x-form-field id="contact-email" label="Email" model="email" type="email" :error="$errors->first('email')" required autocomplete="email" />
        <x-form-field id="contact-phone" label="Phone" model="phone" type="tel" :error="$errors->first('phone')" autocomplete="tel" />
    </div>
    <x-form-field id="contact-message" label="Message" model="message" as="textarea" :error="$errors->first('message')" required />

    <x-form-footer prefix="contact" button="Send message" />
</form>
