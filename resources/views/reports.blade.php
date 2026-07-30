<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
            <span class="rounded-full bg-blue-100 px-3 py-1 text-sm font-medium text-blue-700">Reports Access</span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">Weekly Revenue</h3>
                    <p class="mt-2 text-sm text-gray-600">This report is only accessible to users with report permissions.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
