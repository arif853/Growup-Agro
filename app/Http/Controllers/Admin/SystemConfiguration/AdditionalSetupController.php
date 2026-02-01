<?php

namespace App\Http\Controllers\Admin\SystemConfiguration;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SystemConfiguration\ProjectSecurityInformation;
use App\Models\Admin\SystemConfiguration\Relation;


class AdditionalSetupController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View AdditionalSetting',['only'=>['index']]);
        $this->middleware('permission:Create AdditionalSetting',['only'=>['relationStore','projectSecurityInformationStore']]);
        $this->middleware('permission:Update AdditionalSetting',['only'=>['relationUpdate','projectSecurityInformationUpdate']]);
        $this->middleware('permission:Delete AdditionalSetting',['only'=>['relationDestroy','projectSecurityInformationDestroy']]);
        $this->middleware('permission:Toggle AdditionalSetting',['only'=>['relationToggle','projectSecurityInformationToggle']]);
    }
    public function relationindex() {
        $relations = Relation::all();
        return view('admin.system-configuration.additional-setup.index',compact(
            'relations'
        ));
    }


    public function securityindex() {
        $projectSecurityInformations = ProjectSecurityInformation::all();
        return view('admin.system-configuration.additional-setup.securityindex',compact(
            'projectSecurityInformations'
        ));
    }

    // relation
    public function relationStore(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $relation = new Relation();
        $relation->name = $request->name;
        $relation->save();
        return redirect()->route('system-configuration.additional-setup.relation.index')->with('success', 'Relation successfully added!')->with('activeTab', 'relation');
    }
    public function relationUpdate(Request $request, $id){
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $relation = Relation::findOrFail($id);
        $relation->name = $request->name;
        $relation->save();
        return redirect()->route('system-configuration.additional-setup.relation.index')->with('success', 'Relation updated successfully!')->with('activeTab', 'relation');
    }
    public function relationToggle($id){
        $relation = Relation::findOrFail($id);
        $relation->status = !$relation->status;
        $relation->save();
        return redirect()->route('system-configuration.additional-setup.relation.index')->with('success', 'Relation status updated!')->with('activeTab', 'relation');
    }
    public function relationDestroy($id)
    {
        $relation = Relation::findOrFail($id);
        $relation->delete();
        return redirect()->route('system-configuration.additional-setup.relation.index')->with('danger', 'Relation deleted successfully.')->with('activeTab', 'relation');
    }


    // Project Security Information
    public function projectSecurityInformationStore(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $project_security_information = new ProjectSecurityInformation();
        $project_security_information->name = $request->name;
        $project_security_information->save();
        return redirect()->route('system-configuration.additional-setup.security.index')->with('success', 'Project Security Information successfully added!')->with('activeTab', 'project-security-information');
    }
    public function projectSecurityInformationUpdate(Request $request, $id){
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $project_security_information = ProjectSecurityInformation::findOrFail($id);
        $project_security_information->name = $request->name;
        $project_security_information->save();
        return redirect()->route('system-configuration.additional-setup.security.index')->with('success', 'project Security Information updated successfully!')->with('activeTab', 'project-security-information');
    }
    public function projectSecurityInformationToggle($id){
        $project_security_information = ProjectSecurityInformation::findOrFail($id);
        $project_security_information->status = !$project_security_information->status;
        $project_security_information->save();
        return redirect()->route('system-configuration.additional-setup.security.index')->with('success', 'Project Security Information status updated!')->with('activeTab', 'project-security-information');
    }
    public function projectSecurityInformationDestroy($id)
    {
        $project_security_information = ProjectSecurityInformation::findOrFail($id);
        $project_security_information->delete();
        return redirect()->route('system-configuration.additional-setup.security.index')->with('danger', 'Project Security Information deleted successfully.')->with('activeTab', 'project-security-information');
    }

}
