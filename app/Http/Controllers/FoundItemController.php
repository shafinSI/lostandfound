<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FoundItemController extends Controller
{
    public function create()
    {
        return view('report.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'required|image|mimes:png,jpeg,jpg,svg',
        ]);

        $user_id = auth()->user()->id;

        $path = "images/uploads/";
        $image = $request->file('image');
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path($path), $imageName);
        $filepath = $path.$imageName;

        $foundItem = DB::insert("
            INSERT INTO found_items (user_id, title, description, location, image)
            VALUES ({$user_id}, '{$request->title}', '{$request->description}', '{$request->location}', '{$filepath}')
        ");

        return redirect()->route('home')->with('success', 'Found item reported successfully.');
    }

    public function show($id)
    {
        $foundItem = DB::select("
            SELECT fi.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM found_items AS fi
            INNER JOIN users AS u ON fi.user_id = u.id
            WHERE fi.id = '${id}'
        ");

        if(!$foundItem) {
            return redirect()->back()->with("error", "Report not exists!");
        }

        $item = $foundItem[0];

        return view('report.show', compact('item'));
    }

    public function edit($id)
    {
        $foundItem = DB::select("
            SELECT fi.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM found_items AS fi
            INNER JOIN users AS u ON fi.user_id = u.id
            WHERE fi.id = '${id}'
        ");

        if(!$foundItem) {
            return redirect()->back()->with("error", "Report not exists!");
        }

        $foundItem = $foundItem[0];

        return view('report.edit', compact('foundItem'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $exists = DB::select("SELECT id FROM found_items WHERE id = '{$id}'");

        if(!$exists) {
            return redirect()->back()->with("error", "Report not exists!");
        }

        $user_id = auth()->user()->id;

        if($request->hasFile('image')) {
            $path = "images/uploads/";
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path($path), $imageName);
            $filepath = $path.$imageName;

            $foundItem = DB::statement("
                UPDATE found_items
                SET title = '{$request->title}', description = '{$request->description}', location = '{$request->location}', image = '{$filepath}',
                is_active = '{$request->is_active}'
                WHERE id = '${id}'
            ");
        } else {
            $foundItem = DB::statement("
                UPDATE found_items
                SET title = '{$request->title}', description = '{$request->description}', location = '{$request->location}',
                is_active = '{$request->is_active}'
                WHERE id = '${id}'
            ");
        }

        return redirect()->route('home')->with('success', 'Found item updated successfully.');
    }

    public function destroy($id)
    {
        $foundItem = DB::statement("
            DELETE FROM found_items
            WHERE id = '${id}'
        ");

        return redirect()->route('home')->with('success', 'Found item deleted successfully.');
    }
}
