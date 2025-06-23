<?php

namespace Modules\Page\Http\Controllers;

use App\Helpers\WidgetHelper;
use App\Http\Controllers\Controller;
use App\Models\Resources;
use App\Services\TemplateFilter\ProductSideFilter;
use App\Services\TemplateFilter\ResourceSideFilter;
use App\Traits\RelatedDataTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\MediaLibrary\Models\VideoPdfResource;
use Modules\Page\Models\Page;
use Modules\Page\Models\Template;
use Modules\Product\Models\Product;

class ResourceController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request ,$type = 'Index', $slug = null,$page = null)
    {
        $template = 'Resource Landing Page';
        if (Auth::check()) {
            $template = 'Resource Listing Page';
        }
        $page = [
            'title' => 'Resources',
            'short_description' => 'Additional resources at your fingertips to visually explore our ingredient offerings.'
        ];
        $template = Template::whereName($template)->first();
        return (new PageController())->viewPage($request, 'resources', $template, $page);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('page::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $video = VideoPdfResource::where('slug', $id)->first();
        return inertia('Page::Templates/Resource/Show',[
            'data' => $video
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('page::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
