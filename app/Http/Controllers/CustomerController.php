<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\CustomerProfile;
use Illuminate\Http\Request;
use App\Models\Survey;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        return view(
            'customer.dashboard',
            compact('user')
        );
    }

    public function profile()
    {
        $profile = CustomerProfile::where(
           'user_id',
           Auth::id()
        )->first();

        return view(
          'customer.profile',
          compact('profile')
        );
    }

    public function saveProfile(Request $request)
    {
        CustomerProfile::updateOrCreate(
          [
            'user_id' => Auth::id()
          ],
          [
            'umur' => $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp
          ]
        );

        return redirect('/customer/dashboard')
          ->with(
          'success',
          'Selamat! Profil Anda telah berhasil diisi.'
        );
    }

    public function survey()
   {
      return view('customer.survey');
   }

    public function saveSurvey(Request $request)
    {
       Survey::create([

        'user_id' => Auth::id(),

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

    return redirect('/customer/done')
      ->with(
        'success',
        'Terima kasih! Survey Anda berhasil dikirim.'
    );
  }
  
  public function done()
  {
    return view('customer.done');
  }
}