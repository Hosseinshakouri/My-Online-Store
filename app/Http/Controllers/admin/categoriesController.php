<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Categories\StoreRequest;
use App\Http\Requests\Admin\Categories\UpdateRequest;
use App\Models\Category;

class CategoriesController extends Controller
{
    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(StoreRequest $request)
    {
        // به صورت خودکار اعتبارسنجی می‌شود، بنابراین داده‌های معتبر را مستقیماً دریافت می‌کنیم
        $validatedData = $request->validated();

        // ایجاد دسته‌بندی جدید در پایگاه داده
        $createdCategory = Category::create([
            'title' => $validatedData['title'],
            'slug'  => $validatedData['slug'],
        ]);

        // بررسی اینکه آیا دسته‌بندی با موفقیت ایجاد شده است
        if (!$createdCategory) {
            return back()->with('failed', 'دسته‌بندی ایجاد نشد');
        }

        return back()->with('success', 'دسته‌بندی با موفقیت ایجاد شد');
    }

    public function all()
    {
        $categories = Category::paginate(5);

        return view('admin.categories.all', compact('categories'));
    }

    public function delete($category_id)
    {
        $category = Category::find($category_id);

        $category->delete();

        return back()->with('success', 'دسته بندی خذف شد ');
    }

    public function edit($category_id)
    {
        $category = Category::find($category_id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateRequest $request, $category_id)
     {
        $validatedData = $request ->validated();

        $category = Category::find($category_id);

        $updetedCategory =  $category->update([
            'title'=> $validatedData['title'],
            'slug' => $validatedData['slug'],
        ]);

        if (!$updetedCategory){
            return back()->with('failed','دسته بندی  نشد');
        }

        return back()->with('success','دسته بندی یه روز رسانی شد');

     }
}
