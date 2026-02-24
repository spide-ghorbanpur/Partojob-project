<?php

namespace Modules\AppStartup\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Modules\AppSetting\Models\AppSetting;
use function Pest\Laravel\getConnection;

class AppStartup extends Component
{
    public string $databaseSelected = '';
    public int $step = 1;

    public function mount()
    {
        if (DB::connection()->getDatabaseName() !== '') {
            while (!Schema::hasTable('users')) {
                \Illuminate\Support\Facades\Artisan::call('migrate');
                \Illuminate\Support\Facades\Artisan::call('migrate:fresh --seed');
                \Illuminate\Support\Facades\Artisan::call('optimize:clear');
            }
            if (Schema::hasTable('users')) {
                $this->step = 2;
            }
        }
    }

    public $database_form = [
        'database_name' => '',
        'database_user_name' => '',
        'database_password' => '',
        'database_host' => '',
    ];

    public $website_form = [
        'website_name' => '',
        'first_name' => '',
        'last_name' => '',
        'email' => '',
        'password' => '',
    ];

    protected function rules()
    {
        if ($this->step === 1) {
            return [
                'database_form.database_name' => ['required'],
                'database_form.database_user_name' => ['required'],
//                'database_form.database_password' => ['required'],
                'database_form.database_host' => ['required'],
            ];
        } elseif ($this->step === 2) {
            return [
                'website_form.website_name' => ['required'],
                'website_form.first_name' => ['required'],
                'website_form.last_name' => ['required'],
                'website_form.email' => ['required', 'email'],
                'website_form.password' => ['required', 'min:8'],
            ];
        }
    }

    protected $validationAttributes = [
        'database_form.database_name' => 'نام پایگاه داده',
        'database_form.database_user_name' => 'نام کاربری پایگاه داده',
        'database_form.database_password' => 'رمز عبور پایگاه داده',
        'database_form.database_host' => 'هاست پایگاه داده',
        'website_form.website_name' => 'عنوان پلتفرم',
        'website_form.first_name' => 'نام مدیر',
        'website_form.last_name' => 'نام خانوادگی مدیر',
        'website_form.email' => 'ایمیل مدیر',
        'website_form.password' => 'رمزعبور مدیر',
    ];

    #[Layout('layouts.admin.auth.master')]
    public function render()
    {
        return view('appstartup::app-startup');
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate();
            try {
                $conn = new \PDO("mysql:host=" . $this->database_form['database_host'] . ";dbname=" . $this->database_form['database_name'], $this->database_form['database_user_name'], $this->database_form['database_password']);
                $this->databaseSelected = 'ok';
            } catch (\PDOException $pe) {
                $this->databaseSelected = 'nok';
            }
        } elseif ($this->step === 2) {
            $this->validate();
            $Resource = resolve('UserResource');
            $this->website_form['role'] = 'admin' ;
            AppSetting::updateOrCreate([
                'meta_key' => 'site_title',
                'meta_value' => $this->website_form['website_name'],
            ]);

            if ($Resource->create($this->website_form)) {
                $this->step = 3;
            }
        }
    }

    public function prevStep()
    {
        if ($this->step === 2 && DB::connection()->getDatabaseName() !== '') {
            $this->step = 2;
        } else {

            $this->step -= 1;
        }
    }

    public function databseOK()
    {
        if ($this->databaseSelected === 'ok') {
            if (file_exists(base_path('.env'))) {
                if (DB::connection()->getDatabaseName() === '' ){
                    file_put_contents(base_path('.env'), '
DB_CONNECTION=mysql
DB_HOST=' . $this->database_form['database_host'] . '
DB_PORT=3306
DB_DATABASE=' . $this->database_form['database_name'] . '
DB_USERNAME=' . $this->database_form['database_user_name'] . '
DB_PASSWORD=' . $this->database_form['database_password'] . '
', FILE_APPEND | LOCK_EX);
                    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
                    $this->step = 2;
                    $this->databaseSelected = '';
                }
            }
        } else {
            $this->databaseSelected = '';
        }
    }

    public function complete()
    {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        $this->redirect('auth/login', true);
    }
}
