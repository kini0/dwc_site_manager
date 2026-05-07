<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ContentResource;
use App\Http\Resources\Api\V1\PageResource;
use App\Http\Resources\Api\V1\ProjectResource;
use App\Models\Content;
use App\Models\Page;
use App\Models\Project;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with(['type', 'company', 'projectManager'])
            ->forUser($request->user());

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return ProjectResource::collection(
            $query->paginate((int) $request->query('per_page', 20))
        );
    }

    public function show(Request $request, Project $site)
    {
        abort_unless($request->user()->can('view', $site), 403);
        return new ProjectResource($site->load(['info', 'type', 'company', 'projectManager']));
    }

    public function pages(Request $request, Project $site)
    {
        abort_unless($request->user()->can('view', $site), 403);
        return PageResource::collection($site->pages()->paginate(50));
    }

    public function pageShow(Request $request, Page $page)
    {
        abort_unless($request->user()->can('view', $page->project), 403);
        return new PageResource($page);
    }

    public function pageContents(Request $request, Page $page)
    {
        abort_unless($request->user()->can('view', $page->project), 403);
        return ContentResource::collection($page->contents()->paginate(40));
    }

    public function contentShow(Request $request, Content $content)
    {
        abort_unless($request->user()->can('view', $content->page->project), 403);
        return new ContentResource($content->load('media'));
    }
}
