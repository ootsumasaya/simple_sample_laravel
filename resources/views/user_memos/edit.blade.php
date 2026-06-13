<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Memo編集') }}
        </h2>
    </x-slot>
    <div class='m-10'>
        <form action="{{ route('user_memos.update', ['user_memo'=>$user_memo]) }}" method="POST">
            @csrf
            @method('PATCH')
            <div>
                <label>内容</label>
                <textarea type="text" name="content" class="w-full border rounded py-2 px-4 h-32">{{ old('content', $user_memo->content) }}</textarea>
                @error('content')
                    <div style="color: red;">{{ $message }}</div>
                @enderror
            </div>
            <button
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold m-6 py-2 px-4 rounded"
                type="submit"
            >
                送信
            </button>
        </form>
    </div>
</x-app-layout>
