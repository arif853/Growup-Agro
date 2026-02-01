<?php

namespace App\Http\Controllers\Admin;

use App\Models\Certificate;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class CertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $certificates = Certificate::orderBy('order')->get();
        return view('admin.certificate.index', compact('certificates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Define Validation Rules
        $validator = Validator::make($request->all(), [
            'title'             => 'required|string|max:255',
            'issuing_authority' => 'required|string|max:255',
            'description'       => 'nullable|string',
            'image'             => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10048', // 2MB Max
            'thumbnail'         => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10048', // 1MB Max
            'order'             => 'required|integer',
            'status'            => 'required|boolean',
        ]);

        // 2. Handle Validation Failure
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422); // 422 Unprocessable Entity
        }

        try {
            // 3. Handle File Uploads
            $imagePath = $request->file('image')->store('public/certificates');
            $thumbnailPath = $request->file('thumbnail')->store('public/certificates');

            // 4. Create and Save the Certificate
            $certificate = new Certificate();
            $certificate->title = $request->input('title');
            $certificate->issuing_authority = $request->input('issuing_authority');
            $certificate->description = $request->input('description');
            $certificate->order = $request->input('order');
            $certificate->status = $request->input('status');

            // Store the public path without the 'public/' prefix
            $certificate->image = Storage::url($imagePath);
            $certificate->thumbnail = Storage::url($thumbnailPath);

            $certificate->save();

            // 5. Return Success Response
            return response()->json([
                'success' => true,
                'message' => 'Certificate added successfully!'
            ], 201); // 201 Created

        } catch (\Exception $e) {
            // 6. Handle Unexpected Errors
            // You might want to log the error: \Log::error($e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving the certificate.'
            ], 500); // 500 Internal Server Error
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Certificate $certificate)
    {
        return response()->json($certificate);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
     public function update(Request $request, Certificate $certificate)
    {
        $validator = Validator::make($request->all(), [
            // Title must be unique, but ignore the current certificate's ID
            'title'             => ['required','string','max:255', Rule::unique('certificates')->ignore($certificate->id)],
            'issuing_authority' => 'required|string|max:255',
            'description'       => 'nullable|string',
            // Images are not required on update
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10048',
            'thumbnail'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:10048',
            'order'             => 'required|integer',
            'status'            => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            // Update the fields from the request
            $certificate->fill($request->except(['image', 'thumbnail']));

            // Conditionally update the main image
            if ($request->hasFile('image')) {
                // Delete the old image
                Storage::delete(str_replace('/storage', 'public', $certificate->image));
                // Store the new image
                $imagePath = $request->file('image')->store('public/certificates');
                $certificate->image = Storage::url($imagePath);
            }

            // Conditionally update the thumbnail
            if ($request->hasFile('thumbnail')) {
                // Delete the old thumbnail
                Storage::delete(str_replace('/storage', 'public', $certificate->thumbnail));
                // Store the new thumbnail
                $thumbnailPath = $request->file('thumbnail')->store('public/certificates');
                $certificate->thumbnail = Storage::url($thumbnailPath);
            }

            $certificate->save();

            return response()->json([
                'success' => true,
                'message' => 'Certificate updated successfully!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating.'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $certificate = Certificate::findOrFail($id);
            // Delete the main image if its path exists in the database.
            if ($certificate->image) {
                // Safely get the file path relative to the 'public' disk.
                $path = Str::after($certificate->image, '/storage');
                Storage::disk('public')->delete($path);
            }

            // Also delete the thumbnail if it exists.
            if ($certificate->thumbnail) {
                $path = Str::after($certificate->thumbnail, '/storage');
                Storage::disk('public')->delete($path);
            }
        $certificate->delete();
        return response()->json([
            'success' => true,
            'message' => 'Certificate deleted successfully!'
        ], 200);
    }
}
