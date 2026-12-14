<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Support\Shipping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    private const MAX_ADDRESSES = 10;

    // ------------------------------------------------------------ Profil
    public function profile()
    {
        $user = Auth::user();
        return view('account.profile', ['user' => $user, 'completion' => $user->profileCompletion()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'gender'     => ['nullable', Rule::in(['pria', 'wanita'])],
            'birth_date' => 'nullable|date|before:today',
            'avatar'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'phone.regex'       => 'Format nomor HP tidak valid.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
            'avatar.max'        => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return redirect()->route('account.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    // ------------------------------------------------------------ Alamat
    public function addresses(Request $request)
    {
        $user      = Auth::user();
        $addresses = $user->addresses()->get();
        $editing   = $request->filled('edit') ? $addresses->firstWhere('id', (int) $request->edit) : null;
        $adding    = $request->boolean('new') || $addresses->isEmpty();

        return view('account.addresses', [
            'user'       => $user,
            'addresses'  => $addresses,
            'editing'    => $editing,
            'adding'     => $adding && !$editing,
            'cities'     => Shipping::cities(),
            'completion' => $user->profileCompletion(),
        ]);
    }

    private function validateAddress(Request $request): array
    {
        $validated = $request->validate([
            'label'         => 'required|string|max:30',
            'recipient'     => 'required|string|max:255',
            'phone'         => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'province_id'   => 'required|string|max:10',
            'province_name' => 'required|string|max:100',
            'regency_id'    => 'required|string|max:10',
            'regency_name'  => 'required|string|max:100',
            'district_id'   => 'required|string|max:15',
            'district_name' => 'required|string|max:100',
            'village_id'    => 'required|string|max:20',
            'village_name'  => 'required|string|max:100',
            'city'          => 'nullable|string|max:60',
            'address'       => 'required|string|min:8|max:500',
            'postal_code'   => 'nullable|digits:5',
            'latitude'      => 'nullable|numeric|between:-90,90',
            'longitude'     => 'nullable|numeric|between:-180,180',
            'is_default'    => 'nullable|boolean',
        ], [
            'phone.regex'            => 'Format nomor HP tidak valid.',
            'province_id.required'   => 'Pilih provinsi.',
            'province_name.required' => 'Pilih provinsi.',
            'regency_id.required'    => 'Pilih kabupaten / kota.',
            'regency_name.required'  => 'Pilih kabupaten / kota.',
            'district_id.required'   => 'Pilih kecamatan.',
            'district_name.required' => 'Pilih kecamatan.',
            'village_id.required'    => 'Pilih desa / kelurahan.',
            'village_name.required'  => 'Pilih desa / kelurahan.',
            'address.min'            => 'Tulis detail alamat selengkapnya (nama jalan, nomor rumah, patokan).',
            'postal_code.digits'     => 'Kode pos harus 5 angka.',
        ]);

        // Petakan otomatis provinsi & kab/kota ke key zona ongkir
        $validated['city'] = Shipping::resolveCityKey(
            $validated['province_name'],
            $validated['regency_name'],
            $validated['city'] ?? null
        );

        $validated['latitude']  = $request->filled('latitude') ? (float) $request->input('latitude') : null;
        $validated['longitude'] = $request->filled('longitude') ? (float) $request->input('longitude') : null;

        return $validated;
    }

    public function storeAddress(Request $request)
    {
        $user = Auth::user();

        if ($user->addresses()->count() >= self::MAX_ADDRESSES) {
            return back()->with('error', 'Maksimal ' . self::MAX_ADDRESSES . ' alamat tersimpan.');
        }

        $data = $this->validateAddress($request);
        $makeDefault = $request->boolean('is_default') || !$user->addresses()->exists();

        $address = $user->addresses()->create($data + ['is_default' => false]);
        if ($makeDefault) {
            $this->makeDefault($address);
        }

        return redirect()->route('account.addresses')->with('success', 'Alamat berhasil disimpan.');
    }

    public function updateAddress(Request $request, $id)
    {
        $address = Auth::user()->addresses()->findOrFail($id);
        $data = $this->validateAddress($request);
        unset($data['is_default']);

        $address->update($data);
        if ($request->boolean('is_default')) {
            $this->makeDefault($address);
        }

        return redirect()->route('account.addresses')->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroyAddress($id)
    {
        $user    = Auth::user();
        $address = $user->addresses()->findOrFail($id);
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault && ($next = $user->addresses()->first())) {
            $this->makeDefault($next);
        }

        return redirect()->route('account.addresses')->with('success', 'Alamat dihapus.');
    }

    public function defaultAddress($id)
    {
        $address = Auth::user()->addresses()->findOrFail($id);
        $this->makeDefault($address);

        return redirect()->route('account.addresses')->with('success', 'Alamat utama diubah.');
    }

    private function makeDefault(Address $address): void
    {
        Address::where('user_id', $address->user_id)->update(['is_default' => false]);
        $address->update(['is_default' => true]);
    }

    // ------------------------------------------------------------ Password
    public function password()
    {
        return view('account.password', ['user' => Auth::user(), 'completion' => Auth::user()->profileCompletion()]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Masukkan password saat ini.',
            'password.confirmed'        => 'Konfirmasi password tidak sama.',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('account.password')->with('success', 'Password berhasil diganti.');
    }
}
