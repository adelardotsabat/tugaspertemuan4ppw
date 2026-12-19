<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TagResource;
use App\Models\Technology;

class TagController extends Controller
{
    public function index()
    {
        return TagResource::collection(
            Technology::withCount('projects')->orderBy('name')->get()
        );
    }
}