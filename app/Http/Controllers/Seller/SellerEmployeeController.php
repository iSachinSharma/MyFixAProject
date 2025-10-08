<?php

namespace App\Http\Controllers\Seller;

use App\CPU\Helpers;
use App\CPU\ImageManager;
use App\Http\Controllers\Controller;
use App\Model\SellerEmployee;
use App\Model\SellerRole;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SellerEmployeeController extends Controller
{
    public function __construct(
        private SellerEmployee $seller_employee,
        private SellerRole $seller_role,
    ){

    }

    public function add_new()
    {
        $rls = SellerRole::where('seller_id', auth('seller')->id())->get();
        return view('seller-views.employee.add-new', compact('rls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role_id' => 'required',
            'image' => 'required',
            'email' => 'required|email|unique:seller_employees',
            'password'=>'required',
            'phone'=>'required'

        ], [
            'name.required' => translate('role_name_is_required').'!',
            'role_name.required' => translate('role_id_is_required').'!',
            'email.required' => translate('email_id_is_Required').'!',
            'image.required' => translate('image_is_required').'!',

        ]);

        $identity_images = [];
        if (!empty($request->file('identity_image'))) {
            foreach ($request->identity_image as $img) {
                array_push($identity_images, ImageManager::upload('seller-employee/', 'webp', $img));
            }
            $identity_images = json_encode($identity_images);
        } else {
            $identity_images = json_encode([]);
        }

        DB::table('seller_employees')->insert([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'seller_role_id' => $request->role_id,
            'seller_id' => auth('seller')->id(),
            'identify_type' => $request->identify_type,
            'identify_number' => $request->identify_number,
            'identify_image' => $identity_images,
            'password' => bcrypt($request->password),
            'status'=>1,
            'image' => ImageManager::upload('seller-employee/', 'webp', $request->file('image')),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Toastr::success(translate('employee_added_successfully'));
        return redirect()->route('seller.employee.list');
    }

    function list(Request $request)
    {
        $query_param = [];
        $search = $request['search'];
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $employees = $this->seller_employee->with(['role'])
                ->where('seller_id', auth('seller')->id())
                ->where(function ($q) use ($key) {
                    foreach ($key as $value) {
                        $q->orWhere('name', 'like', "%{$value}%")
                            ->orWhere('phone', 'like', "%{$value}%")
                            ->orWhere('email', 'like', "%{$value}%");
                    }
                });
            $query_param = ['search' => $request['search']];
        } else {
            $employees = $this->seller_employee->with(['role'])
                ->where('seller_id', auth('seller')->id());
        }
        $employees = $employees->latest()->paginate(Helpers::pagination_limit())->appends($query_param);
        return view('seller-views.employee.list', compact('employees', 'search'));
    }

    public function view($id)
    {
        $employee = $this->seller_employee->with(['role'])->where(['id' => $id, 'seller_id' => auth('seller')->id()])->first();
        return view('seller-views.employee.view', compact('employee'));
    }

    public function edit($id)
    {
        $employee = $this->seller_employee->where(['id' => $id, 'seller_id' => auth('seller')->id()])->first();
        $rls = SellerRole::where('seller_id', auth('seller')->id())->get();
        return view('seller-views.employee.edit', compact('employee', 'rls'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'role_id' => 'required',
            'email' => 'required|email|unique:seller_employees,email,'.$id,
        ], [
            'name.required' => translate('role_name_is_required').'!',
        ]);

        $e = $this->seller_employee->where(['id' => $id, 'seller_id' => auth('seller')->id()])->first();
        if ($request['password'] == null) {
            $pass = $e['password'];
        } else {
            if (strlen($request['password']) < 7) {
                Toastr::warning(translate('password_length_must_be_8_character.'));
                return back();
            }
            $pass = bcrypt($request['password']);
        }

        if ($request->has('image')) {
            $e['image'] = ImageManager::update('seller-employee/', $e['image'], 'webp', $request->file('image'));
        }

        if (!empty($request->file('identity_image'))) {
            if($e['identify_image']){
                foreach (json_decode($e['identify_image'], true) as $img) {
                    if (Storage::disk('public')->exists('seller-employee/' . $img)) {
                        Storage::disk('public')->delete('seller-employee/' . $img);
                    }
                }
            }
            $img_keeper = [];
            foreach ($request->identity_image as $img) {
                array_push($img_keeper, ImageManager::upload('seller-employee/', 'webp', $img));
            }
            $identity_image = json_encode($img_keeper);
        } else {
            $identity_image = $e['identify_image'];
        }

        DB::table('seller_employees')->where(['id' => $id, 'seller_id' => auth('seller')->id()])->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'seller_role_id' => $request->role_id,
            'identify_type' => $request->identify_type,
            'identify_number' => $request->identify_number,
            'identify_image' => $identity_image,
            'password' => $pass,
            'image' => $e['image'],
            'updated_at' => now(),
        ]);

        Toastr::success(translate('employee_updated_successfully'));
        return redirect()->route('seller.employee.list');
    }

    public function status(Request $request)
    {
        $employee = $this->seller_employee->where(['id' => $request->id, 'seller_id' => auth('seller')->id()])->first();
        $employee->status = $request->status;
        $employee->save();
        return response()->json(['success' => 1], 200);
    }
}
