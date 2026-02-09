@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-semibold text-slate-900 {{ auth()->user()->theme === 'dark' ? 'text-white' : '' }}">Advertisements</h1>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_1.2fr]">
        <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
            <h2 class="text-lg font-semibold">+ Post an advertisement</h2>
            <form class="mt-4 space-y-4" method="POST" action="{{ route('company.advertisements.store') }}" enctype="multipart/form-data">
                @csrf
                <div>
                    <label class="text-sm font-semibold">Title</label>
                    <input class="input mt-2" name="title" value="{{ old('title') }}" />
                    @error('title')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-semibold">Banner image</label>
                    <input class="input mt-2" type="file" name="image" />
                    @error('image')<p class="mt-2 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
                <button class="btn-primary" type="submit">Publish banner</button>
            </form>
        </div>

        <div class="space-y-4">
            @forelse($advertisements as $advertisement)
                <div class="card {{ auth()->user()->theme === 'dark' ? 'card-dark' : '' }}">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-4">
                            <img class="h-20 w-32 rounded-2xl object-cover" src="{{ asset('storage/'.$advertisement->image_path) }}" alt="Advertisement">
                            <div>
                                <p class="text-sm font-semibold text-slate-800 {{ auth()->user()->theme === 'dark' ? 'text-slate-100' : '' }}">
                                    {{ $advertisement->title ?? 'Banner' }}
                                </p>
                                <p class="text-xs text-slate-500">{{ $advertisement->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('company.advertisements.destroy', $advertisement) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn-danger" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-8 text-sm text-slate-500">
                    No advertisements posted yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection
