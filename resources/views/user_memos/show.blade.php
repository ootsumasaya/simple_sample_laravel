<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Memo詳細') }}
        </h2>
    </x-slot>
    <div class='m-10'>
        <p class="whitespace-pre-wrap break-all">{{ $user_memo->content }}</p>
        <p class="text-gray-500">{{ $user_memo->created_at->format('Y-m-d H:i') }}</p>
    </div>
</x-app-layout>
