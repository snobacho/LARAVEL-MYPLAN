<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('About') }}
        </h2>
    </x-slot>

    <div class="max-w-lg mx-auto py-10">


        <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
            @csrf

            <!-- სახელი -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">სახელი</label>
                <input type="text" name="name"
                       class="w-full border border-gray-300 rounded-lg p-2 
                              focus:outline-none focus:ring-2 focus:ring-blue-500 
                              focus:border-blue-500"
                       required>
            </div>

            <!-- ელ-ფოსტა -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">ელ-ფოსტა</label>
                <input type="email" name="email"
                       class="w-full border border-gray-300 rounded-lg p-2 
                              focus:outline-none focus:ring-2 focus:ring-blue-500 
                              focus:border-blue-500"
                       required>
            </div>

            <!-- შეტყობინება -->
            <div>
                <label class="block text-gray-700 font-medium mb-1">შეტყობინება</label>
                <textarea name="user_message" rows="5"
                          class="w-full border border-gray-300 rounded-lg p-2 
                                 focus:outline-none focus:ring-2 focus:ring-blue-500 
                                 focus:border-blue-500"
                          required></textarea>
            </div>

            <!-- ღილაკი -->
            <button type="submit" style="border: 2px solid black; color: black;"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 
                           rounded-lg font-semibold transition">
                გაგზავნა
            </button>
        </form>
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
    </div>
</x-app-layout>
