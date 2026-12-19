<x-app-layout>
    <div class="container max-w-lg mx-auto py-4">
        <div class="rounded p-6 bg-gray-200 dark:bg-gray-800 dark:text-gray-200 mb-3">
            <b class="text-xl">{{ $article->title }}</b>
            <div class="text-gray-600 dark:text-gray-400">
                Category: {{ $article->category->name }},
                {{ $article->created_at->diffForHumans() }}
            </div>
            <p class="mt-3">
                {{ $article->body }}
            </p>

            <div class="mt-4 text-right">
                <a class="py-1 px-4 border border-red-500 rounded text-red-500"
                    href="{{ url("/articles/delete/$article->id") }}">
                    Delete
                </a>
            </div>
        </div>
        <div class="p-4 bg-gray-800">
            <h2 class="text-white mb-2 font-bold">Comment ({{ count($article->comments) }})</h2>
            @foreach ($article->comments as $comment)
                <div class="p-2 bg-gray-700 text-white mb-2">
                    {{ $comment->content }}
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>