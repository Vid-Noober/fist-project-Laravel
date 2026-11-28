<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::get();
        return view('backend.services.index', [
            'services' => $services
        ]);
    }

    public function create()
    {
        return view('backend.services.create');
    }

    public function store(Request $request)
    {
        Service::create($request->all());
        return redirect(route('services.index'));
    }
}
