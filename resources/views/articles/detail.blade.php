<x-app-layout>
    <div class="container max-w-lg mx-auto py-4">

        @if(session("info"))
            <div class="p-3 border border-blue-700 bg-blue-500 text-blue-100 rounded mb-4">
                {{ session("info") }}
            </div>
        @endif

        <div class="rounded p-6 bg-gray-200 dark:bg-gray-800 dark:text-gray-200 mb-3">
            <b class="text-xl">{{ $article->title }}</b>
            <div class="text-gray-600 dark:text-gray-400">
                <b class="text-green-500 font-bold">
                    {{ $article->user->name }}
                </b>,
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
                    <b class="text-green-500">{{ $comment->user->name }}</b> -
                    {{ $comment->content }}

                    <div class="mt-3">
                        <a class="py-1 px-2 border border-red-500 rounded text-red-500 text-sm"
                            href="{{ url("/comments/delete/$comment->id") }}">
                            Delete
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            <form action="{{ url("/comments/create") }}" method="post">
                <input type="hidden" name="article_id" value="{{ $article->id }}">
                <textarea name="content" placeholder="Your comment..." class="border-gray-300 rounded-md w-full mb-1 bg-gray-300"></textarea>

                <div class="text-right mt-2">
                    <button type="submit" class="px-6 py-1 border border-indigo-700 text-white rounded-md">
                    Add Comment
                </button>
            </form>
        </div>
    </div>
</x-app-layout>