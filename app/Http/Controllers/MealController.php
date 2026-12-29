<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MealController extends Controller
{
    /**
     * عرض كل الوجبات مع الكاتيجوري، وقايمة الكاتيجوريز للـ dropdown.
     */
    public function index(): View
    {
        $meals = Meal::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();

        return view('admin.meals.index', compact('meals', 'categories'));
    }

    /**
     * حفظ وجبة جديدة بعد التحقق، بما فيه التأكد إن الكاتيجوري موجود.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999.99'],
        ], [
            'category_id.required' => 'لازم تختار الكاتيجوري.',
            'category_id.exists' => 'الكاتيجوري المختار غير موجود.',
            'name.required' => 'اسم الوجبة مطلوب.',
            'price.required' => 'سعر الوجبة مطلوب.',
            'price.numeric' => 'السعر لازم يكون رقم.',
            'price.min' => 'السعر مينفعش يكون أقل من صفر.',
        ]);

        Meal::create($validated);

        return redirect()
            ->route('meals.index')
            ->with('success', 'تمت إضافة الوجبة بنجاح.');
    }

    /**
     * حذف وجبة.
     */
    public function destroy(Meal $meal): RedirectResponse
    {
        $meal->delete();

        return redirect()
            ->route('meals.index')
            ->with('success', 'تم حذف الوجبة.');
    }
}
