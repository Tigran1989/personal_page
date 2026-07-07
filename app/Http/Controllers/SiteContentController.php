<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    public function show(): View
    {
        return view('welcome', [
            'content' => SiteContent::get(),
        ]);
    }

    public function edit(): View
    {
        return view('admin.content', [
            'content' => SiteContent::get(),
            'imageFields' => SiteContent::imageFields(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'content_json' => ['required', 'string'],
            'images' => ['array'],
            'images.*' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,image/svg+xml', 'max:4096'],
        ]);

        $decoded = json_decode($validated['content_json'], true);

        if (! is_array($decoded)) {
            return back()
                ->withErrors(['content_json' => 'The content JSON is invalid.'])
                ->withInput();
        }

        $content = SiteContent::merge(SiteContent::defaults(), $decoded);

        foreach (SiteContent::imageFields() as $key => $label) {
            $file = $request->file("images.$key");

            if (! $file || ! $file->isValid()) {
                continue;
            }

            $extension = $file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg';
            $filename = Str::slug($key).'-'.now()->format('YmdHis').'.'.$extension;
            $file->move(public_path('uploads/content'), $filename);

            $content['images'][$key] = 'uploads/content/'.$filename;
        }

        SiteContent::save($content);

        return redirect()
            ->route('admin.content.edit')
            ->with('status', 'Content saved successfully to MySQL.');
    }
}
