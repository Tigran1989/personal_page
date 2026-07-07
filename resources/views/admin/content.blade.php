<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Site Content</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6f8; color: #17202a; font-family: Arial, sans-serif; }
        header { background: #111827; color: #fff; padding: 20px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        header h1 { margin: 0; font-size: 22px; }
        header a { color: #fff; text-decoration: none; border: 1px solid rgba(255,255,255,.35); padding: 9px 12px; border-radius: 6px; }
        main { width: min(1180px, calc(100% - 32px)); margin: 28px auto; }
        .notice { padding: 14px 16px; border-radius: 8px; margin-bottom: 18px; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        .panel { background: #fff; border: 1px solid #d9dee5; border-radius: 8px; padding: 20px; margin-bottom: 18px; }
        .panel h2 { margin: 0 0 14px; font-size: 18px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        label { display: block; font-weight: 700; margin-bottom: 8px; }
        input[type="file"] { width: 100%; padding: 10px; border: 1px solid #cfd6df; border-radius: 6px; background: #fff; }
        textarea { width: 100%; min-height: 620px; resize: vertical; padding: 14px; border: 1px solid #cfd6df; border-radius: 6px; font-family: Consolas, Monaco, monospace; font-size: 14px; line-height: 1.45; color: #111827; }
        .image-preview { display: flex; align-items: center; gap: 12px; margin-top: 10px; color: #5f6b7a; font-size: 13px; }
        .image-preview img { width: 56px; height: 56px; border-radius: 6px; object-fit: cover; border: 1px solid #d9dee5; }
        .actions { display: flex; align-items: center; gap: 12px; }
        button { border: 0; background: #ff5730; color: #fff; padding: 12px 18px; border-radius: 6px; font-weight: 700; cursor: pointer; }
        .hint { color: #5f6b7a; font-size: 14px; margin-top: 8px; }
    </style>
</head>
<body>
    <header>
        <h1>Site Content Admin</h1>
        <a href="{{ route('home') }}">View site</a>
    </header>

    <main>
        @if (session('status'))
            <div class="notice success">{{ session('status') }}</div>
        @endif

        @if (isset($errors) && $errors->any())
            <div class="notice error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.content.update') }}" enctype="multipart/form-data">
            @csrf

            <section class="panel">
                <h2>Profile Images</h2>
                <div class="grid">
                    @foreach ($imageFields as $key => $label)
                        <div>
                            <label for="image_{{ $key }}">{{ $label }}</label>
                            <input id="image_{{ $key }}" type="file" name="images[{{ $key }}]" accept="image/*">
                            <div class="image-preview">
                                <img src="{{ asset(data_get($content, 'images.'.$key)) }}" alt="{{ $label }}">
                                <span>{{ data_get($content, 'images.'.$key) }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="panel">
                <h2>All Front Page Content</h2>
                <label for="content_json">Content JSON</label>
                <textarea id="content_json" name="content_json" spellcheck="false">{{ old('content_json', json_encode($content, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) }}</textarea>
                <div class="hint">Edit text, links, section titles, lists, services, resume items, pricing, blog cards, and contact details here. Keep valid JSON syntax.</div>
            </section>

            <div class="actions">
                <button type="submit">Save to MySQL</button>
            </div>
        </form>
    </main>
</body>
</html>
