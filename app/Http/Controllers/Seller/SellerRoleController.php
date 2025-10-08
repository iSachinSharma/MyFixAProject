<?php

namespace App\Http\Controllers\Seller;

use App\CPU\BackEndHelper;
use App\Http\Controllers\Controller;
use App\Model\SellerRole;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use function App\CPU\translate;

class SellerRoleController extends Controller
{
    public function create(Request $request)
    {
        $search = $request['search'];
        $key = explode(' ', $request['search']);
        $rl = SellerRole::where('seller_id', auth('seller')->id())
            ->when($search != null, function ($query) use ($key) {
                foreach ($key as $value) {
                    $query->where('name', 'like', "%{$value}%");
                }
            })->latest()->get();
        return view('seller-views.custom-role.create', compact('rl', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:seller_roles',
        ], [
            'name.required' => 'Role name is required!'
        ]);

        DB::table('seller_roles')->insert([
            'name' => $request->name,
            'module_access' => json_encode($request['modules']),
            'seller_id' => auth('seller')->id(),
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Toastr::success(translate('role_added_successfully'));
        return back();
    }

    public function edit($id)
    {
        $role = SellerRole::where(['id' => $id, 'seller_id' => auth('seller')->id()])->first(['id', 'name', 'module_access']);
        return view('seller-views.custom-role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ], [
            'name.required' => 'Role name is required!'
        ]);

        DB::table('seller_roles')->where(['id' => $id, 'seller_id' => auth('seller')->id()])->update([
            'name' => $request->name,
            'module_access' => json_encode($request['modules']),
            'updated_at' => now()
        ]);

        Toastr::success(translate('role_updated_successfully'));
        return back();
    }

    public function employee_role_status_update(Request $request)
    {
        SellerRole::where(['id' => $request['id'], 'seller_id' => auth('seller')->id()])->update([
            'status' => $request['status']
        ]);
        return response()->json(['success' => 1], 200);
    }

    public function delete(Request $request)
    {
        $role = SellerRole::where(['id' => $request->id, 'seller_id' => auth('seller')->id()])->first();
        if ($role) {
            $role->delete();
            Toastr::success(translate('role_deleted_successfully'));
        } else {
            Toastr::error(translate('role_not_found'));
        }
        return back();
    }
}
