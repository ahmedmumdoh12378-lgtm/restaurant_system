<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * عرض كل الكاتيجوريز + عدد الوجبات في كل واحد.
     */
    public function index(): View
    {
        $categories = Category::withCount('meals')->latest()->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * حفظ كاتيجوري جديد بعد التحقق من الاسم.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ], [
            'name.required' => 'اسم الكاتيجوري مطلوب.',
            'name.max' => 'اسم الكاتيجوري أطول من المسموح.',
            'name.unique' => 'الكاتيجوري ده موجود بالفعل.',
        ]);

        Category::create($validated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'تمت إضافة الكاتيجوري بنجاح.');
    }

    /**
     * حذف كاتيجوري (وجباته بتتحذف معاه بسبب cascade).
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'تم حذف الكاتيجوري ووجباته.');
    }
}
