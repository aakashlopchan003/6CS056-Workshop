@props(['type' => 'success'])

@if(session($type))
    <div role="alert"
         class="mb-4 rounded-md border px-4 py-3 text-sm {{ $type === 'success' ? 'border-green-200 bg-green-50 text-green-800' : 'border-red-200 bg-red-50 text-red-800' }}">
        {{ session($type) }}
    </div>
@endif