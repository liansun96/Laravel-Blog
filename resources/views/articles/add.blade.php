<x-app-layout>
    <div class="container mx-auto max-w-lg mt-8">

        @if ($errors->any())
            <div class="p-3 border border-red-700 bg-red-500 text-red-100 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url("/articles/create") }}" method="post">
            <input type="text" placeholder="Title" name="title"
                class="border-gray-300 rounded-md w-full mb-2 bg-gray-300">
            <textarea name="body" placeholder="body" class="border-gray-300 rounded-md w-full mb-1 bg-gray-300"></textarea>
            <select name="category_id" class="border-gray-300 rounded-md w-full mb-2 bg-gray-300">
                <option value="1">News</option>
                <option value="2">Tech</option>
            </select>

            <div class="text-right mt-2">
                <button type="submit" class="px-8 py-2 bg-indigo-700 text-white rounded-md">
                Add Article
            </button>
            </div>
        </form>
    </div>
</x-app-layout>