<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManageController extends Controller
{

    public function sellerList(){
        $data ['sellerList'] = User::where('role_as','=', 'vendor')->orderBy('id','DESC')->paginate(10);
        return view('admin.userManagement.sellerList' ,$data);
    }

    public function customerList(){
        $data ['customerList'] = User::where('role_as','=', null)->orderBy('id','DESC')->paginate(10);
        return view('admin.userManagement.customerList' ,$data);
    }

    public function customerDelete($id)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $category=User::find($d_id);
            User::destroy($d_id);
            session()->flash('success', 'Customer Deleted Successfully');
            return redirect()->route('admin.customerList');
        }
    }

    public function sellerDelete($id)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $category=User::find($d_id);
            User::destroy($d_id);
            session()->flash('success', 'Seller Deleted Successfully');
            return redirect()->route('admin.sellerList');
        }
    }
}
