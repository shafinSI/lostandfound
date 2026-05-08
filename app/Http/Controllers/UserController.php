<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function getReportedItems()
    {

        $lost = DB::select("
            SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
            INNER JOIN users AS u ON li.user_id = u.id
            WHERE li.user_id = '" . auth()->user()->id . "'
            ORDER BY li.id DESC
        ");

        $found = DB::select("
            SELECT fi.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM found_items AS fi
            INNER JOIN users AS u ON fi.user_id = u.id
            WHERE fi.user_id = '" . auth()->user()->id . "'
            ORDER BY fi.id DESC
        ");

        return view('user.reported-items', compact('lost', 'found'));
    }

    public function getMatchedItems()
    {
        $matched = DB::select("
            SELECT mi.*, li.title as l_title, li.description as l_desc, li.location as l_location,
            fi.title as f_title, fi.description as f_desc, fi.location as f_location, u.name as u_name, u.email as u_email, u.phone as u_phone FROM matches AS mi
            INNER JOIN lost_items AS li ON mi.lost_item_id = li.id
            INNER JOIN found_items AS fi ON mi.found_item_id = fi.id
            INNER JOIN users AS u ON li.user_id = u.id
            WHERE li.user_id = '" . auth()->user()->id . "'
            OR fi.user_id = '" . auth()->user()->id . "'
            ORDER BY mi.id DESC
        ");

        return view('user.matched-items', compact('matched'));
    }

    public function confirmMatch($id)
    {
        $match = DB::select("
            SELECT * FROM matches WHERE id = {$id}
        ");

        if(!$match) {
            return redirect()->back()->with("error", "Match not exists!");
        }

        $confirm = DB::update("
            UPDATE matches SET is_confirmed = 1 WHERE id = {$id}
        ");

        if(!$confirm) {
            return redirect()->back()->with("error", "Something went wrong!");
        }

        $match = $match[0];

        DB::update("
            UPDATE lost_items SET is_active = 0 WHERE id = '{$match->lost_item_id}'
        ");

        DB::update("
            UPDATE found_items SET is_active = 0 WHERE id = '{$match->found_item_id}'
        ");

        return redirect()->back()->with("success", "Match confirmed successfully!");
    }

    public function ignoreMatch($id)
    {
        $match = DB::select("
            SELECT * FROM matches WHERE id = {$id}
        ");

        if(!$match) {
            return redirect()->back()->with("error", "Match not exists!");
        }

        $confirm = DB::update("
            UPDATE matches SET ignored = 1 WHERE id = {$id}
        ");

        if(!$confirm) {
            return redirect()->back()->with("error", "Something went wrong!");
        }

        return redirect()->back()->with("success", "Match ignored successfully!");
    }
}
