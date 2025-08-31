<x-guest-layout>
    <form method="POST" action="{{ route('driver.register.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- სახელი და გვარი -->
        <div>
            <x-input-label for="name" value="სახელი და გვარი" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" value="ელ.ფოსტა" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- ტელეფონი -->
        <div class="mt-4">
            <x-input-label for="phone" value="ტელეფონი" />
            <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" required />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- მართვის მოწმობის ფოტო -->
        <div class="mt-4">
            <x-input-label for="license_photo" value="მართვის მოწმობის ფოტო" />
            <input id="license_photo" type="file" name="license_photo" required />
            <x-input-error :messages="$errors->get('license_photo')" class="mt-2" />
        </div>

        <!-- მანქანის მოდელი -->
        <div class="mt-4">
            <x-input-label for="car_model" value="მანქანის მოდელი" />
            <x-text-input id="car_model" class="block mt-1 w-full" type="text" name="car_model" required />
            <x-input-error :messages="$errors->get('car_model')" class="mt-2" />
        </div>

        <!-- მანქანის წელი -->
        <div class="mt-4">
            <x-input-label for="car_year" value="მანქანის წელი" />
            <x-text-input id="car_year" class="block mt-1 w-full" type="text" name="car_year" required />
            <x-input-error :messages="$errors->get('car_year')" class="mt-2" />
        </div>

        <!-- მანქანის ფოტო -->
        <div class="mt-4">
            <x-input-label for="car_photo" value="მანქანის ფოტო" />
            <input id="car_photo" type="file" name="car_photo" required />
            <x-input-error :messages="$errors->get('car_photo')" class="mt-2" />
        </div>

        <!-- პაროლი -->
        <div class="mt-4">
            <x-input-label for="password" value="პაროლი" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- პაროლის დადასტურება -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="გაიმეორე პაროლი" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                რეგისტრაცია
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
