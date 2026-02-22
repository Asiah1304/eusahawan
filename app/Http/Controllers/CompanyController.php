<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  App\Models\State;
use  App\Models\System_settings;
use  App\Models\Document_upload as Upload;
use App\Models\Company;
use App\Models\User;
use App\Models\User_archive;
use App\Models\Protune_status as Protune;
use App\Models\User_roles as Roles;
use App\Models\User_details as UserDetails;
use App\Models\Institution;
use App\Models\Company_product as Product;
use App\Models\Company_positions as Positions;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Helmesvs\Notify\Facades\Notify;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use LengthException;
use \Illuminate\Auth\Access\Response;


class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // $this->middleware("can:isUser");
    }

    public function index()
    {
        $user =  Auth::user();

        if (in_array($user->role->name, ["teacher"])) {

            $currentCompany = $user->institution->companies->where('year', Carbon::now()->year)->first();
            // dd($user->institution->companies->whereIn('year',[2021]));
            if ($currentCompany) {
                if ($currentCompany->isApproved) {
                    return redirect('/institution-company');
                }
            }
            $company = collect($currentCompany);
            return view('user.company')
                ->with('url', "/company")
                ->with('status', (!empty($company)) ? 'readonly' : '')
                ->with('company', $company)
                ->with('institution', $user->institution)
                ->with('states', State::get())
                ->with('sectors', System_settings::where('tableName', 'Service Sector')->get());
        } else {

            $companydetails = collect($user->company);
            return view('user.company')
                ->with('url', "/company")
                ->with('status', (!empty($companydetails)) ? 'readonly' : '')
                ->with('company', $companydetails)
                ->with('states', State::get())
                ->with('sectors', System_settings::where('tableName', 'Service Sector')->get());
        }
    }

    public function companyInstitution()
    {

        $user =  Auth::user();
        if (in_array($user->role->name, ["teacher"])) {
            $currentCompany = $user->institution->companies->where('year', Carbon::now()->year)->first();
            if (!$currentCompany) {
                Notify::error("SEKOLAH BELUM ADA SYARIKAT LAGI.", "AMARAN", ["closeButton" => true]);
                return redirect('/company-pending');
            } else {
                if (!$currentCompany->isApproved) {
                    Notify::error("SYARIKAT MASIH TERTUNDA DI PERINGKAT SEKRETERIAT.", "AMARAN", ["closeButton" => true]);
                    return redirect('/company-pending');
                } else {
                    $currentInstitutionMembers = User_archive::where(['institution_id' => $user->institution_id, 'year' => Carbon::now()->year])->orderBy('roles_id', 'desc')->get();
                    $company = collect($currentCompany);
                    $positions = Positions::get();
                    return view('user.company-institution')
                        ->with('status', 'disabled')
                        ->with('instMember', ($currentInstitutionMembers) ? $currentInstitutionMembers : "")
                        ->with('company', $company)
                        ->with('comMember', $currentCompany->userarchives->whereNotIn('roles_id', [Roles::where('name', 'teacher')->first()->_id]))
                        ->with('year', Carbon::now()->year)
                        ->with('institution', $user->institution)
                        ->with('states', State::get())
                        ->with('sectors', System_settings::where('tableName', 'Service Sector')->get())
                        ->with('positions', $positions)
                        ->with('users', $user->institution->users->whereNotIn('roles_id', Roles::where('name', '=', 'teacher')->first()->_id));
                }
            }
        } else {

            return redirect()->back();
        }
    }


    public function companyArchive()
    {
        $user =  Auth::user();

        if (in_array($user->role->name, ["teacher"])) {
            $company = collect();
            return view('user.company')
                ->with('url', "/company-archive")
                ->with('status', (!empty($company)) ? 'readonly' : '')
                ->with('company', $company)
                ->with('institution', $user->institution)
                ->with('states', State::get())
                ->with('sectors', System_settings::where('tableName', 'Service Sector')->get());
        } else {
            return redirect()->back();
        }
    }


    public function createCompanyArchive(Request $request)
    {
        $user = Auth::user();

        if (in_array($user->role->name, ["teacher"])) {
            $company = $request->validate([
                'name' => 'required',
                'phoneNumber' => 'required',
                'system_settings_id'  => 'required',
                'email' => 'required',
                'state_id' => 'required',
                'region_id' => 'required',
                'postcode' => 'required',
                'address' => 'required',
                'dateEstablished' => 'required',
            ]);
            $year =  Carbon::createFromFormat('d/m/Y', $company['dateEstablished'])->format('Y');
            $data = array(
                'institution_id' => $user->institution->_id,
                'isApproved' => 0,
                'isActive' => 1,
                'isRegistered' => 1,
                'SSMNo' => ''
            );
            //    dd(url()->previous());
            // if($user->institution->companies->whereIn('year',[(int)$year])->count()>0) {
            //     Notify::error("You already submitted/registered company for $year", "RALAT",["closeButton" => true]);
            //     return back();
            // } 
            if ((int)$year == Carbon::now()->year || (int)$year > Carbon::now()->year) {
                Notify::error("ANDA TIDAK BOLEH MENDAFTAR TAHUN $year SEBAGAI ARKIB", "RALAT", ["closeButton" => true]);
                return back();
            } else {
                $currentCompany = $user->institution->companies->where('year', (int)$year)->first();
                if (!$currentCompany) {
                    //     $companydetails= Company::where(['institution_id'=>$user->institution->_id, 'year'=>(int)$year])->update(array_merge($company, $data, ['year'=>(int)$year]));
                    //     Notify::success("Successfully update company details.", "BERJAYA",["closeButton" => true]);
                    // } else {
                    $companydetails = Company::create(array_merge($company, $data, ['year' => (int)$year]));
                    // $user->institution->update(['company_id' => $companydetails->_id]);
                    Notify::success("BERJAYA TAMBAH SYARIKAT SEBAGAI ARKIB.", "BERJAYA", ["closeButton" => true]);
                    return redirect('/companies');
                }
            }
        }
    }

    public function updateCompanyArchive(Request $request, $company_id)
    {

        $user = Auth::user();

        if (in_array($user->role->name, ["teacher"])) {
            $company = $request->validate([
                'name' => 'required',
                'phoneNumber' => 'required',
                'system_settings_id'  => 'required',
                'email' => 'required',
                'state_id' => 'required',
                'region_id' => 'required',
                'postcode' => 'required',
                'address' => 'required',
                'dateEstablished' => 'required',
            ]);
            $year =  Carbon::createFromFormat('d/m/Y', $company['dateEstablished'])->format('Y');
            $data = array(
                'institution_id' => $user->institution->_id,
                'isApproved' => 0,
                'isActive' => 1,
                'isRegistered' => 1,
                'SSMNo' => ''
            );
            //    dd(url()->previous());
            // if($user->institution->companies->whereIn('year',[(int)$year])->count()>0) {
            //     Notify::error("You already submitted/registered company for $year", "RALAT",["closeButton" => true]);
            //     return back();
            // } 
            if ((int)$year == Carbon::now()->year || (int)$year > Carbon::now()->year) {
                Notify::error("ANDA TIDAK BOLEH MENDAFTAR TAHUN $year SEBAGAI ARKIB", "RALAT", ["closeButton" => true]);
                return back();
            } else {
                $currentCompany = $user->institution->companies->where('_id', $company_id)->first();
                if ($currentCompany) {
                    if ((int)$currentCompany->year != (int)$year) {
                        // dd($companies = Company::select('year')->where('institution_id', $data['institution_id'])->whereNotIn('year',[(int)$currentCompany->year])->get());
                        $companies = Company::select('year')->where('institution_id', $data['institution_id'])->whereNotIn('year', [(int)$currentCompany->year])->get();
                        foreach ($companies as $c) {
                            if ($year == $c->year) {
                                $companydetails = $currentCompany;
                                Notify::error("SYARIKAT BAGI TAHUN $year TELAH BERDAFTAR.", "RALAT", ["closeButton" => true]);
                                return redirect()->back();
                            }
                        }
                        $companydetails = Company::where('_id', $company_id)->update(array_merge($company, $data, ['year' => (int)$year]));
                        Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
                        return redirect()->back();
                    } else {
                        $companydetails = Company::where('_id', $company_id)->update(array_merge($company, $data, ['year' => (int)$year]));
                        Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
                        return redirect()->back();
                    }
                }
            }
        }
    }

    public function companyPending()
    {
        $pro_stat = Protune::first()->isClosed;
        return view('user.company-pending')->with('pro_stat', $pro_stat);
    }

    public function create(Request $request)
    {

        $user = Auth::user();

        if (in_array($user->role->name, ["teacher"])) {
            $company = $request->validate([
                'name' => 'required',
                'phoneNumber' => 'required',
                'system_settings_id'  => 'required',
                'email' => 'required',
                'state_id' => 'required',
                'region_id' => 'required',
                'postcode' => 'required',
                'address' => 'required',
                'dateEstablished' => 'required'
            ]);
            $year =  Carbon::createFromFormat('d/m/Y', $company['dateEstablished'])->format('Y');
            $data = array(
                'institution_id' => $user->institution->_id,
                'isApproved' => 0,
                'isActive' => 1,
                'isRegistered' => 1,
                'SSMNo' => ''
            );

            $currentCompany = $user->institution->companies->where('year', Carbon::now()->year)->first();
            if ((int)$year != Carbon::now()->year) {
                $companydetails = $currentCompany;
                Notify::error("TAHUN PERTUBUHAN TIDAK SAH.", "RALAT", ["closeButton" => true]);
            } else {
                if ($currentCompany) {
                    $companydetails = Company::where(['institution_id' => $user->institution->_id, '_id' => $currentCompany->_id])->update(array_merge($company, $data, ['year' => (int)$year]));
                    Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
                } else {
                    $companydetails = Company::create(array_merge($company, $data, ['year' => (int)$year]));
                    // $user->institution->update(['company_id' => $companydetails->_id]);
                    Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
                    return redirect('/company-pending')->with("company", $companydetails);
                }
            }
        } else {
            $company = $request->validate([
                'name' => 'required',
                'phoneNumber' => 'required',
                'system_settings_id'  => 'required',
                'email' => 'required',
                'state_id' => 'required',
                'region_id' => 'required',
                'postcode' => 'required',
                'address' => 'required',
                'SSMNo' => 'required',
                'dateEstablished' => 'required'
            ]);

            $year =  Carbon::createFromFormat('d/m/Y', $company['dateEstablished'])->format('Y');

            $data = array(
                'user_id' => $user->_id,
                'isApproved' => 1,
                'isActive' => 1,
                'isRegistered' => 1,
            );

            if (Company::where(['user_id' => Auth::id()])->first()) {
                $companydetails = Company::where(['user_id' => Auth::id()])->update($company);
                Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
            } else {
                $companydetails = Company::create(array_merge($data, $company, ['year' => (int)$year]));
                $userUpdate = User::findOrFail(Auth::user()->_id)->update(['company_id' => $companydetails->_id]);
                Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
            }
        }

        return back()->with('company', $companydetails);
    }


    public function createUpdate(Request $request, $company_id)
    {


        $com = Company::where('_id', $company_id)->first();
        $company = $request->validate([
            'name' => 'required',
            'phoneNumber' => 'required',
            'system_settings_id'  => 'required',
            'email' => 'required',
            'state_id' => 'required',
            'region_id' => 'required',
            'postcode' => 'required',
            'address' => 'required',
            'dateEstablished' => 'required',
            'SSMNo' => '',
        ]);
        $year =  Carbon::createFromFormat('d/m/Y', $company['dateEstablished'])->format('Y');

        if ($com->institution) {

            $data = array(
                'isApproved' => 1,
                'isActive' => 1,
                'isRegistered' => 1,
            );

            if ((int)$year == (int)$com->year) {
                $companydetails = $com->update(array_merge($company, $data, ['year' => (int)$year]));
                Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
                return redirect()->back()->with("company", $companydetails);
            } else {
                $companydetails = $com;
                Notify::error("ANDA TIDAK BOLEH MENUKAR TAHUN SYARIKAT.", "RALAT", ["closeButton" => true]);
                return redirect()->back()->with("company", $companydetails);
            }
        } else {
            $companydetails = $com->update($company);
            Notify::success("BERJAYA KEMASKINI BUTIRAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
            return redirect()->back()->with("company", $companydetails);
        }
    }

    public function createUpdatePositions(Request $request, $company_id)
    {
        $com = Company::where('_id', $company_id)->first();
        $data = $request->validate([
            'member_id' => 'required',
            'position_id' => 'required',
            'institution_id' => 'required',
        ]);

        if ($data) {

            foreach ($data['member_id'] as $key => $id) {
                User::where(['_id' => $id, 'institution_id' => $data['institution_id'], 'company_id' => $company_id])->first()->update(['positions_id' => $data['position_id'][$key]]);
                User_archive::where(['user_id' => $id, 'company_id' => $company_id])->first()->update(['positions_id' => $data['position_id'][$key]]);
            }
            Notify::success("BERJAYA KEMASKINI BUTIRAN JAWATAN SYARIKAT.", "BERJAYA", ["closeButton" => true]);
            return redirect()->back();
        } else {
            Notify::error("GAGAL KEMASKINI BUTIRAN JAWATAN SYARIKAT.", "RALAT", ["closeButton" => true]);
            return redirect()->back();
        }
    }


    public function companyDetail($company_id)
    {
        $user = Auth::user();
        $com = Company::findOrFail($company_id);
        $company = collect($com);
        if (!$com->institution) {
            return view('user.company')
                ->with('url', "/company/update/$company_id")
                ->with('status', '')
                ->with('institution', ($company->get('institution_id')) ? Institution::findOrFail($company->get('institution_id')) : null)
                ->with('company', $company)
                ->with('states', State::get())
                ->with('sectors', System_settings::where('tableName', 'Service Sector')->get());
        } else {
            // if(!in_array($user->role->name, ["teacher"])){
            $currentInstitutionMembers = User_archive::where(['institution_id' => $com->institution->_id, 'year' => $com->year])->orderBy('roles_id', 'desc')->get();
            $positions = Positions::get();
            return view('user.company-institution')
                ->with('status', (Auth::user()->role->name == "teacher") ? "disabled" : '')
                ->with('instMember', ($currentInstitutionMembers) ? $currentInstitutionMembers : "")
                ->with('year', $com->year)
                ->with('company', $company)
                ->with('comMember', $com->userarchives->whereNotIn('roles_id', [Roles::where('name', 'teacher')->first()->_id]))
                ->with('institution', ($company->get('institution_id')) ? Institution::findOrFail($company->get('institution_id')) : null)
                ->with('states', State::get())
                ->with('sectors', System_settings::where('tableName', 'Service Sector')->get())
                ->with('positions', $positions)
                ->with('users', $com->institution->users->whereNotIn('roles_id', Roles::where('name', '=', 'teacher')->first()->_id));
            // } else {
            if ((int)$com->year == Carbon::now()->year) {
                return redirect('/company');
            }
            if ($com->isApproved == 0 && in_array($user->institution_id, [$com->institution_id])) {
                return view('user.company')
                    ->with('url', "/company-archive/$company_id")
                    ->with('status', (!empty($company)) ? 'readonly' : '')
                    ->with('company', $company)
                    ->with('institution', $user->institution)
                    ->with('states', State::get())
                    ->with('sectors', System_settings::where('tableName', 'Service Sector')->get());
            } else {
                return redirect()->back();
            }

            // }
        }
    }



    public function companyListApproved(Request $request)
    {

        $user = Auth::user();

        if (in_array($user->role->name, ["teacher"])) {

            if (request()->ajax()) {
                if (!empty($request->from_year)) {
                    $companycollection = collect(Company::where(['isApproved' => 1, 'institution_id' => $user->institution_id])->whereBetween(
                        'year',
                        [(int)$request->from_year, (int)$request->to_year]
                    )->get());
                } else {
                    $companycollection = collect(Company::where(['isApproved' => 1, 'institution_id' => $user->institution_id])->get());
                }
            }
        } else {

            if (request()->ajax()) {
                if (!empty($request->from_year)) {
                    $companycollection = collect(Company::where('isApproved', '=', 1)->whereBetween(
                        'year',
                        [(int)$request->from_year, (int)$request->to_year]
                    )->get());
                } else {
                    $companycollection = collect(Company::where('isApproved', '=', 1)->get());
                }
            }
        }

        $companies = $companycollection->map(function ($company) use ($companycollection) {
           /* $data = [
                'id' => $company->_id,
                'company' => ($company) ? $company->name : 'No Company Name',
                'sector' => ($company) ? $company->sector->name : 'No Sector',
                'state_company' => ($company) ? $company->state->name : 'No State',
                'region_company' => ($company && $company->region) ? $company->region->name : 'No Region',
                'created_at' => ($company) ? $company->dateEstablished : 0000,
                'isApproved' => ($company) ? $company->isApproved : 0,
                'institution' => ($company->institution) ? $company->institution->name : (optional(UserDetails::where('user_id', $company->user_id)->first())->fullName ?? 'PENGGUNA DIPADAM'),
                'ssmno' => ($company->SSMNo) ? $company->SSMNo : ""
            ];*/

            $data = [
                'id' => $company->_id,
                'company' => $company->name ?? 'No Company Name',
                'sector' => optional($company->sector)->name ?? 'No Sector',
                'state_company' => optional($company->state)->name ?? 'No State',
                'region_company' => optional($company->region)->name ?? 'No Region',
                'created_at' => $company->dateEstablished ?? 0000,
                'isApproved' => $company->isApproved ?? 0,
                'institution' =>
                    optional($company->institution)->name
                    ?? optional(
                        UserDetails::where('user_id', $company->user_id)->first()
                    )->fullName
                    ?? 'PENGGUNA DIPADAM',
                'ssmno' => $company->SSMNo ?? ''
];


            return $data;
        });

        return DataTables::of($companies)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @if($isApproved == 0)
        @if(strlen($ssmno)<1)
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/company-detail/{{$id}}">
        <i class="fa fa-check"></i>
        </a>
        @endif
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/company-detail/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @endif
        
        ')->addColumn('select', '
        <input type="checkbox" class="input1" name="company_id[]" value={{ $id }}>
        ')
            ->make(true);
    }


    public function companyListPending(Request $request)
    {
        $user = Auth::user();

        if (in_array($user->role->name, ["teacher"])) {

            if (request()->ajax()) {
                if (!empty($request->from_year)) {
                    $companycollection = collect(Company::where(['isApproved' => 0, 'institution_id' => $user->institution_id])->whereBetween(
                        'year',
                        [(int)$request->from_year, (int)$request->to_year]
                    )->get());
                } else {
                    $companycollection = collect(Company::where(['isApproved' => 0, 'institution_id' => $user->institution_id])->get());
                }
            }
        } else {

            if (request()->ajax()) {
                if (!empty($request->from_year)) {
                    $companycollection = collect(Company::where('isApproved', '=', 0)->whereBetween(
                        'year',
                        [(int)$request->from_year, (int)$request->to_year]
                    )->get());
                } else {
                    $companycollection = collect(Company::where('isApproved', '=', 0)->get());
                }
            }
        }

        $companies = $companycollection->map(function ($company) use ($companycollection) {
            $data = [
                'id' => $company->_id,
                'company' => ($company) ? $company->name : 'No Company Name',
                'sector' => ($company) ? $company->sector->name : 'No Sector',
                'state_company' => ($company) ? $company->state->name : 'No State',
                'region_company' => ($company && $company->region) ? $company->region->name : 'No Region',
                'created_at' => ($company) ? $company->dateEstablished : 0000,
                'isApproved' => ($company) ? $company->isApproved : 0,
                'institution' => ($company->institution) ? $company->institution->name :  UserDetails::where('user_id', $company->user_id)->first()->fullName,
                'ssmno' => ($company->SSMNo) ? $company->SSMNo : ""
            ];

            return $data;
        });

        return DataTables::of($companies)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @if($isApproved == 0)
        @if(strlen($ssmno)<1)
        @can("isSecretariatAndAdmin")
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/company-detail/{{$id}}">
        <i class="fa fa-check"></i>
        </a>
        @endcan
        @can("isTeacher")
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/company-detail/{{$id}}">
        <i class="fa fa-eye"></i>
        </a>
        @endcan
        @endif
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/company-detail/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @endif
        
        ')
            ->make(true);
    }

    public function companyListClosed(Request $request)
    {
        $user = Auth::user();

        if (in_array($user->role->name, ["teacher"])) {

            if (request()->ajax()) {
                if (!empty($request->from_year)) {
                    $companycollection = collect(Company::where(['isClosed' => 1, 'institution_id' => $user->institution_id])->whereBetween(
                        'year',
                        [(int)$request->from_year, (int)$request->to_year]
                    )->get());
                } else {
                    $companycollection = collect(Company::where(['isClosed' => 1, 'institution_id' => $user->institution_id])->get());
                }
            }
        } else {

            if (request()->ajax()) {
                if (!empty($request->from_year)) {
                    $companycollection = collect(Company::where('isClosed', '=', 1)->whereBetween(
                        'year',
                        [(int)$request->from_year, (int)$request->to_year]
                    )->get());
                } else {
                    $companycollection = collect(Company::where('isClosed', '=', 1)->get());
                }
            }
        }

        $companies = $companycollection->map(function ($company) use ($companycollection) {
            $data = [
                'id' => $company->_id,
                'company' => ($company) ? $company->name : 'No Company Name',
                'sector' => ($company) ? $company->sector->name : 'No Sector',
                'state_company' => ($company) ? $company->state->name : 'No State',
                'region_company' => ($company && $company->region) ? $company->region->name : 'No Region',
                'created_at' => ($company) ? $company->dateEstablished : 0000,
                'isApproved' => ($company) ? $company->isApproved : 0,
                'institution' => ($company->institution) ? $company->institution->name :  UserDetails::where('user_id', $company->user_id)->first()->fullName,
                'ssmno' => ($company->SSMNo) ? $company->SSMNo : ""
            ];

            return $data;
        });

        return DataTables::of($companies)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
        @if($isApproved == 0)
        @if(strlen($ssmno)<1)
        @can("isSecretariatAndAdmin")
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/company-detail/{{$id}}">
        <i class="fa fa-check"></i>
        </a>
        @endcan
        @can("isTeacher")
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/company-detail/{{$id}}">
        <i class="fa fa-eye"></i>
        </a>
        @endcan
        @endif
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/company-detail/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @endif
        
        ')
            ->make(true);
    }

    public function companies()
    {
        return view('user.company-list');
    }


    public function listCompanyInstitution(Request $request)
    {
        if (request()->ajax()) {
            if (!empty($request->from_year)) {
                $companycollection = collect(Company::whereBetween(
                    'year',
                    [(int)$request->from_year, (int)$request->to_year]
                )->get());
            } else {
                $companycollection = collect(Company::get());
            }
            $companies = $companycollection->map(function ($company) use ($companycollection) {

                $data = [
                    'id' => $company->_id,
                    'company' => ($company) ? $company->name : 'No Company Name',
                    'sector' => ($company) ? $company->sector->name : 'No Sector',
                    'state_company' => ($company) ? $company->state->name : 'No State',
                    'region_company' => ($company) ? $company->region->name : 'No Region',
                    'created_at' => ($company) ? $company->dateEstablished : 0000,
                    'isActive' => ($company) ? $company->isActive : 0,
                    'institution' => ($company->institution) ? $company->institution->name :  UserDetails::where('user_id', $company->user_id)->first()->fullName,
                    'ssmno' => ($company->SSMNo) ? $company->SSMNo : ""
                ];

                return $data;
            });

            return DataTables::of($companies)
                ->escapeColumns([])
                ->addIndexColumn()
                ->addColumn('action', '
        @if($isActive == 0)
        @if(strlen($ssmno)<1)
        <a  class="btn btn-labeled btn-warning" type="button" data-toggle="tooltip" data-placement="top" title="LULUS" href="/company-detail/{{$id}}">
        <i class="fa fa-check"></i>
        </a>
        @endif
        @else
        <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT/KEMASKINI" href="/company-detail/{{$id}}">
        <i class="fa fa-pencil-square-o"></i>
        </a>
        @endif
        
        ')
                ->make(true);
        }

        return view('user.list-company-institution');
    }





    public function uploadFile(Request $request)
    {

        $validationRules = array(
            "fields"    => "required|array",
            "fields.*"  => "required|file|max:5120",
        );

        $validator = Validator::make($request->all(), $validationRules);
        if ($validator->fails()) {
            Notify::error("GAGAL MUAT NAIK DOKUMEN.", "GAGAL", ["closeButton" => true]);
            return back()->withErrors($validator);
        }

        $files = $request->file('fields');
        $description = $request->fields_desc;
        foreach ($files as $index => $file) {
            $desc = ($description[$index]) ? $description[$index] : '-';
            Upload::upload_file('company', $request->id, 'private', 'company', $file, $desc);
        }
        Notify::success("BERJAYA MUAT NAIK DOKUMEN.", "BERJAYA", ["closeButton" => true]);

        return back();
    }

    public function createProduct(Request $request)
    {

        $products = $request->products;
        $brand = $request->brand;
        $description = $request->description;
        $sijil = $request->sijil;



        $result = Product::create([
            'company_id' => $request->id,
            'name' => $products,
            'brand' => $brand,
            'description' => $description,
            'sijil' => $sijil
        ]);



        $extension = $request->file('productimg')->extension();
        $filename = 'productImg_' . md5(time() . rand()) . '.' . $extension;
        $path = 'public/company_' . $request->id;
        $storage = Storage::disk('local')->putFileAs(
            $path,
            $request->file('productimg'),
            $filename
        );
        Product::find($result->id)->update(['productImg' => 'company_' . $request->id . '/' . $filename]);

        if (!empty($request->productSijil)) {
            # code...
            $extension = $request->file('productSijil')->extension();
            $filename = 'productSijil_' . md5(time() . rand()) . '.' . $extension;
            $path = 'public/sijil_' . $request->id;
            $storage = Storage::disk('local')->putFileAs(
                $path,
                $request->file('productSijil'),
                $filename
            );

            Product::find($result->id)->update(['productSijil' => 'sijil_' . $request->id . '/' . $filename]);
        } else {
            Product::find($result->id)->update(['productSijil' => null]);
        }




        Notify::success("BERJAYA TAMBAH PRODUK.", "BERJAYA", ["closeButton" => true]);
        return back();
    }




    public function listProducts($company_id)
    {

        $productlist = Product::where('company_id', $company_id)->get();



        return DataTables::of($productlist)

            ->editColumn('created_at', function ($user) {

                $productSijilRaR = Upload::retrieve_file('company_products', $user->_id)->first();


                return [
                    'display' => Carbon::parse($user->created_at)->format('d/m/Y H:i:s A'),
                ];
            })->editColumn('brand', function ($user) {
                return $user->brand ? $user->brand : '';
            })->editColumn('description', function ($user) {
                return  $user->description ? $user->description : '';
            })->editColumn('sijil', function ($user) {
                return $user->sijil ? $user->sijil : 'N/A';
            })->editColumn('productImg', function ($user) {
                // return $user->productImg?'<img src="{{asset(storage/. $user->productImg)}}" class="img" width="50" height="30">':'';
                return $user->productImg ? '<img src="/storage/' . $user->productImg . '" class="img" width="50" height="30">' : 'no';
            })
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
            @if($productSijil)
            <a  class="btn btn-labeled btn-success" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT BUKTI SIJIL" href="/company/download-sijil?path={{$productSijil}}" >
            <i class="fa fa-download"></i>
            </a>
            @endif
            <a  class="btn btn-labeled btn-danger text-white" type="button"  data-placement="top" data-toggle="tooltip" href="/company/delete-product/{{$_id}}">
                <i class="fa fa-trash"></i>
            </a>  
            
        
        ')


            ->make(true);
    }

    public function deleteProducts($id)
    {
        $product = Product::find($id);
        $product_path = "public/" . $product->productImg;
        $sijil_path = "public/" . $product->productSijil;
        if (Storage::exists($product_path)) Storage::delete($product_path);
        if (Storage::exists($sijil_path)) Storage::delete($sijil_path);
        $product->delete();
        Notify::error("BERJAYA PADAM PRODUK.", "PADAM", ["closeButton" => true]);
        return back();
    }

    public function downloadSijil(Request $request)
    {
        $download_path = 'public/' . $request->path;
        if (Storage::exists($download_path)) {
            $file = Storage::disk('local')->get($download_path);
            return Response($file)
                ->header('Content-Type', 'application/zip');
        } else {
            Notify::error("FAIL TIDAK TERSEDIA.", "RALAT", ["closeButton" => true]);
            return back();
        }
    }


    public function listCompanyMembers($company_id)
    {

        if (in_array(Auth::user()->role->name, ["teacher", "secretariat", "admin"])) {
            $companyUser = User_archive::where(['company_id' => $company_id])->orderBy('roles_id', "desc")->get();
        }

        $usercollection = $companyUser->map(function ($user) use ($companyUser) {

            if (in_array($user->role->name, ["teacher"])) $rol = strtoupper("Penyelia");
            if (in_array($user->role->name, ["student"])) {
                $rol = ($user->position && $user->position->name) ? strtoupper($user->position->name) : "N/A";
            }

            $data = [
                'id' => $user->user_id,
                'name' => strtoupper($user->user->details->fullName),
                'nric' => $user->user->nric,
                'role' => $rol,
                'state' => ($user->user->details && is_object($user->user->details->state)) ? $user->user->details->state->name : "N/A",
                'region'=> ($user->user->details && is_object($user->user->details->region)) ? $user->user->details->region->name : "N/A",
                'link' => (in_array($user->role->name, ["teacher"])) ? "/mye-usahawan/teacher/$user->user_id" : "/mye-usahawan/student/$user->user_id"
            ];

            if (Auth::user()->_id == $user->user_id) {
                $data['link'] = "/account-setting";
            }
            if (in_array(Auth::user()->role->name, ['teacher']) && $user->role->name == "student") {
                $data['link'] = "/mye-usahawan/supervision-student/$user->user_id";
            }
            return $data;
        })->filter();

        return DataTables::of($usercollection)
            ->escapeColumns([])
            ->addIndexColumn()
            ->addColumn('action', '
            <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="LIHAT" href={{$link}}>
                <i class="fa fa-eye"></i>
            </a>
            ')->addColumn('edit', '
            <a  class="btn btn-labeled btn-info" type="button" data-toggle="tooltip" data-placement="top" title="KEMASKINI" href={{$link}}>
                <i class="fa fa-eye"></i>
            </a>
            ')
            ->make(true);
    }



    public function certificate(Request $request, $company_id)
    {
        set_time_limit(6000);
        $user = Auth::User();
        $usercollection = User::getUser($user);
        $event = Event::where('_id', $event_id)->firstOrFail();
        $pdf = PDF::loadView('event.attendance.certificate', compact('usercollection', 'event'));
        return $pdf->download('certificate.pdf');

        // return view('event.attendance.certificate',compact('usercollection','event'));
    }



    public function addCompanyMember(Request $request)
    {

        $user_id = $request->input('user_id');
        $company_id = $request->input('company_id');
        $institution_id = $request->input('institution_id');
        $year = $request->input('year');

        // dd($user_id);

        if ($user_id) {
            foreach ($user_id as $id) {
                $usr = User::where(['institution_id' => $institution_id, '_id' => $id, 'year' => (int)$year])->update(['company_id' => $company_id]);
                $user_archive = User_archive::where(['institution_id' => $institution_id, 'user_id' => $id, 'year' => (int)$year])->update(['company_id' => $company_id]);
            }
            User_archive::where(['institution_id' => $institution_id, 'year' => (int)$year])->whereNotIn('user_id', $user_id)->update(['company_id' => ""]);
            User::where(['institution_id' => $institution_id, 'year' => (int)$year])->whereNotIn('_id', $user_id)->update(['company_id' => ""]);
            Notify::success("BERJAYA DITAMBAH.", "BERJAYA", ["closeButton" => true]);
            return back();
        } else {
            Notify::error("TIADA PENGGUNA DIPILIH.", "RALAT", ["closeButton" => true]);
            return back();
        }
    }
}
