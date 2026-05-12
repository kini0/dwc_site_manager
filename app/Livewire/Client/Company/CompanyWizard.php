<?php

namespace App\Livewire\Client\Company;

use App\Models\Company;
use App\Models\Director;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Profil entreprise')]
class CompanyWizard extends Component
{
    public ?int $companyId = null;
    public int $step = 1;
    public int $totalSteps = 2;

    // Section 1 - entreprise
    public string $legal_name = '';
    public ?string $trade_name = null;
    public string $legal_form = 'SARL';
    public string $siret = '';
    public string $hq_address = '';
    public ?string $billing_address = null;
    public array $commercial_contact = ['name' => '', 'email' => '', 'phone' => ''];
    public ?array $accounting_contact = ['name' => '', 'email' => '', 'phone' => ''];
    public ?array $secretariat_contact = ['name' => '', 'email' => '', 'phone' => ''];
    public string $payment_method = 'virement';
    public string $billing_frequency = 'monthly';
    public ?string $billing_frequency_other = null;

    // Section 2 - dirigeant
    public string $civility = 'M';
    public string $director_first_name = '';
    public string $director_last_name = '';
    public ?string $birth_date = null;
    public string $director_email = '';
    public ?string $phone_landline = null;
    public string $phone_mobile = '';

    /** Champs appartenant à chaque étape — sert à savoir où sauter en cas d'erreur. */
    private array $stepFields = [
        1 => ['legal_name', 'legal_form', 'siret', 'hq_address',
              'commercial_contact.name', 'commercial_contact.email', 'commercial_contact.phone',
              'payment_method', 'billing_frequency'],
        2 => ['civility', 'director_first_name', 'director_last_name',
              'birth_date', 'director_email', 'phone_mobile'],
    ];

    public function mount(): void
    {
        $existing = auth()->user()->companies()->with('director')->first();
        if ($existing) {
            $this->companyId           = $existing->id;
            $this->legal_name          = $existing->legal_name;
            $this->trade_name          = $existing->trade_name;
            $this->legal_form          = $existing->legal_form;
            $this->siret               = $existing->siret;
            $this->hq_address          = $existing->hq_address;
            $this->billing_address     = $existing->billing_address;
            $this->commercial_contact  = $existing->commercial_contact ?? $this->commercial_contact;
            $this->accounting_contact  = $existing->accounting_contact ?? $this->accounting_contact;
            $this->secretariat_contact = $existing->secretariat_contact ?? $this->secretariat_contact;
            $this->payment_method      = $existing->payment_method;
            $this->billing_frequency   = $existing->billing_frequency;
            $this->billing_frequency_other = $existing->billing_frequency_other;

            if ($d = $existing->director) {
                $this->civility            = $d->civility;
                $this->director_first_name = $d->first_name;
                $this->director_last_name  = $d->last_name;
                $this->birth_date          = $d->birth_date?->format('Y-m-d');
                $this->director_email      = $d->email;
                $this->phone_landline      = $d->phone_landline;
                $this->phone_mobile        = $d->phone_mobile;
            }
        }
    }

    public function rules(): array
    {
        return [
            'legal_name'        => ['required', 'string', 'max:180'],
            'legal_form'        => ['required', 'string', 'max:40'],
            'siret'             => ['required', 'string', 'size:14'],
            'hq_address'        => ['required', 'string'],
            'commercial_contact.name'  => ['required', 'string', 'max:120'],
            'commercial_contact.email' => ['required', 'email'],
            'commercial_contact.phone' => ['required', 'string', 'max:30'],
            'payment_method'    => ['required', 'string'],
            'billing_frequency' => ['required', 'in:monthly,yearly,other'],

            'civility'            => ['required', 'in:M,Mme,Mx'],
            'director_first_name' => ['required', 'string', 'max:100'],
            'director_last_name'  => ['required', 'string', 'max:100'],
            'birth_date'          => ['required', 'date'],
            'director_email'      => ['required', 'email'],
            'phone_mobile'        => ['required', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'commercial_contact.name.required'  => "Le nom du contact commercial est obligatoire.",
            'commercial_contact.email.required' => "L'e-mail du contact commercial est obligatoire.",
            'commercial_contact.email.email'    => "L'e-mail du contact commercial doit être valide.",
            'commercial_contact.phone.required' => "Le téléphone du contact commercial est obligatoire.",
            'siret.size'    => "Le SIRET doit faire exactement 14 chiffres.",
            'birth_date.required' => "La date de naissance du dirigeant est obligatoire.",
        ];
    }

    public function nextStep(): void
    {
        $this->step = min($this->step + 1, $this->totalSteps);
    }

    public function previousStep(): void
    {
        $this->step = max($this->step - 1, 1);
    }

    public function save(): void
    {
        try {
            $this->validate();
        } catch (ValidationException $e) {
            // Sauter sur la section qui contient la première erreur, pour la rendre visible.
            $firstErrorKey = array_key_first($e->errors());
            foreach ($this->stepFields as $stepNumber => $fields) {
                if (in_array($firstErrorKey, $fields, true)) {
                    $this->step = $stepNumber;
                    break;
                }
            }
            // Re-throw pour que Livewire affiche les erreurs.
            throw $e;
        }

        try {
            DB::transaction(function () {
                $company = Company::updateOrCreate(
                    ['id' => $this->companyId],
                    [
                        'owner_user_id'           => auth()->id(),
                        'legal_name'              => $this->legal_name,
                        'trade_name'              => $this->trade_name,
                        'legal_form'              => $this->legal_form,
                        'siret'                   => $this->siret,
                        'hq_address'              => $this->hq_address,
                        'billing_address'         => $this->billing_address,
                        'commercial_contact'      => $this->commercial_contact,
                        'accounting_contact'      => $this->accounting_contact,
                        'secretariat_contact'     => $this->secretariat_contact,
                        'payment_method'          => $this->payment_method,
                        'billing_frequency'       => $this->billing_frequency,
                        'billing_frequency_other' => $this->billing_frequency_other,
                    ]
                );

                Director::updateOrCreate(
                    ['company_id' => $company->id],
                    [
                        'civility'       => $this->civility,
                        'first_name'     => $this->director_first_name,
                        'last_name'      => $this->director_last_name,
                        'birth_date'     => $this->birth_date,
                        'email'          => $this->director_email,
                        'phone_landline' => $this->phone_landline,
                        'phone_mobile'   => $this->phone_mobile,
                    ]
                );

                $this->companyId = $company->id;
            });
        } catch (\Throwable $e) {
            // Surface l'erreur réelle au lieu d'un échec silencieux.
            $this->addError('save_error', "Erreur lors de l'enregistrement : " . $e->getMessage());
            return;
        }

        session()->flash('success', "Fiche entreprise enregistrée avec succès.");
        $this->redirect(route('client.dashboard'), navigate: true);
    }

    public function render()
    {
        return view('livewire.client.company.company-wizard');
    }
}
