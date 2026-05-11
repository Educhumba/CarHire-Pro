<x-website-layout>
    <div class="bg-gray-50 min-h-screen pt-24 pb-20">
        <div class="max-w-4xl mx-auto px-6">
            <!-- Header Section -->
            <div class="mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight">Profile Settings</h1>
                <p class="text-gray-600 mt-2 text-lg">Update your account information and security preferences.</p>
            </div>

            <div class="space-y-8">
                <!-- Update Profile Info -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="max-w-xl">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Profile Information
                        </h2>
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Update Password -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="max-w-xl">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Update Password
                        </h2>
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Delete Account -->
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8">
                    <div class="max-w-xl">
                        <h2 class="text-2xl font-bold text-red-600 mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v12m0 0l-5 4m0 0v13a2 2 0 002 2h1"/></svg>
                            Delete Account
                        </h2>
                        <p class="text-gray-500 mb-6">Once your account is deleted, all of its resources and data will be permanently deleted. Please download any data or information that you wish to retain.</p>
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-website-layout>
