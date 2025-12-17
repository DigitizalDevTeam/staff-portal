@extends('layouts.app')
@section('page-heading', 'Edit Blog')
@section('content')

<div class="mx-auto">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Post</h1>
        <a href="{{ route('admin.blogs.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Back to Posts
        </a>
    </div>

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT --}}
            <div class="lg:col-span-2 space-y-6">

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Post Content</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                    <input type="text" name="title" value="{{ $blog->title }}"
                           class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">URL Slug</label>
                    <input type="text" name="slug" value="{{ $blog->slug }}"
                           class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                    <textarea name="short_description" rows="3"
                        class="w-full border rounded px-3 py-2 ">{{ $blog->short_description }}</textarea>

                    <label class="block text-sm font-medium text-gray-700 mb-1 mt-4">Content</label>
                    <textarea name="content" rows="10"
                        class="w-full border rounded px-3 py-2 ">{{ $blog->content }}</textarea>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">SEO & Social Media</h2>

                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ $blog->meta_title }}"
                           class="w-full mb-4 border rounded px-3 py-2 ">

                    <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                    <textarea name="meta_description" rows="3"
                        class="w-full border rounded px-3 py-2 ">{{ $blog->meta_description }}</textarea>
                </div>

            </div>

            {{-- RIGHT --}}
            <div class="space-y-6">

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Publish Settings</h3>

                    <label class="block text-sm text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border rounded px-3 py-2 mb-3">
                        <option value="draft" @selected($blog->status=='draft')>Draft</option>
                        <option value="active" @selected($blog->status=='active')>Published</option>
                    </select>

                    <!-- <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="featured" @checked($blog->featured)> Featured Post
                    </label> -->

                    <button class="w-full mt-4 bg-green-600 hover:bg-green-700 text-white rounded py-2 font-medium">
                        Update Post
                    </button>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Categories</h3>

                    <select name="category_id" class="w-full border rounded px-3 py-2">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected($blog->category_id==$c->id)>
                                {{ $c->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-white border rounded-xl p-6 shadow-sm">
                    <h3 class="font-semibold text-gray-800 mb-4">Featured Image</h3>

                    <input type="file" name="image" class="w-full border rounded px-3 py-2 bg-white">

                    @if($blog->image)
                        <img src="{{ asset('images/'.$blog->image) }}" class="mt-3 rounded border h-32 object-cover">
                    @endif
                </div>

            </div>

        </div>

    </form>
</div>

@endsection
