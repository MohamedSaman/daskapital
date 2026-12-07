<form wire:submit="submit" novalidate class="space-y-4 rounded-2xl border border-rule bg-white p-6 sm:p-8">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <x-form-field id="book-full-name" label="Your name" model="fullName" :error="$errors->first('fullName')" required autocomplete="name" />
        <x-form-field id="book-business-name" label="Business name" model="businessName" :error="$errors->first('businessName')" required autocomplete="organization" />
        <x-form-field id="book-email" label="Email" model="email" type="email" :error="$errors->first('email')" required autocomplete="email" />
        <x-form-field id="book-phone" label="Phone" model="phone" type="tel" :error="$errors->first('phone')" required autocomplete="tel" />
    </div>
    <x-form-field id="book-books-method" label="How do you keep your books now?" model="booksMethod" as="select" :options="$booksMethods" placeholder="Select an option" :error="$errors->first('booksMethod')" required />
    <x-form-field id="book-help-needed" label="What do you need help with? (optional)" model="helpNeeded" as="textarea" :error="$errors->first('helpNeeded')" />

    <x-form-footer prefix="book" button="Book my free assessment">
        <x-slot:note>We'll contact you within {{ \App\Support\Copy::mark('[To confirm: reply time]') }} to arrange a time.</x-slot:note>
    </x-form-footer>
</form>
