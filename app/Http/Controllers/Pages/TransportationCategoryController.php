<?php

namespace App\Http\Controllers\Pages;

use App\Http\Controllers\Controller;
use App\Models\ActionHistory;
use App\Models\TransportationCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class TransportationCategoryController extends Controller
{
    public function index()
    {
        try {
            $categories = TransportationCategory::all();

            return view('transportationCategory.index', [
                'pageType' => 'withHeader',
                'categories' => $categories,
            ]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function create()
    {
        try {
            return view('transportationCategory.create', [
                'pageType' => 'withHeader',
            ]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $category = TransportationCategory::find($id);
            if (!$category) {
                return redirect()->back()->withErrors(['error' => 'Category not found']);
            }

            return view('transportationCategory.edit', [
                'pageType' => 'withHeader',
                'category' => $category,
            ]);

        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $category = TransportationCategory::create([
                'transportationCategory' => $request->input('transportationCategory'),
                'status' => 1,
            ]);

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Add Transportation Category',
                'description' => 'Added '.$category->transportationCategory.' to Transportation Category',
            ]);

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Transportation Category Added!'],
                'pageType' => 'withHeader',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $category = TransportationCategory::find($id);
            if (!$category) {
                throw new \Exception('Category not found');
            }

            $currentName = $category->transportationCategory;
            $newName = $request->input('transportationCategory');

            $category->update([
                'transportationCategory' => $newName,
                'status' => $request->input('status') == 'on' ? 1 : 0,
            ]);

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Update Transportation Category',
                'description' => 'Updated '.$currentName.' to '.$newName.' in Transportation Category',
            ]);

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Transportation Category Updated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function activate($id)
    {
        try {
            DB::beginTransaction();
            $id = Crypt::decryptString($id);
            $category = TransportationCategory::find($id);
            
            if (!$category) {
                throw new \Exception('Category not found');
            }

            $category->status = 1;
            $category->save();

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Activate Transportation Category',
                'description' => 'Activated '.$category->transportationCategory.' in Transportation Category',
            ]);

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Transportation Category Activated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }

    public function deactivate($id)
    {
        try {
            DB::beginTransaction();
            $id = Crypt::decryptString($id);
            $category = TransportationCategory::find($id);

            if (!$category) {
                throw new \Exception('Category not found');
            }

            $category->status = 0;
            $category->save();

            ActionHistory::create([
                'userId' => Auth::id(),
                'action' => 'Deactivate Transportation Category',
                'description' => 'Deactivated '.$category->transportationCategory.' in Transportation Category',
            ]);

            DB::commit();

            return redirect()->back()->withInput()->with([
                'response' => ['message' => 'Transportation Category Deactivated!'],
                'pageType' => 'withHeader',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->with([
                'response' => ['message' => 'Error', 'errors' => ['error' => [$e->getMessage()]]],
                'pageType' => 'withHeader',
            ]);
        }
    }
}
