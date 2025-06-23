<?php

namespace Modules\Page\Http\Controllers;

use App\Helpers\WidgetHelper;
use App\Http\Controllers\Controller;
use App\Models\SampleCart;
use App\Services\TemplateFilter\ProductSideFilter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Announcement\Models\Announcement;
use Modules\Formula\Models\Formula;
use Modules\Page\Models\Page;
use Modules\Page\Models\Template;
use Modules\Page\Models\Widget;
use Modules\Product\Models\Product;
use Modules\Setup\Models\Country;

class SampleRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $type = 'Index', $slug = null, $page = null)
    {
        $template = 'Sample Request';

        $page = [
            'title' => 'Sample Request',
            'subtitle' => '<p>This should be a statement about why Barnet offeres samples, how they are good, how much you get and what to do with them.</p>
                <p>International Customers: Some products are not available in all regions.</p>
                <p>NOTE: Barnet agrees to offers samples for use in cosmetic and personal care formulations. We do not provide our ingredients for use in ingestible, injectables, or encapsulations. Barnet is pelased to offer samples for research and development purposed only and are happy to provide.</p>'
        ];
        $template = Template::whereName($template)->first();
        $products = Product::options();
        $formulas = Formula::options();
        $countries = Country::options();

        return (new PageController())->viewPage($request, 'sample-request', $template,$page,[
            'products' => $products,
            'formulas' => $formulas,
            'countries' => $countries,
        ] );
    }

    public function show(){

    }

    public function getPageData(){
        $products = Product::options();
        $formulas = Formula::options();
        $countries = Country::options();

        return response()->json([
            'products' => $products,
            'formulas' => $formulas,
            'countries' => $countries,
        ]);
    }




}
