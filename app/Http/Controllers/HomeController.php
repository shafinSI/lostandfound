<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        if (!empty($search)) {
            $lost = DB::select("
                SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
                INNER JOIN users AS u ON li.user_id = u.id
                WHERE li.is_active = 1
                AND li.title LIKE '%${search}%'
                OR li.description LIKE '%${search}%'    
                OR li.location LIKE '%${search}%'
                ORDER BY li.id DESC
            ");

            $found = DB::select("
                SELECT fi.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM found_items AS fi
                INNER JOIN users AS u ON fi.user_id = u.id
                WHERE fi.is_active = 1
                AND fi.title LIKE '%${search}%'
                OR fi.description LIKE '%${search}%'
                OR fi.location LIKE '%${search}%'
                ORDER BY fi.id DESC
            ");

            return view('home.index', compact('lost', 'found'));
        }

        $lost = DB::select("
            SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
            INNER JOIN users AS u ON li.user_id = u.id
            WHERE li.is_active = 1
            ORDER BY li.id DESC
            LIMIT 10
        ");

        return view('home.index', compact('lost'));
    }

    public function getFoundItems(Request $request)
    {
        $search = $request->search;

        if (!empty($search)) {
            $found = DB::select("
                SELECT fi.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM found_items AS fi
                INNER JOIN users AS u ON fi.user_id = u.id
                WHERE fi.title LIKE '%${search}%'
                AND fi.is_active = 1
                OR fi.description LIKE '%${search}%'
                OR fi.location LIKE '%${search}%'
                ORDER BY fi.id DESC
            ");

            return view('home.index', compact('found'));
        }

        $found = DB::select("
            SELECT fi.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM found_items AS fi
            INNER JOIN users AS u ON fi.user_id = u.id
            WHERE fi.is_active = 1
            ORDER BY fi.id DESC
            LIMIT 10
        ");

        return view('home.index', compact('found'));
    }

    public function getLostItems(Request $request)
    {
        $search = $request->search;

        if (!empty($search)) {
            $lost = DB::select("
                SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
                INNER JOIN users AS u ON li.user_id = u.id
                WHERE li.is_active = 1
                AND li.title LIKE '%${search}%'
                OR li.description LIKE '%${search}%'
                OR li.location LIKE '%${search}%'
                ORDER BY li.id DESC
            ");

            return view('home.index', compact('lost'));
        }

        $lost = DB::select("
            SELECT li.*, u.name as u_name, u.email as u_email, u.phone as u_phone FROM lost_items AS li
            INNER JOIN users AS u ON li.user_id = u.id
            WHERE li.is_active = 1
            ORDER BY li.id DESC
            LIMIT 10
        ");

        return view('home.index', compact('lost'));
    }
}
