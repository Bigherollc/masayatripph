<?php

namespace Modules\Page\Http\Controllers;

use App\Helpers\WidgetHelper;
use App\Http\Controllers\Controller;
use App\Services\PageTemplate\PageTemplateService;
use App\Services\TemplateFilter\ProductSideFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Formula\Models\Formula;
use Modules\Page\Models\Page;
use Modules\Page\Models\Template;
use Modules\Product\Models\Product;

class SystemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $type = 'Index', $slug = null, $page = null)
    {
        $template = 'System Listing Page';
        if (Auth::check()) {
            $template = 'System Landing Page';
        }
        $page = [
            'title' => 'Systems',
            'short_description' => 'Innovative offering of architecture creating system formers that deliver East Asian inspired textures for unparalleled formulations.'
        ];
        $template = Template::whereName($template)->first();
        return (new PageController())->viewPage($request, 'systems', $template,$page);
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
        $data = Product::whereSlug($id)
            ->select([
                'id',
                'product_architecture_technology_no_html',
                'post_excerpt',
                'post_title',
                'inci_name',
                'product_description',
                'product_description_logged',
                'product_video_resource',
                'product_global_compliance',
                'product_usage',
                'relationship',
            ])
            ->first();

        if ($data) {
            $data->makeHidden(['relationship'])
                ->makeVisible(['key_attribute', 'starting_formula', 'related_concept']);
        }


        return inertia('Page::Templates/Active/Show', [
            'data' => $data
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
