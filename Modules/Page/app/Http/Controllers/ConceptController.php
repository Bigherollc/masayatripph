<?php

namespace Modules\Page\Http\Controllers;

use App\Helpers\WidgetHelper;
use App\Http\Controllers\Controller;
use App\Services\Concept\ConceptWidget;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Concept\Models\Concept;
use Modules\Formula\Models\Formula;
use Modules\Page\Models\Page;
use Modules\Page\Models\Template;
use Modules\Page\Models\Widget;
use Modules\Product\Models\Product;

class ConceptController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request ,$type = null, $slug = null,$page = null)
    {

        $template = 'Concept Landing Page';
        if (Auth::check()) {
            $template = 'Concept Landing Auth Page';
        }
        $page = [
            'title' => 'Concepts',
            'short_description' => 'Barnet ingredients are conceptualized to align with the most current trends of the industry to enable convenient, customized selection of bioactive ingredients, system formers and starting formulas.'
        ];
        $template = Template::whereName($template)->first();
        return (new PageController())->viewPage($request, 'concepts', $template, $page);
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
        $concept = Concept::whereSlug($id)
            ->select(['id','title','description','header_style','type',DB::raw('relationship->"$.formulas" as formula_ids'),'header_image'])
            ->first();

        if ($concept) {
            $formulaIds = json_decode($concept->formula_ids);
            $formulas = Formula::whereIn('id', $formulaIds)
                ->get(['id','title','slug','description','formula_id_icon','formula_id_icon_black','header_image']);
            $concept->formulas = $formulas;
        }

        return inertia('Page::Templates/Concept/Show',['data'=> $concept]);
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
