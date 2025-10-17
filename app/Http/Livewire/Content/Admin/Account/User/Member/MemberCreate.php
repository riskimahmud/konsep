<?php

namespace App\Http\Livewire\Content\Admin\Account\User\Member;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Role;
use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class MemberCreate extends Component
{
    use AuthorizesRequests;
    
    protected $listeners = [
        'index'
    ];

    /**
     * define public variable
     */
    public $name;
    public $phone_number;
    public $email;

    /**
     * return mount function
     */
    public function mount()
    {
        $this->authorize('User-Member-Create');
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.account.user.member.index');
    }

    /**
     * store function
     */
    public function store()
    {
        $this->validate(
            [
                'name'         => 'required',
                'phone_number' => 'required|unique:users,phone_number',
                'email'        => 'required|email|unique:users,email',
            ]
        );

        $data = User::create([
            'name'         => $this->name,
            'phone_number' => $this->phone_number,
            'email'        => $this->email,
            'password'     => Hash::make('password'),
        ]);

        UserOtp::create([
            'user_id' => $data->id,
            'otp'     => Hash::make(4444),
        ]);

        $data->assignRole('Member');
        AlertHelper::alertSuccess($this, 'Berhasil Meyimpan', 'Data berhasil disimpan');
        LogActivityHelper::addToLog('User Member Create '.$this->name);
    }

    public function render()
    {
        $title = "User Member";
        $footer = "";

        $data = Role::all();

        return view('livewire.content.admin.account.user.member.member-create', compact('title', 'footer', 'data'));
    }

}
