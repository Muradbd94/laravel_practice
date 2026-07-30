<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Panel</h2>
            <span class="rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-700">Restricted</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Managed Users</p>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">24</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Security Events</p>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">8</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">System Health</p>
                    <p class="mt-4 text-3xl font-semibold text-green-600">Stable</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
