<x-app-layout>
    <div class="container max-w-lg mx-auto py-4">
        @foreach ($articles as $article)
        <div class="rounded p-6 bg-gray-200 dark:bg-gray-800 dark:text-gray-200 mb-3">
            <b class="text-xl">{{ $article->title }}</b>
            <div class="text-gray-600 dark:text-gray-400">
                {{ $article->created_at->diffForHumans() }}
            </div>
            <p class="mt-3">
                {{ $article->body }}
            </p>
        </div>
    @endforeach
    </div>
</x-app-layout>