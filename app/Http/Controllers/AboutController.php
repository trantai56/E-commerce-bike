<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // Truyền dữ liệu nếu cần, hiện tại chỉ hiển thị view
        return view('aboutUs.index');
    }
}
