<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-700">
                Welcome back, {{ $user->name }}
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Active Sessions</p>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">12</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Revenue</p>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">$24.8k</p>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Tasks Due</p>
                    <p class="mt-4 text-3xl font-semibold text-gray-900">5</p>
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('reports') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white">Open Reports</a>
                        @if ($user->hasPermission('manage-users'))
                            <a href="{{ route('admin') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">Open Admin</a>
                        @endif
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-semibold text-gray-900">Role Access</h3>
                    <p class="mt-2 text-sm text-gray-600">You currently have access to the dashboard and any assigned permissions.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
