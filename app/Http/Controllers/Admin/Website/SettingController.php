<?php

namespace App\Http\Controllers\Admin\Website;

use App\Http\Controllers\Controller;
use App\Models\Website\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
   public function index(){
    $setting = Setting::first();
    return view('admin.website.setting.index',[
        'setting' => $setting,
    ]);
   }
   private function handleFileUpload($file, $path)
    {
        $fileName =   uniqid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs('uploads/' . $path, $fileName, 'public');
    }

    private function handleFileDelete($filePath)
    {
        if ($filePath && Storage::exists('public/' . $filePath)) {
            Storage::delete('public/' . $filePath);
        }
    }
    public function update(Request $request, $id) {
        $request->validate([
            'company_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'slogan' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'authority_signature' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'app_login_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'app_login_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'growup_invoice_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'properties_invoice_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'social_share_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_text' => 'nullable|string|max:255',
            'company_bank_info' => 'nullable|string',
        ]);

        $setting = Setting::findOrFail($id);
        $setting->company_name = $request->company_name;
        $setting->contact_no = $request->contact_no;
        $setting->address = $request->address;
        $setting->email = $request->email;
        $setting->website = $request->website;
        $setting->slogan = $request->slogan;
        $setting->facebook = $request->facebook;
        $setting->twitter = $request->twitter;
        $setting->youtube = $request->youtube;
        $setting->linkedin = $request->linkedin;
        $setting->instagram = $request->instagram;
        $setting->footer_text = $request->footer_text;
        $setting->company_bank_info = $request->company_bank_info;
        // Handle Logo Upload
        if ($request->hasFile('logo')) {
            $this->handleFileDelete($setting->logo);
            $setting->logo = $this->handleFileUpload($request->file('logo'), 'setting/images');
        }

        // Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            $this->handleFileDelete($setting->favicon);
            $setting->favicon = $this->handleFileUpload($request->file('favicon'), 'setting/images');
        }

        // Handle Favicon Upload
        if ($request->hasFile('authority_signature')) {
            $this->handleFileDelete($setting->authority_signature);
            $setting->authority_signature = $this->handleFileUpload($request->file('authority_signature'), 'setting/images');
        }
        if ($request->hasFile('app_login_banner')) {
            $this->handleFileDelete($setting->app_login_banner);
            $setting->app_login_banner = $this->handleFileUpload($request->file('app_login_banner'), 'setting/images');
        }
        if ($request->hasFile('app_login_logo')) {
            $this->handleFileDelete($setting->app_login_logo);
            $setting->app_login_logo = $this->handleFileUpload($request->file('app_login_logo'), 'setting/images');
        }
        if ($request->hasFile('growup_invoice_logo')) {
            $this->handleFileDelete($setting->growup_invoice_logo);
            $setting->growup_invoice_logo = $this->handleFileUpload($request->file('growup_invoice_logo'), 'setting/images');
        }
        if ($request->hasFile('properties_invoice_logo')) {
            $this->handleFileDelete($setting->properties_invoice_logo);
            $setting->properties_invoice_logo = $this->handleFileUpload($request->file('properties_invoice_logo'), 'setting/images');
        }
        if ($request->hasFile('social_share_logo')) {
            $this->handleFileDelete($setting->social_share_logo);
            $setting->social_share_logo = $this->handleFileUpload($request->file('social_share_logo'), 'setting/images');
        }

        $setting->save();
        return redirect()->back()->with('success', 'Setting updated successfully.');
    }

}
