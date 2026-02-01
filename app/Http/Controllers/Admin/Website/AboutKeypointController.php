<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\AboutKeypoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutKeypointController extends Controller
{
    public function index() {
        $keypoints = AboutKeypoint::all();
        return view('admin.website.about-us.keypoint.index',[
            'keypoints' => $keypoints,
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
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $keypoint = new AboutKeypoint();
        $keypoint->title = $request->title;

        if ($request->hasFile('image')) {
            $keypoint->image = $this->handleFileUpload($request->file('image'), 'keypoint-image');
        }


        $keypoint->save();
        return redirect()->route('keypoint')->with('success', 'Keypoint created successfully.');
    }

    public function toggleStatus($id)
    {
        $keypoint = AboutKeypoint::findOrFail($id);
        $keypoint->status = !$keypoint->status;
        $keypoint->save();
        return redirect()->route('keypoint')->with('success', 'Keypoint status updated successfully.');
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $keypoint = AboutKeypoint::findOrFail($id);
        $keypoint->title = $request->title;;

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $this->handleFileDelete($keypoint->image);
            $keypoint->image = $this->handleFileUpload($request->file('image'), 'keypoint-image');
        }
        $keypoint->save();
        return redirect()->route('keypoint')->with('success', 'Keypoint updated successfully.');
    }

    public function destroy($id)
    {
        $keypoint = AboutKeypoint::findOrFail($id);
        $this->handleFileDelete($keypoint->image);
        $keypoint->delete();
        return redirect()->route('keypoint')->with('success', 'Keypoint deleted successfully.');
    }
}
