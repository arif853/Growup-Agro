<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClientController extends Controller
{
    public function index() {
        $clients = Client::all();
        return view('admin.website.client.index',[
            'clients' => $clients,
        ]);
    }
    private function handleFileUpload($file, $path)
    {
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('uploads/' . $path, $fileName, 'public');
    }

    private function handleFileDelete($filePath)
    {
        if ($filePath && Storage::exists('public/' . $filePath)) {
            Storage::delete('public/' . $filePath);
        }

    }
    public function store(Request $request) {

        $request->validate([
            'name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
            'url' => 'nullable|string',
        ]);

        $client = new Client();
        $client->name = $request->name;
        $client->url = $request->url;

        if ($request->hasFile('logo')) {
            $client->logo = $this->handleFileUpload($request->file('logo'), 'client-logo');
        }


        $client->save();
        return redirect()->route('client')->with('success', 'Client created successfully.');
    }

    public function toggleStatus($id)
    {
        $client = Client::findOrFail($id);
        $client->status = !$client->status;
        $client->save();
        return redirect()->route('client')->with('success', 'Client status updated successfully.');
    }
    public function showURL($id)
    {
        $client = Client::findOrFail($id);

        // Toggle the `show_url` status
        $client->show_url = !$client->show_url;
        $client->save();



        return redirect()->route('client')->with('success', 'Url Update successfully');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'name' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,svg,jpeg,png,jpg,gif|max:2048',
            'url' => 'nullable|string',
        ]);

        $client = Client::findOrFail($id);
        $client->name = $request->name;
        $client->url = $request->url;

        // Handle Image Upload
        if ($request->hasFile('logo')) {
            $this->handleFileDelete($client->logo);
            $client->logo = $this->handleFileUpload($request->file('logo'), 'client-logo');
        }
        $client->save();
        return redirect()->route('client')->with('success', 'Client updated successfully.');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $this->handleFileDelete($client->logo);
        $client->delete();
        return redirect()->route('client')->with('success', 'Client deleted successfully.');
    }

}
