<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('category');

        // Category filter
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        // Status filter
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Search filter (title)
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Date range filter (created_at)
        if ($request->from) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $blogs = $query->orderBy('id', 'DESC')->paginate(5)->withQueryString();
        
        $categories = BlogCategory::all();
        
        return view('admin.blogs.index', compact('blogs', 'categories'));
    }

    public function create()
    {
        $categories = BlogCategory::all();
        return view('admin.blogs.create', compact('categories'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required',
    //         'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:15048'
    //     ]);
    //      $imageName = null;

    // if ($request->hasFile('image')) {
    //     $image = $request->file('image');
    //     $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
    //     $image->move(public_path('images'), $imageName);
    // }


    //     Blog::create([
    //         'title' => $request->title,
    //         'slug'  => Str::slug($request->title),
    //         'short_description' => $request->short_description,
    //         'content' => $request->content,
    //         'image' => $imageName,
    //         'status' => $request->status,
    //         'category_id' => $request->category_id
    //     ]);

    //     return redirect()->route('admin.blogs.index')->with('success', 'Blog created!');
    // }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:15048',
        'meta_description' => 'nullable|max:65535'
    ]);

    $imageName = null;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageName);
    }

    Blog::create([
        'title' => $request->title,
        'slug'  => $request->slug ?: Str::slug($request->title),
        'short_description' => $request->short_description,
        'content' => $request->content,
        'image' => $imageName,
        'status' => $request->status ?? 'draft',
        'meta_title' => $request->meta_title,
        'meta_description' => $request->meta_description,
        'category_id' => $request->category_id,
        'views' => '0'
    ]);

    return redirect()->route('admin.blogs.index')->with('success', 'Blog created!');
}


    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = BlogCategory::all();
        return view('admin.blogs.edit', compact('blog', 'categories'));
    }

    // public function update(Request $request, $id)
    // {
    //     $blog = Blog::findOrFail($id);
    //     $imageName = $blog->image;

    // if ($request->hasFile('image')) {

    //     // delete old image
    //     if ($blog->image && file_exists(public_path('images/'.$blog->image))) {
    //         unlink(public_path('images/'.$blog->image));
    //     }

    //     // upload new image
    //     $image = $request->file('image');
    //     $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
    //     $image->move(public_path('images'), $imageName);
    // }

    //     $blog->update([
    //         'title' => $request->title,
    //         'slug'  => Str::slug($request->title),
    //         'short_description' => $request->short_description,
    //         'content' => $request->content,
    //         'image' => $imageName,
    //         'status' => $request->status,
    //         'category_id' => $request->category_id
    //     ]);

    //     return redirect()->route('admin.blogs.index')->with('success', 'Blog updated!');
    // }
    public function update(Request $request, $id)
{
    $request->validate([
        'meta_description' => 'nullable|max:65535'
    ]);

    $blog = Blog::findOrFail($id);

    $imageName = $blog->image;

    if ($request->hasFile('image')) {

        if ($blog->image && file_exists(public_path('images/'.$blog->image))) {
            unlink(public_path('images/'.$blog->image));
        }

        $image = $request->file('image');
        $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageName);
    }

    $blog->update([
        'title' => $request->title,
        'slug'  => $request->slug ?: Str::slug($request->title),
        'short_description' => $request->short_description,
        'content' => $request->content,
        'image' => $imageName,
        'status' => $request->status ?? 'draft',
        'meta_title' => $request->meta_title,
        'meta_description' => $request->meta_description,
        'category_id' => $request->category_id
        // views stays SAME, do not reset
    ]);

    return redirect()->route('admin.blogs.index')->with('success', 'Blog updated!');
}


    public function destroy($id)
    {
        Blog::findOrFail($id)->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted!');
    }
    public function publicIndex(Request $request)
{
    $query = Blog::with('category')
        ->where('status', 'active')
        ->orderBy('created_at', 'desc');

    // Category filter
    if ($request->category) {
        $query->where('category_id', $request->category);
    }

    // Search filter
    if ($request->search) {
        $query->where(function($q) use ($request) {
            $q->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('content', 'like', '%' . $request->search . '%')
              ->orWhere('short_description', 'like', '%' . $request->search . '%');
        });
    }

    $posts = $query->paginate(9)->withQueryString();
    $categories = BlogCategory::all();

    return view('blog_list', compact('posts', 'categories'));
}
public function publicShow($id)
{
    $blog = Blog::findOrFail($id);

    // VARCHAR view counter fix - handle VARCHAR column properly
    $currentViews = intval($blog->views ?? 0);
    $newViews = $currentViews + 1;
    Blog::where('id', $blog->id)->update(['views' => (string)$newViews]);
    
    // Get fresh data from database to ensure updated view count
    $blog = Blog::with('category')->findOrFail($id);

    return view('view_blog', compact('blog'));
}


}
