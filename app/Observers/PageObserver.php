<?php

namespace App\Observers;

use App\Models\Page;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class PageObserver
{
    public function created(Page $page)
    {
        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => 'page_created',
            'model'     => Page::class,
            'model_id'  => $page->id,
            'ip'        => Request::ip(),
        ]);
    }

    public function updated(Page $page)
    {
        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => 'page_updated',
            'model'     => Page::class,
            'model_id'  => $page->id,
            'ip'        => Request::ip(),
        ]);
    }

    public function deleted(Page $page)
    {
        ActivityLog::create([
            'user_id'   => Auth::id(),
            'action'    => 'page_deleted',
            'model'     => Page::class,
            'model_id'  => $page->id,
            'ip'        => Request::ip(),
        ]);
    }
}
