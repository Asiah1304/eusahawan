<?php

namespace App\Models;
use  App\Http\Controllers\DocumentController;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;
use Illuminate\Http\Request;
use Jenssegers\Mongodb\Auth\User as Authenticatable;
use App\Models\User_roles as Roles;
use App\Models\Company_positions as Positions;
use App\Models\User_details as Details;
use App\Models\User_occupation as Occupation;
use App\Models\User_archive as UserArchives;

use App\Models\Institution;
use App\Models\Company;
use App\Models\Document_upload;
use App\Models\Supervision;
use App\Models\Grade;

use Carbon\Carbon;

use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\LockableTrait;
use ReflectionMethod;

class User extends Authenticatable 
{
    use LockableTrait;
    protected $connection = 'mongodb';

    /**
         * Status   isActive    registerComplete    hasApproved
         * init         1                0                   0           -- pending at user side, not show at admin
         * pending      1               1               0           -- pending at admin
         * approve      1               1               1           -- approved by admin
         * reject       1               0               1           -- pending at user to complete the user profile
         * cancel       -- delete user from db
         * 
         */
        //student account will have isActive 0, registerComplete 1, isApproved 1
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nric',
        'password',
        'roles_id',
        'year',
        'company_id',
        'positions_id',
        'grade_id',
        'institution_id',
        'email',
        'year',
        'phoneNumber',
        'lockout_time',
        'registerComplete',
        'isActive',
        'isApproved',
        'last_seen',
        'isBanned',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_seen' => 'datetime',
    ];

    private static $relationshipDepth = 0;
    private static $processedMethods = [];

    public function getRelationships()
    {
        if (self::$relationshipDepth > 5) { // Naikkan depth limit ke 5 untuk testing
            \Log::info("Skipping getRelationships() - depth too deep");
            return [];
        }

        self::$relationshipDepth++; // Tambah depth counter

        $relationships = [];
        $methods = get_class_methods($this);

        foreach ($methods as $method) {
            try {
                if (in_array($method, self::$processedMethods)) {
                    \Log::info("Skipping already processed: " . $method);
                    continue;
                }
                self::$processedMethods[] = $method;

                \Log::info("Processing method: " . $method); // Debug log

                $returnType = $this->getRelationValue($method);

                if ($returnType === null) {
                    \Log::info("Skipping: " . $method . " (return null)");
                    continue;
                }

                if (
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsToMany
                ) {

                    $relationships[] = [
                        'relation_name' => $method,
                        'related_model' => get_class($returnType->getRelated()),
                        'foreign_key' => $returnType->getForeignKeyName()
                    ];

                    \Log::info("Detected relationship: " . $method);
                }
            } catch (\Throwable $e) {
                \Log::error("Error processing method: " . $method . " - " . $e->getMessage());
            }
        }

        self::$relationshipDepth--; // Kurangkan depth counter
        return $relationships;
    }


    public function role()
    {
        return $this->hasOne(Roles::class, '_id','roles_id');
    }

    public function position()
    {
        return $this->hasOne(Positions::class, '_id','positions_id');
    }

    public function details(){
        return $this->hasOne(Details::class,'user_id','_id');
    }

    public function occupation(){
        return $this->hasOne(Occupation::class,'user_id','_id');
    }

    public function institution(){
        return $this->hasOne(Institution::class, '_id','institution_id');
    }

    public function company(){
        return $this->hasOne(Company::class,'_id', 'company_id');
    }

    public function userarchives(){
        return $this->hasMany(UserArchives::class,'user_id','_id');
    }


    // public function mentor(){
    //     return $this->belongsTo(self::class,'mentor_id');
    // }
    
    // public function mentee(){
    //     return $this->hasMany(self::class,'_id', 'mentor_id');
    // } 

    public function grade(){
        return $this->hasOne(Grade::class, '_id', 'grade_id');
    }


    public static function deleteRecord($id){
       
        if(!empty(User::find($id))){
            User::find($id)->delete();
            Details::where('user_id',$id)->delete();
        }
        return true;

    }

    public function nricFile(){
        return $this->hasOne(Document_upload::class, 'refer_id', '_id');
    }

  


    public static function getUser($user){
        $collection = collect($user);
       
        $collection= $collection->merge(collect(
            ['role' => $user->role->name,
            "institution" => ($user->institution) ? collect($user->institution)->get('name') : '', 
            'state_name'=>  ($user->details) ? collect($user->details->state)->get('name') : "", 
            'region_name' => ($user->details) ?collect($user->details->region)->get('name') : '',
            'state_company' => ($user->company) ?collect($user->company->state)->get('name') : '',
            'region_company' => ($user->company) ?collect($user->company->region)->get('name') : '',
            'sector_name' => ($user->company) ?collect($user->company->sector)->get('name') : '',




        ]))
        ->merge(collect($user->details)->map(function($details){
            return $details;
        }))
        ->merge(collect($user->occupation)->map(function($occupation){
            return $occupation;
            
        }))  
                          
        ->merge(collect(['company' => collect($user->company)]));
        
        return $collection;

    }

    public static function updateUser(Request $request,$id){
        
        $user = $request->only('email','institution_id', 'roles_id');
        $user_details = $request->only('phoneNumber','address','state_id','region_id','postcode');
        $user_occupation = $request->only('eduLevel','occupation','position','expertise','start_year','end_year');
        $nric_file = $request->file('uploadNRIC');
        $profile_img =  $request->file('profileImg');
        $fullName = $request->only('fullName');

        if(!empty($user)) User::where('_id',$id)->update($user);

        if(Details::where('user_id',$id)->exists()){
            Details::where('user_id',$id)->update(array_merge(['fullName'=>strtoupper($fullName['fullName'])] ,$user_details));
        }
        else if(!empty( $user_details) > 0)  Details::create(array_merge(['user_id'=>$id], ['fullName'=>strtoupper($fullName['fullName'])], $user_details));

        if(Occupation::where('user_id',$id)->exists()){
            Occupation::where('user_id',$id)->update($user_occupation);
        }
        else if(!empty($user_occupation) > 0)  Occupation::create(array_merge(['user_id'=>$id],$user_occupation));

        //Upload File
        if($nric_file) $storage= Document_upload::upload_file('users',$id,'private','nric',$request->file('uploadNRIC'));
        if($profile_img) DocumentController::upload_profileImg($request->file('profileImg'),$id);

        if(User::where(['_id' => $id, 'isApproved'=>1,'registerComplete'=>0])->first()){
            User::where(['_id' => $id, 'isApproved'=>1,'registerComplete'=>0])->update(['isApproved' => 0,'registerComplete'=>1]);
        }else   User::where('_id',$id)->update(['registerComplete'=>1]);
      
        return true;
    }

    public function calculateAge()
    {
        $birthYear = substr($this->nric, 0, 2);
        $birthMonth = substr($this->nric, 2, 2);
        $birthDay = substr($this->nric, 4, 2);

        $centuryPrefix = $birthYear > date('y') ? '19' : '20';
        $fullBirthYear = $centuryPrefix . $birthYear;

        $dob = Carbon::create($fullBirthYear, $birthMonth, $birthDay);

        return $dob->age;
    }

    public function calculateGender()
    {
        $lastDigit = substr($this->nric, -1);
        return (intval($lastDigit) % 2 == 0) ? 'P' : 'L';
    }
    
}
