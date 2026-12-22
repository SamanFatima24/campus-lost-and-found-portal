<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LocalEmailLinkReader;
use Illuminate\View\View;

class LocalEmailLinksController extends Controller
{
    public function __invoke(LocalEmailLinkReader $reader): View
    {
        abort_unless(app()->environment('local'), 404);

        return view('admin.local-email-links', $reader->latest());
    }
}
