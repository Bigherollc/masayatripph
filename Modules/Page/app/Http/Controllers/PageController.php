<?php

namespace Modules\Page\Http\Controllers;

use App\Helpers\WidgetHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PageTemplate\PageTemplateService;
use Illuminate\Database\Schema\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Page\Enums\PageStatus;
use Modules\Page\Enums\PageVisibility;
use Modules\Page\Http\Requests\Page\PageRequest;
use Modules\Page\Models\Page;
use Modules\Page\Models\PageRow;
use Modules\Page\Models\Template;
use Modules\Page\Models\Widget;
use Modules\Product\Models\ProductType;
use Modules\Setup\Facades\Countries;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pages = $request->input('pages', 10);
        $sortBy = $request->input('sort_by', 'created_at');
        $orderBy = $request->input('order_by', 'desc');

        $pages = Page::query()
            ->with([
                'author:id,first_name,last_name',
            ])
            ->where(function ($query) use ($request) {
                $query->when($request->has('query'), function ($query) use ($request) {
                    $queryString = trim($request['query']);
                    $query->where('title', 'LIKE', "%{$queryString}%");
                });
            })
            ->orderBy($sortBy, $orderBy)
            ->paginate($pages)
            ->withQueryString();



        return inertia('Page::Index', [
            'parents' => Page::options(),
            'statuses' => PageStatus::asOptions(),
            'templates' => Template::options(),
            'visibilities' => PageVisibility::asOptions(),
            'data' => $pages,
            'request' => $request->all(),
        ]);
    }

    public function viewPage(Request $request, $slug, $template = null, $default_page = null,$page_data = null)
    {
        $page = Page::with(['templateComponent','rows'])
            ->with(['widgets:id,name,path,meta'])
            ->where(function ($query) use ($slug, $template) {
                if ($template) {
                    $query->whereTemplate($template->id);
                } else {
                    $query->whereSlug($slug);
                }

            })
            ->orderBy('created_at', 'desc')
            ->where('status', 'publish')
            ->select(['id', 'slug', 'title', 'subtitle', 'template', 'product_type', 'widgets', 'body', 'bg_color', 'bg_image','short_description'])
            ->first();




        if ($page) {
            $page->makeHidden(['bg_color', 'bg_image']);
            $page = WidgetHelper::getWidgetDetails($page);
        }




        if (!$page) {
            $page = $default_page;
            $page['template'] = $template->id ?? null;
            $page['template_component'] = $template;
        }

        $page['slug'] = $slug;
        $data = [
                'page' => $page,
                'request' => isset($request->all()['filter']) ? $request->all() : ['filter' => []]
            ] + PageTemplateService::getData($request, $page['template'],$page['product_type'] ?? null) + ($page_data ?? []);




        return inertia('Page::Templates/Index', $data );


    }

    public function showPage($slug, $modelSlug)
    {

        return PageTemplateService::showData($slug, $modelSlug);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return inertia('Page::Form', [
            'parents' => Page::options(),
            'statuses' => PageStatus::asOptions(),
            'visibilities' => PageVisibility::asOptions(),
            'widgets' => Widget::select(['id', 'name', 'path', 'meta'])->orderBy('name')->get(),
            'templates' => Template::options(),
            'product_types' => ProductType::options(),
            'authors' => User::query()
                ->select(['id', 'first_name', 'last_name'])
                ->orderBy('first_name')
                ->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PageRequest $request)
    {
        $publishAt = $request->enum('status', PageStatus::class) === PageStatus::PUBLISHED
            ? now()
            : ($request->enum('status', PageStatus::class) === PageStatus::DRAFT && $request->filled('publish_at') ? $request->input('publish_at') : null);

        $page = Page::query()
            ->create($request->except(['body', 'publish_at']) + [
                    'body' => clean($request->input('body')),
                    'publish_at' => $publishAt,
                    'slug' => $request->slug,
                ]);

        if(isset($request->rows)){
            $pageRow = PageRow::where('page_id',$page->id)->orderBy('id','desc')->first();

            if($pageRow){
                $pageRow->update([
                    'content' => $request->rows
                ]);
            }else{
                PageRow::create([
                    'page_id' => $page->id,
                    'content' => $request->rows
                ]);
            }
        }
        return redirect()->back();
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $page = Page::with(['widgets','rows'])->findOrFail($id)->toArray();


        $widgets = $page['widgets'];


        $widgets = array_map(function ($item) use ($page) {
            $section = Widget::getSection($item);

            return $item + [
                    'selected_items' => Widget::selectedItems($item['id'], $page['id'], true, $section['id'] ?? null),
                    'section' => $section ? $section['id'] : null,
                    'field_value' => Widget::getFields($page['id'], $item['id'], $section['id'] ?? null)
                ];
        }, $widgets);

        $page['widgets'] = $widgets;

        return inertia('Page::Form', [
            'data' => $page,
            'parents' => Page::options(),
            'statuses' => PageStatus::asOptions(),
            'widgets' => Widget::select(['id', 'name', 'path', 'meta'])->orderBy('name')->get()->makeVisible(['items']),
            'visibilities' => PageVisibility::asOptions(),
            'templates' => Template::options(),
            'product_types' => ProductType::options(),
            'authors' => User::query()
                ->select(['id', 'first_name', 'last_name'])
                ->orderBy('first_name')
                ->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PageRequest $request, $id)
    {


        $publishAt = $request->enum('status', PageStatus::class) === PageStatus::PUBLISHED
            ? ($request->filled('publish_at') ? $request->input('publish_at') : now())
            : ($request->filled('publish_at') ? $request->input('publish_at') : null);

        $page = Page::find($id);
        $page->update($request->except(['body', 'publish_at']) + [
                'body' => clean($request->input('body')),
                'publish_at' => $publishAt,
                'slug' => $request->slug,
            ]);


        if(isset($request->rows)){
            $pageRow = PageRow::where('page_id',$page->id)->orderBy('id','desc')->first();

            if($pageRow){
                $pageRow->update([
                    'content' => $request->rows
                ]);
            }else{
                PageRow::create([
                    'page_id' => $page->id,
                    'content' => $request->rows
                ]);
            }
//            $page->widgets()->detach();
//            foreach ($request->widgets as $widget) {
//                $page->widgets()->attach($widget['id'], [
//                    'page_id' => $page->id,
//                    'section_id' => $widget['section'],
//                ]);
//            }
//            $page->saveWidgetList($request->widgets, $page->id);
        }


        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $page = Page::find($id);
        $page->delete();
        return redirect()->back();
    }

    public function requestAccess()
    {
        $countries = Countries::all()->pluck('name');
        return inertia('Page::Templates/RequestAccess', [
            'countries' => $countries
        ]);
    }
    public function login()
    {
        return inertia('Page::Templates/Login');
    }
}
