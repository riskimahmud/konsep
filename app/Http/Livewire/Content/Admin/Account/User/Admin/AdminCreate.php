<?php

namespace App\Http\Livewire\Content\Admin\Account\User\Admin;

use App\Helpers\AlertHelper;
use App\Helpers\LogActivityHelper;
use App\Models\Role;
use App\Models\User;
use App\Models\UserOtp;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class AdminCreate extends Component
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
        $this->authorize('User-Admin-Create');
    }

    /**
     * return index function
     */
    public function index()
    {
        //redirect
        return redirect()->route('auth.account.user.admin.index');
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

        $data->assignRole('Admin');
        AlertHelper::alertSuccess($this, 'Berhasil Menyimpan', 'Data berhasil disimpan');
        LogActivityHelper::addToLog('User Admin Create ' . $this->name);
    }

    public function render()
    {
        $title = "User Admin";
        $footer = "";

        $data = Role::all();

        return view('livewire.content.admin.account.user.admin.admin-create', compact('title', 'footer', 'data'));
    }
}
