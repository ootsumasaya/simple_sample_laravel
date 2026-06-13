<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Memo') }}
        </h2>
    </x-slot>
    <button
        class="bg-blue-500 hover:bg-blue-700 text-white font-bold m-6 py-2 px-4 rounded"
        type="button"
        onclick="location.href='{{ route('user_memos.create') }}'"
    >
        {{ __('新規登録') }}
    </button>
    <div class="py-12">
        @if ($memos->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                @foreach ($memos as $memo)
                    <div class="flex">
                        <div class="p-6 border-b flex-auto">
                            <p class="text-gray-800 whitespace-pre-wrap break-all line-clamp-3">{{ $memo->content }}</p>
                            <small class="text-gray-500">{{ $memo->created_at->format('Y-m-d H:i') }}</small>
                        </div>
                        <div class="flex-none">
                            <button
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold m-6 py-2 px-4 rounded"
                                type="button"
                                onclick="location.href='{{ route('user_memos.edit', ['user_memo'=>$memo]) }}'"
                            >
                                編集
                            </button>
                            <form action="{{ route('user_memos.destroy', ['user_memo'=>$memo]) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold m-6 py-2 px-4 rounded"
                                    type="submit"
                                    onclick="return confirm('このメモを削除してもよろしいですか？');"
                                >
                                    削除
                                </button>
                            </form>
                            <button
                                class="bg-green-500 hover:bg-green-700 text-white font-bold m-6 py-2 px-4 rounded"
                                type="button"
                                onclick="location.href='{{ route('user_memos.show', ['user_memo'=>$memo]) }}'"
                            >
                                詳細
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500">メモがありません</p>
        @endif
    </div>
</x-app-layout>
