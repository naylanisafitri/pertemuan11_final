<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile Settings
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-screen-xl mx-auto px-6">

            {{-- Header Card --}}
            <div class="bg-gradient-to-r from-slate-500 to-blue-400 rounded-3xl shadow-xl p-8 mb-8 text-white">

                <h1 class="text-3xl font-bold">
                    Account Management
                </h1>

                <p class="mt-2 opacity-90">
                    Kelola informasi akun, keamanan password, dan pengaturan pengguna.
                </p>

            </div>

            {{-- Profile Information --}}
            <div class="bg-white rounded-3xl shadow-lg p-8 mb-8">

                <div class="border-b pb-4 mb-6">
                    <h3 class="text-2xl font-bold text-slate-800">
                        Profile Information
                    </h3>

                    <p class="text-gray-500 mt-1">
                        Perbarui nama dan alamat email akun Anda.
                    </p>
                </div>

                @include('profile.partials.update-profile-information-form')

            </div>

            {{-- Password --}}
            <div class="bg-white rounded-3xl shadow-lg p-8 mb-8">

                <div class="border-b pb-4 mb-6">
                    <h3 class="text-2xl font-bold text-slate-800">
                        Security Settings
                    </h3>

                    <p class="text-gray-500 mt-1">
                        Gunakan password yang kuat untuk menjaga keamanan akun.
                    </p>
                </div>

                @include('profile.partials.update-password-form')

            </div>

            {{-- Delete Account --}}
            <div class="bg-white rounded-3xl shadow-lg p-8">

                <div class="border-b pb-4 mb-6">
                    <h3 class="text-2xl font-bold text-red-600">
                        Delete Account
                    </h3>

                    <p class="text-gray-500 mt-1">
                        Penghapusan akun bersifat permanen dan tidak dapat dikembalikan.
                    </p>
                </div>

                @include('profile.partials.delete-user-form')

            </div>

        </div>
    </div>
</x-app-layout>