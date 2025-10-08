<?php

namespace App\Http\Controllers\Admin;

use App\CPU\BackEndHelper;
use Illuminate\Http\Request;
use App\Model\Package;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;

class PackageController extends Controller
{
    public function add(Request $request)
    {
       return view('admin-views.subscription.package');
    }

    public function storepackage(Request $request)
    {
         // Validate the request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            
            'max_storage_size' => 'nullable|numeric|min:0',
            'digital_product_type' => 'nullable|string',
            'position' => 'nullable|string',
            'package_sort_name' => 'nullable|string',
            'monthly_plan_input' => 'nullable|numeric|min:0',
            'yearly_plan_input' => 'nullable|numeric|min:0',
            'management_checkbox' => 'nullable|array',
            'management_checkbox.*' => 'string',
        ]);

        // Check if free_plan is checked
         $isFreePlan = $request->has('is_free') && $request->input('is_free') === 'on';

        // Create a new Product instance
        $package = new Package();
        
        $package->name = $request->input('name');
        $package->description = $request->input('description');
        $package->is_free = $isFreePlan;
        $package->max_storage_size = $request->input('max_storage_size');
        
        $package->sort = $request->input('position');
        $package->sort_name = $request->input('package_sort_name');
       
        // Store monthly_plan_input and yearly_plan_input only if free_plan is not checked
        if (!$isFreePlan) {
            $package->monthly_price = $request->input('monthly_plan_input');
            $package->annual_price = $request->input('yearly_plan_input');
        } else {
            $package->monthly_price = null;
            $package->annual_price = null;
        }
        
        // Save management checkboxes data
        $package->module_in_package = json_encode($request->input('management_checkbox', []));
         
       
            if ($package->save()) {
                return redirect()->back()->with('success', 'Package created successfully!');
            } else {
                
                return redirect()->back()->with('error', 'Failed to save the package.');
            }

        // Redirect with a success message
        return redirect()->back()->with('success', 'Product created successfully!');
    }

    public function packagelist(Request $request)
    {
        $search = $request->input('search');

        $packages = Package::when($search, function($query) use ($search) {
            return $query->where('name', 'like', "%{$search}%")
                        ->orWhere('plan_type', 'like', "%{$search}%");
        })->paginate(10);

        return view('admin-views.subscription.packagelist', compact('packages', 'search'));
    }

    public function packageedit($id)
    {
        
        $package = Package::where('id',$id)->first();
        $package->module_in_package = json_decode($package->module_in_package, true);
        return view('admin-views.subscription.updatepackage', compact('package'));
    }

    public function packageupdate(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_storage_size' => 'nullable|numeric|min:0',
            'digital_product_type' => 'nullable|string',
            'position' => 'nullable|string',
            'package_sort_name' => 'nullable|string',
            'monthly_plan_input' => 'nullable|numeric|min:0',
            'yearly_plan_input' => 'nullable|numeric|min:0',
            'management_checkbox' => 'nullable|array',
            'management_checkbox.*' => 'string',
        ]);

       
        // Check if free_plan is checked
        $isFreePlan = $request->has('is_free') && $request->input('is_free') === 'on';
       
        // Find the existing Package instance by ID
        $package = Package::find($request->input('id'));

        if (!$package) {
            return redirect()->back()->with('error', 'Package not found.');
        }

        // Update the Package instance
        $package->name = $request->input('name');
        $package->description = $request->input('description');
        $package->is_free = $isFreePlan;
        $package->max_storage_size = $request->input('max_storage_size');
        $package->sort = $request->input('position');
        $package->sort_name = $request->input('package_sort_name');

        // Store monthly_plan_input and yearly_plan_input only if free_plan is not checked
        if (!$isFreePlan) {
            $package->monthly_price = $request->input('monthly_plan_input');
            $package->annual_price = $request->input('yearly_plan_input');
        } else {
            $package->monthly_price = null;
            $package->annual_price = null;
        }

        // Save management checkboxes data
        $package->module_in_package = json_encode($request->input('management_checkbox', []));

        if ($package->save()) {
            return redirect()->back()->with('success', 'Package updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update the package.');
        }
    }

    public function deletepackage($id)
    {
            $package = Package::find($id);

            if (!$package) {
                return response()->json([
                    'success' => false,
                    'message' => 'Package not found.'
                ], 404);
            }

            try {
                $package->delete();

                return response()->json([
                    'success' => true,
                    'message' => 'Package deleted successfully.'
                ], 200);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete the package.'
                ], 500);
            }
    }


}
