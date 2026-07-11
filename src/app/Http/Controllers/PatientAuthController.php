<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PatientAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (auth()->check() && auth()->user()?->hasRole('patient')) {
            return redirect()->route('patient.dashboard');
        }

        return view('patient.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        $remember = $request->boolean('remember');

        $loginData = [
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => 'patient',
            'is_active' => true,
        ];

        if (! Auth::attempt($loginData, $remember)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password pasien tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('patient.dashboard');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (auth()->check() && auth()->user()?->hasRole('patient')) {
            return redirect()->route('patient.dashboard');
        }

        return view('patient.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:6', 'confirmed'],

                'nik' => ['required', 'string', 'max:30'],
                'date_of_birth' => ['required', 'date'],
                'gender' => ['required', 'in:male,female'],
                'phone' => ['required', 'string', 'max:30'],
                'address' => ['required', 'string', 'max:1000'],
            ],
            [
                'name.required' => 'Nama lengkap wajib diisi.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.required' => 'Password wajib diisi.',
                'password.min' => 'Password minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi password tidak sama.',

                'nik.required' => 'NIK wajib diisi.',
                'date_of_birth.required' => 'Tanggal lahir wajib diisi.',
                'date_of_birth.date' => 'Format tanggal lahir tidak valid.',
                'gender.required' => 'Jenis kelamin wajib dipilih.',
                'gender.in' => 'Jenis kelamin tidak valid.',
                'phone.required' => 'Nomor HP wajib diisi.',
                'address.required' => 'Alamat wajib diisi.',
            ]
        );

        $validator->after(function ($validator) use ($request) {
            if (Schema::hasColumn('patients', 'nik')) {
                $nikExists = Patient::query()
                    ->where('nik', $request->input('nik'))
                    ->exists();

                if ($nikExists) {
                    $validator->errors()->add('nik', 'NIK sudah terdaftar.');
                }
            }

            if (Schema::hasColumn('patients', 'identity_number')) {
                $nikExists = Patient::query()
                    ->where('identity_number', $request->input('nik'))
                    ->exists();

                if ($nikExists) {
                    $validator->errors()->add('nik', 'NIK sudah terdaftar.');
                }
            }
        });

        $validated = $validator->validate();

        $user = DB::transaction(function () use ($validated) {
            $user = new User();
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            $user->password = $validated['password'];
            $user->role = 'patient';
            $user->is_active = true;
            $user->save();

            $patient = new Patient();

            if (Schema::hasColumn('patients', 'user_id')) {
                $patient->user_id = $user->id;
            }

            if (Schema::hasColumn('patients', 'name')) {
                $patient->name = $validated['name'];
            }

            if (Schema::hasColumn('patients', 'medical_record_number')) {
                $patient->medical_record_number = $this->generateMedicalRecordNumber();
            }

            if (Schema::hasColumn('patients', 'medical_record_no')) {
                $patient->medical_record_no = $this->generateMedicalRecordNumber();
            }

            if (Schema::hasColumn('patients', 'mr_number')) {
                $patient->mr_number = $this->generateMedicalRecordNumber();
            }

            if (Schema::hasColumn('patients', 'code')) {
                $patient->code = $this->generateMedicalRecordNumber();
            }

            if (Schema::hasColumn('patients', 'nik')) {
                $patient->nik = $validated['nik'];
            }

            if (Schema::hasColumn('patients', 'identity_number')) {
                $patient->identity_number = $validated['nik'];
            }

            if (Schema::hasColumn('patients', 'date_of_birth')) {
                $patient->date_of_birth = $validated['date_of_birth'];
            }

            if (Schema::hasColumn('patients', 'birth_date')) {
                $patient->birth_date = $validated['date_of_birth'];
            }

            if (Schema::hasColumn('patients', 'dob')) {
                $patient->dob = $validated['date_of_birth'];
            }

            if (Schema::hasColumn('patients', 'gender')) {
                $patient->gender = $validated['gender'];
            }

            if (Schema::hasColumn('patients', 'sex')) {
                $patient->sex = $validated['gender'];
            }

            if (Schema::hasColumn('patients', 'phone')) {
                $patient->phone = $validated['phone'];
            }

            if (Schema::hasColumn('patients', 'phone_number')) {
                $patient->phone_number = $validated['phone'];
            }

            if (Schema::hasColumn('patients', 'whatsapp')) {
                $patient->whatsapp = $validated['phone'];
            }

            if (Schema::hasColumn('patients', 'address')) {
                $patient->address = $validated['address'];
            }

            if (Schema::hasColumn('patients', 'is_active')) {
                $patient->is_active = true;
            }

            $patient->save();

            return $user;
        });

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('patient.dashboard')
            ->with('success', 'Registrasi akun pasien berhasil.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('patient.login');
    }

    private function generateMedicalRecordNumber(): string
    {
        $year = now()->format('Y');

        $columns = [
            'medical_record_number',
            'medical_record_no',
            'mr_number',
            'code',
        ];

        $column = collect($columns)
            ->first(fn ($item) => Schema::hasColumn('patients', $item));

        if (! $column) {
            return 'RM-' . $year . '-' . str_pad((string) random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        }

        $lastPatient = Patient::query()
            ->where($column, 'like', 'RM-' . $year . '-%')
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($lastPatient) {
            $lastCode = (string) data_get($lastPatient, $column);
            $lastNumber = (int) substr($lastCode, -4);
        }

        $nextNumber = $lastNumber + 1;

        return 'RM-' . $year . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}