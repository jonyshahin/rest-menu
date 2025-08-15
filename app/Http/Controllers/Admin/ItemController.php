<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with(['variants', 'media'])->latest()->paginate(20);
        return Inertia::render('Admin/Items/Index', ['items' => $items]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Items/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $r)
    {
        $data = $r->validated();
        $item = Item::create([
            ...$data,
            'tags_json' => $r->input('tags', []),
        ]);

        if ($r->hasFile('images')) {
            foreach ($r->file('images') as $img) {
                $item->addMedia($img)->toMediaCollection('item_images');
            }
        }

        // متغيرات (اختياري)
        foreach ($r->input('variants', []) as $i => $v) {
            $item->variants()->create([
                'name' => $v['name'],
                'price_delta' => $v['price_delta'] ?? 0,
                'sku' => $v['sku'] ?? null,
                'is_default' => $v['is_default'] ?? false,
                'sort' => $i,
            ]);
        }

        return redirect()->route('items.index')->with('ok', 'Item created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $item->load(['variants', 'media']);
        return Inertia::render('Admin/Items/Edit', ['item' => $item]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $r, Item $item)
    {
        $data = $r->validated();
        $item->update([
            ...$data,
            'tags_json' => $r->input('tags', []),
        ]);

        if ($r->hasFile('images')) {
            foreach ($r->file('images') as $img) {
                $item->addMedia($img)->toMediaCollection('item_images');
            }
        }

        // إعادة ترتيب/تحديث المتغيرات (بسيطة)
        $item->variants()->delete();
        foreach ($r->input('variants', []) as $i => $v) {
            $item->variants()->create([
                'name' => $v['name'],
                'price_delta' => $v['price_delta'] ?? 0,
                'sku' => $v['sku'] ?? null,
                'is_default' => $v['is_default'] ?? false,
                'sort' => $i,
            ]);
        }

        return back()->with('ok', 'Item updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('ok', 'Item deleted');
    }
}
