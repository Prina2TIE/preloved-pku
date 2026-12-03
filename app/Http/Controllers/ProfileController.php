<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Pekanbaru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        return view('account.seller', [
            'seller' => $user,
            'products' => $user->products()
                ->listed()
                ->with('images')
                ->latest()
                ->get(),
            'reviews' => $user->reviewsReceived()
                ->with('reviewer')
                ->latest()
                ->take(10)
                ->get(),
            'soldCount' => $user->sales()
                ->where('status', 'completed')
                ->count(),
        ]);
    }

    public function edit(Request $request)
    {
        return view('account.edit', [
            'user' => $request->user(),
            'kecamatan' => Pekanbaru::kecamatan(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',

            'phone' => [
                'required',
                'regex:~^(\+62|62|0)8[0-9]{8,12}$~',
            ],

            'kecamatan' => [
                'required',
                Rule::in(Pekanbaru::kecamatan()),
            ],

            'campus' => 'nullable|string|max:100',
            'bio' => 'nullable|string|max:300',
            'qris' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'phone.regex' => 'Nomor WhatsApp tidak valid.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Upload QRIS baru
        if ($request->hasFile('qris')) {
            if ($user->qris_path) {
                Storage::disk('public')->delete($user->qris_path);
            }

            $data['qris_path'] = $request->file('qris')
                ->store('qris', 'public');
        }

        // Hapus QRIS
        elseif ($request->boolean('remove_qris') && $user->qris_path) {
            Storage::disk('public')->delete($user->qris_path);
            $data['qris_path'] = null;
        }

        // Hapus field qris dari data yang akan disimpan
        unset($data['qris']);

        // Jika password kosong, jangan ubah password lama
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        // Simpan perubahan profil
        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
