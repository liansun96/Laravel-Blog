<x-app-layout>
    <div class="container max-w-lg mx-auto py-4">
        <div class="mb-4">
            {{ $articles->links() }}
        </div>

        @if(session("info"))
            <div class="p-3 border border-blue-700 bg-blue-500 text-blue-100 rounded mb-4">
                {{ session("info") }}
            </div>
        @endif

        @foreach ($articles as $article)
            <div class="rounded p-6 bg-gray-200 dark:bg-gray-800 dark:text-gray-200 mb-3">
                <b class="text-xl">{{ $article->title }}</b>

                <div class="text-gray-600 dark:text-gray-400">
                    <b class="text-green-500 font-bold">
                        {{ $article->user->name }}
                    </b>,
                    Category: {{ $article->category->name }},
                    Comment: {{ count($article->comments) }},
                    {{ $article->created_at->diffForHumans() }}
                </div>
                
                <p class="mt-3">
                    {{ $article->body }}
                </p>

                <div class="mt-2 text-right">
                    <a class="text-indigo-400"
                        href="{{ url("/articles/detail/$article->id") }}">
                        View Detail
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>