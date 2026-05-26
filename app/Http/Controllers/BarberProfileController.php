<?php

namespace App\Http\Controllers;

use App\Models\BarberProfile;
use Illuminate\Http\Request;

class BarberProfileController extends Controller
{
    public function show()
    {
        $profile = BarberProfile::query()->firstOrCreate([
            'name' => 'Barbeiro',
        ], [
            'bio' => 'Perfil inicial do barbeiro. Atualize com sua biografia, contato e redes sociais.',
        ]);

        return view('barber.show', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'photo_url' => ['nullable', 'url', 'max:255'],
        ]);

        $profile = BarberProfile::query()->firstOrCreate(['name' => 'Barbeiro']);
        $profile->update($validated);

        return redirect()->route('barber.show')->with('success', 'Perfil atualizado com sucesso.');
    }
}
