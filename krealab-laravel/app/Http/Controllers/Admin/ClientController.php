<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\ImageUploader;
use App\Support\Clean;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClientController extends Controller
{
    private const DIR = 'uploads/clients';

    public function __construct(private ImageUploader $images) {}

    public function index(Request $request): View
    {
        $editing = $request->integer('editar') ? Client::find($request->integer('editar')) : null;

        return view('admin.clients.index', [
            'clients' => Client::ordered()->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->images->store($request->file('logo'), self::DIR);
        }
        $data['sort_order'] = (int) Client::max('sort_order') + 1;
        $client = Client::create($data);

        return redirect()->route('admin.clients.index')->with('status', "Cliente «{$client->name}» agregado.");
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $this->validated($request);
        $old = $client->logo_path;

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $this->images->store($request->file('logo'), self::DIR);
        } elseif ($request->boolean('remove_logo')) {
            $data['logo_path'] = null;
        }
        $client->update($data);

        if ($old && $old !== $client->logo_path) {
            $this->images->delete($old);
        }

        return redirect()->route('admin.clients.index')->with('status', 'Cliente actualizado.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->images->delete($client->logo_path);
        $client->delete();

        return redirect()->route('admin.clients.index')->with('status', 'Cliente eliminado.');
    }

    public function toggle(Client $client): RedirectResponse
    {
        $client->update(['is_published' => ! $client->is_published]);

        return back()->with('status', 'Cambios guardados.');
    }

    public function move(Client $client, string $direction): RedirectResponse
    {
        DB::transaction(function () use ($client, $direction) {
            Client::ordered()->get()->each(fn ($c, $i) => $c->updateQuietly(['sort_order' => $i + 1]));
            $client->refresh();
            $neighbor = Client::where('sort_order', $direction === 'up' ? '<' : '>', $client->sort_order)
                ->orderBy('sort_order', $direction === 'up' ? 'desc' : 'asc')->first();
            if ($neighbor) {
                [$a, $b] = [$client->sort_order, $neighbor->sort_order];
                $client->update(['sort_order' => $b]);
                $neighbor->update(['sort_order' => $a]);
            }
        });

        return back();
    }

    private function validated(Request $request): array
    {
        $request->merge([
            'name' => Clean::line($request->input('name'), 120),
            'sector' => Clean::line($request->input('sector'), 80) ?: null,
            'url' => Clean::line($request->input('url'), 255) ?: null,
            'is_published' => $request->boolean('is_published'),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'sector' => ['nullable', 'string', 'max:80'],
            'url' => ['nullable', 'url:https,http', 'max:255'],
            'logo' => [
                'nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:'.config('krealab.images.max_kb'),
            ],
            'is_published' => ['boolean'],
        ], [], ['name' => 'nombre', 'logo' => 'logo']);
    }
}
