<?php

namespace Modules\Page\Http\Controllers;

use App\Helpers\WidgetHelper;
use App\Http\Controllers\Controller;
use App\Services\TemplateFilter\FormulaSideFilter;
use App\Traits\RelatedDataTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Modules\Formula\Models\Formula;
use Modules\Formula\Models\FormulaCategory;
use Modules\Page\Models\Page;
use Modules\Page\Models\Template;

class FormulaController extends Controller
{
    // use RelatedDataTrait;
    /** 
     * Display a listing of the resource.
     */
    public function index(Request $request ,$type = 'Index', $slug = null,$page = null)
    {
        $template = 'Formula Listing Page';
        if (Auth::check()) {
            $template = 'Formula Landing Page';
        }
        $page = [
            'title' => 'Starting Formulas',
            'short_description' => 'Inspiring library of over 100 starting formulas developed in-house to kickstart innovation.'
        ];
        $template = Template::whereName($template)->first();
        return (new PageController())->viewPage($request, 'formulas', $template,$page);
    }

    public function list(Request $request)
    {
        $pages = $request->input('pages', 20);
        $order_by = $request->input('order_by', 'ASC');
        $sort_by = $request->input('sort_by', 'title');

        $data = Formula::with([])
            ->orderBy($sort_by, $order_by)
            ->select(['id','title','description','slug'])
            ->paginate($pages);


        return inertia('Page::Templates/Formula/Index',[
            'data'=> $data
        ]);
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
        $data = Formula::whereSlug($id)->first()->makeVisible(['related_formula']);
        return inertia('Page::Templates/Formula/Show',[
            'data' => $data,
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
