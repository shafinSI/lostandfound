<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LostItemController extends Controller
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
            'image' => 'required|image|max:2048',
        ]);

        $user_id = auth()->user()->id;

        $path = "images/uploads/";
        $image = $request->file('image');
        $imageName = time() . '.' . $image->extension();
        $image->move(public_path($path), $imageName);
        $filepath = $path.$imageName;

        $lostItem = DB::insert("
            INSERT INTO lost_items (user_id, title, description, location, image)
            VALUES ('{$user_id}', '{$request->title}', '{$request->description}', '{$request->location}', '{$filepath}')
        ");

        return redirect()->route('home')->with('success', 'Lost item reported successfully.');
    }

    public function show($id)
    {
        $lostItem = DB::select("
            SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
            INNER JOIN users AS u ON li.user_id = u.id
            WHERE li.id = '${id}'
        ");

        if(!$lostItem) {
            return redirect()->back()->with("error", "Report not exists!");
        }

        $item = $lostItem[0];

        return view('report.show', compact('item'));
    }

    public function edit($id)
    {
        $lostItem = DB::select("
            SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
            INNER JOIN users AS u ON li.user_id = u.id
            WHERE li.id = '${id}'
        ");

        if(!$lostItem) {
            return redirect()->back()->with("error", "Report not exists!");
        }

        $lostItem = $lostItem[0];

        return view('report.edit', compact('lostItem'));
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

        $exists = DB::select("SELECT id FROM lost_items WHERE id = '{$id}'");

        if(!$exists) {
            return redirect()->back()->with("error", "Report not exists!");
        }

        if ($request->hasFile('image')) {
            $path = "images/uploads/";
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path($path), $imageName);
            $filepath = $path.$imageName;

            $lostItem = DB::update("
                UPDATE lost_items
                SET title = '{$request->title}', description = '{$request->description}', location = '{$request->location}', image = '{$filepath}',
                is_active = '{$request->is_active}'
                WHERE id = '${id}'
            ");
        } else {
            $lostItem = DB::update("
                UPDATE lost_items
                SET title = '{$request->title}', description = '{$request->description}', location = '{$request->location}',
                is_active = '{$request->is_active}'
                WHERE id = '${id}'
            ");
        }

        return redirect()->route('home')->with('success', 'Lost item updated successfully.');
    }

    public function destroy($id)
    {
        $lostItem = DB::select("
            DELETE FROM lost_items
            WHERE id = '${id}'
        ");

        return redirect()->route('home')->with('success', 'Lost item deleted successfully.');
    }
}
