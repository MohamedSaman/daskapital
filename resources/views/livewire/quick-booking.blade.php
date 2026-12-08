<form wire:submit="submit" novalidate class="space-y-4">
    <x-form-field id="quick-full-name" label="Your name" model="fullName" :error="$errors->first('fullName')" required autocomplete="name" />
    <x-form-field id="quick-phone" label="Phone" model="phone" type="tel" inputmode="tel" :error="$errors->first('phone')" required autocomplete="tel" />

    <x-form-footer prefix="quick" button="Call me back">
        <x-slot:note>We'll call you as soon as possible to arrange your free assessment.</x-slot:note>
    </x-form-footer>
</form>
