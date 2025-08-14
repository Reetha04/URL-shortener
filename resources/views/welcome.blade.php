<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center mb-8">URL Shortener</h1>
        
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
            @if(session('short_url'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    <p>Your shortened URL:</p>
                    <a href="{{ session('short_url') }}" target="_blank" class="font-bold break-all">
                        {{ session('short_url') }}
                    </a>
                </div>
            @endif

            <form action="{{ route('shorten.url') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="original_url" class="block text-gray-700 mb-2">Enter URL to shorten:</label>
                    <input type="url" name="original_url" id="original_url" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md" 
                           placeholder="https://example.com" required>
                </div>
                <button type="submit" 
                        class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600">
                    Shorten URL
                </button>
            </form>
        </div>

        @if($urls->count() > 0)
        <div class="max-w-4xl mx-auto mt-8">
            <h2 class="text-xl font-semibold mb-4">Recently Shortened URLs</h2>
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Original URL</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Short URL</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clicks</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($urls as $url)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ $url->original_url }}" target="_blank" class="text-blue-500 hover:underline break-all">
                                    {{ $url->original_url }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ url('/'.$url->short_code) }}" target="_blank" class="text-blue-500 hover:underline">
                                    {{ url('/'.$url->short_code) }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $url->click_count }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>
</body>
</html>