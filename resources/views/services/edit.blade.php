<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $service ? 'Edit Service' : 'Create Service' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; color: #111827; background: #f9fafb; }
        .panel { background: white; border: 1px solid #d1d5db; border-radius: 0.75rem; padding: 1rem; max-width: 720px; }
        .grid { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        label { display: block; margin-bottom: 0.25rem; font-weight: 600; }
        input { width: 100%; padding: 0.65rem; border: 1px solid #d1d5db; border-radius: 0.5rem; box-sizing: border-box; }
        button { background: #111827; color: white; border: 0; border-radius: 0.5rem; padding: 0.75rem 1rem; font-weight: 600; cursor: pointer; }
        button:hover { background: #1f2937; }
        a { color: #2563eb; text-decoration: none; }
        .actions { margin-top: 1rem; display: flex; gap: 0.75rem; align-items: center; }
    </style>
</head>
<body>
    <div class="panel">
        <h1>{{ $service ? 'Edit Service' : 'Create Service' }}</h1>
        <form method="POST" action="{{ $service ? route('services.update', $service) : route('services.store') }}">
            @csrf
            @if ($service)
                @method('PUT')
            @endif

            <div class="grid">
                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $service?->name) }}" required>
                </div>
                <div>
                    <label for="duration">Duration (minutes)</label>
                    <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $service?->duration) }}" required>
                </div>
                <div>
                    <label for="price">Price (cents)</label>
                    <input id="price" name="price" type="number" min="0" value="{{ old('price', $service?->price) }}" required>
                </div>
            </div>

            <div class="actions">
                <button type="submit">{{ $service ? 'Update service' : 'Create service' }}</button>
                <a href="{{ route('services.index') }}">Back to services</a>
            </div>
        </form>
    </div>
</body>
</html>
