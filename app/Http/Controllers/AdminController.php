<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Survey;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalCustomer =
            User::where('role','customer')->count();

        $totalSurvey =
            Survey::count();

        return view(
            'admin.dashboard',
            compact(
                'totalCustomer',
                'totalSurvey'
            )
        );
    }

    public function customers()
    {
        $customers = User::where('role','customer')
            ->latest()
            ->get();

        return view(
          'admin.customers.index',
          compact('customers')
        );
    }

    public function surveys()
   {
        $surveys = Survey::with('user')
            ->latest()
            ->get();

        return view(
          'admin.surveys.index',
          compact('surveys')
        );
    }

    public function deleteCustomer($id)
    {
       User::destroy($id);

       return back()
        ->with('success','Customer berhasil dihapus');
    }

    public function deleteSurvey($id)
    {
       Survey::destroy($id);

       return back()
        ->with('success','Survey berhasil dihapus');
    }

    public function editCustomer($id)
    {
        $customer = User::findOrFail($id);

           return view(
             'admin.customers.edit',
             compact('customer')
        );
    }

    public function updateCustomer(Request $request, $id)
    {
       $customer = User::findOrFail($id);

       $customer->update([
          'name' => $request->name,
          'email' => $request->email,
        ]);

       return redirect('/admin/customers')
        ->with(
            'success',
            'Customer berhasil diupdate'
        );
    }

    public function editSurvey($id)
    {
       $survey = Survey::findOrFail($id);

       return view(
          'admin.surveys.edit',
          compact('survey')
        );
    }

    public function updateSurvey(Request $request, $id)
    {
       $survey = Survey::findOrFail($id);

       $survey->update([

         'promo' => $request->promo,

         'pelayanan' => $request->pelayanan,

         'kebersihan' => $request->kebersihan,

         'ketersediaan_barang' =>
            $request->ketersediaan_barang,

         'pengalaman_belanja' =>
            $request->pengalaman_belanja,

         'kritik_saran' =>
            $request->kritik_saran

        ]);

        return redirect('/admin/surveys')
         ->with(
            'success',
            'Survey berhasil diupdate'
        );
    }
}