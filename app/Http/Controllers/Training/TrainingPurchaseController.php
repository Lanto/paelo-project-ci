<?php

namespace App\Http\Controllers\Training;

use App\Http\Controllers\Controller;
use App\Jobs\TrainingPurchaseQuoteEmail;
use App\Mail\TrainingPurchaseQuote;
use App\Models\Company;
use App\Models\Department;
use App\Models\EmployeCategory;
use App\Models\Employer;
use App\Models\Group;
use App\Models\Langs;
use App\Models\Location;
use App\Models\PlaceOfBirth;
use App\Models\Role;
use App\Models\Section;
use App\Models\Subdepartment;
use App\Models\Subjob;
use App\Models\Team;
use App\Models\Training;
use App\Models\TrainingCreditExchangeRate;
use App\Models\TrainingCreditPurchase;
use App\Models\TrainingCreditUsage;
use App\Models\User;
use App\Models\Work;
use App\Models\WorkStatus;
use App\Models\training_credit_Exchange_rate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Stripe\Stripe;
use Stripe\Customer;
use Stripe\Exception\ApiConnectionException;
use Stripe\Exception\ApiErrorException;
use Stripe\InvoiceItem;
use Stripe\Invoice;
use Stripe\Webhook;

class TrainingPurchaseController extends Controller
{
    protected $training_credit_exchange_rate;
    protected $data;

    /**
     * contruct
     */
    public function __construct(Request $request)
    {
        parent::__construct($request);

        $data = [];

        if (isset($this->user))
        {
            $training_credit_exchange_rate = TrainingCreditExchangeRate::where('active', 1)->orderBy('id', 'desc')->first();
            $this->training_credit_exchange_rate = $training_credit_exchange_rate;
            $credit = $training_credit_exchange_rate->credit;
            $dollar = $training_credit_exchange_rate->dollar;
            $rate = $credit ? round($dollar / $credit, 4) : 0;

            $stripe_customer_id = false;
            $stripe_type = false;
            if ($this->user->company->stripe_customer_id) 
            {
                $stripe_customer_id = $this->user->company->stripe_customer_id;
                $stripe_type = 'company';
            } 
            else if ($this->user->stripe_customer_id) 
            {
                $stripe_customer_id = $this->user->stripe_customer_id;
                $stripe_type = 'user';
            }

            $available_credit = TrainingCreditPurchase::where('company_id', $this->company->id)->where('paid', 1)->sum('credit');
            $unpaid_credit = TrainingCreditPurchase::where('company_id', $this->company->id)->where('paid', 0)->sum('credit');
            $used_credit = TrainingCreditUsage::where('company_id', $this->company->id)->sum('credit');
            $available_credit = $available_credit - $used_credit;

            $data['stripe_type'] = $stripe_type;
            $data['stripe_customer_id'] = $stripe_customer_id;
            $data['credit'] = $credit;
            $data['dollar'] = $dollar;
            $data['rate'] = $rate;
            $data['available_credit'] = $available_credit;
            $data['unpaid_credit'] = $unpaid_credit;
            $data['used_credit'] = $used_credit;
            $data['rate'] = $rate;
        }

        $this->data = $data;
    }

    /**
     * index
     */
    public function index(Request $request)
    {
        $data = $this->data;

        $qb_training_credit_usages = TrainingCreditUsage::select('*');
        if (!$this->company->is_admin_paid_training) {
            $qb_training_credit_usages->where('company_id', $this->company->id);
        }
        $qb_training_credit_usages = $qb_training_credit_usages->orderBy('date', 'desc')->orderBy('id', 'desc');
        $training_credit_usages = $qb_training_credit_usages->paginate($this->setting->paginate);

        $company_ids = Company::where('is_admin_paid_training', 1)->pluck('id');
        $trainings = Training::select('id', 'name', 'prefix', 'cost')
            ->whereIn('company_id', $company_ids)
            ->where('active', 1)
            ->where('paid', 1)
            ->orderBy('name')
            ->orderBy('prefix')
            ->get();
        $data['training_credit_usages'] = $training_credit_usages;
        $data['trainings'] = $trainings;

        return view('training.purchase.index', $data);
    }

    /**
     * destroy
     */
    public function destroy(Request $request)
    {
        $id = $request->input('id');
        $training_credit_usage = TrainingCreditUsage::find($id);
        if ($training_credit_usage) {
            $this->check_company($training_credit_usage);

            $training_credit_usage->delete();

            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } else {
            $this->not_found();
        }
    }

    /**
     * history_adding_credits
     */
    public function history_adding_credits(Request $request)
    {
        $data = $this->data;

        $qb_training_credit_purchases = TrainingCreditPurchase::select('*');
        if (!$this->company->is_admin_paid_training) {
            $qb_training_credit_purchases->where('company_id', $this->company->id);
        }
        $qb_training_credit_purchases = $qb_training_credit_purchases->orderBy('date', 'desc')->orderBy('id', 'desc');
        $training_credit_purchases = $qb_training_credit_purchases->paginate($this->setting->paginate);

        $companies = Company::where('is_admin_paid_training', 0)->orderBy('name', 'asc')->get();

        $data['training_credit_purchases'] = $training_credit_purchases;
        $data['companies'] = $companies;

        return view('training.purchase.history-adding-credit', $data);
    }

    /**
     * request_quote_credits
     */
    public function request_quote_credits(Request $request)
    {
        $email_request = $this->user->email ?? $this->user->email2;
        $email_from = 'support@paelo.ca';
        $email_to = $this->training_credit_exchange_rate ? $this->training_credit_exchange_rate->email : 'mfabrice@paelo.ca';
        $name = $request->input('name');
        $amount = $request->input('amount');
        $applicant_message = $request->input('message');
        if ($email_from && $email_to && $name && $amount && $applicant_message) {
            $email_to = explode(',', $email_to);
            $data = [
                'company_name' => $this->company->name,
                'name' => $name,
                'amount' => $amount,
                'applicant_message' => $applicant_message,
                'email_from' => $email_from,
                'email_to' => $email_to,
                'email_request' => $email_request,
                'user' => $this->user
            ];
            try {
                TrainingPurchaseQuoteEmail::dispatchSync($data);
            } catch (\Exception $e) {
                \Log::error('[TrainingPurchase] Erreur envoi mail devis: ' . $e->getMessage());
                return redirect()->back()->with('error', __('app.error_sending_quote_request') . ' — ' . $e->getMessage());
            }
            return redirect()->back()->with('success', __('app.request_quote_for_adding_credits_send'));
        } else {
            \Log::warning('[TrainingPurchase] Données manquantes pour envoi devis', [
                'email_to' => $email_to,
                'name' => $name,
                'amount' => $amount,
                'message' => $applicant_message,
            ]);
            return redirect()->back()->with('error', __('app.error_sending_quote_request'));
        }
    }

    /**
     * store_credit_purchase
     */

    public function store_credit_purchase(Request $request)
    {
        $amount_credit = $request->input('amount_credit') ?? 0;
        $amount_dollar = $request->input('amount_dollar') ?? 0;
        $amount_cents = $amount_dollar * 100;
        $description = __('app.buy_credits') . " ($amount_credit)";
        $email = $this->user->email ?? $this->user->email2;

        // On initialise la clé Stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            // 1. Récupération de l'ID actuel (depuis le constructeur ou la BDD)
            $stripe_customer_id = $this->data['stripe_customer_id'];
            $customer = null;

            // 2. VÉRIFICATION : Si on a un ID, on vérifie s'il existe vraiment chez Stripe
            if ($stripe_customer_id && !is_numeric($stripe_customer_id)) {
                try {
                    $customer = Customer::retrieve($stripe_customer_id);
                } catch (\Stripe\Exception\InvalidRequestException $e) {
                    // Si Stripe ne trouve pas l'ID (No such customer), on repart à zéro
                    $stripe_customer_id = null;
                }
            } else {
                $stripe_customer_id = null;
            }

            // 3. CRÉATION : Si pas d'ID ou ID invalide, on crée le client chez Stripe
            if (!$stripe_customer_id) {
                $customer = Customer::create([
                    'email' => $email,
                    'name' => $this->user->fname . ' ' . $this->user->lname,
                    'address' => [
                        'country' => 'CA',
                        'state' => 'QC',
                    ],
                    'tax' => [
                        'validate_location' => 'deferred',
                    ],
                    'metadata' => [
                        'user_id' => $this->user->id,
                        'company_id' => $this->company->id
                    ]
                ]);
                $stripe_customer_id = $customer->id;

                // 4. MISE À JOUR : On met à jour les DEUX tables (users et companies)
                // Mise à jour User
                $user = User::find($this->user->id);
                $user->stripe_customer_id = $stripe_customer_id;
                $user->save();

                // Mise à jour Company
                $company = Company::find($this->company->id);
                $company->stripe_customer_id = $stripe_customer_id;
                $company->save();
            }

            // 5. CRÉATION DE LA FACTURE (Une fois qu'on est SÛR que l'ID est bon)
            if ($amount_dollar && $stripe_customer_id) {
                $invoice = Invoice::create([
                    'customer' => $stripe_customer_id,
                    'auto_advance' => true,
                    'collection_method' => 'send_invoice',
                    'due_date' => strtotime('+1 days'),
                    'automatic_tax' => ['enabled' => true],
                    'metadata' => ['order_note' => env('APP_URL')]
                ]);

                $invoice_item = InvoiceItem::create([
                    'customer' => $stripe_customer_id,
                    'amount' => $amount_cents,
                    'currency' => 'cad',
                    'description' => $description,
                    'invoice' => $invoice->id,
                    'tax_behavior' => 'exclusive',
                ]);

                $final_invoice = $invoice->finalizeInvoice();

                if ($email) {
                    $invoice->sendInvoice();
                }

                // Enregistrement de l'achat dans votre table locale
                $training_credit_purchase = new TrainingCreditPurchase();
                $training_credit_purchase->company_id = $this->company->id;
                $training_credit_purchase->user_id = $this->user->id;
                $training_credit_purchase->amount = $amount_dollar;
                $training_credit_purchase->credit = $amount_credit;
                $training_credit_purchase->date = date("Y-m-d");
                $training_credit_purchase->invoice_id = $final_invoice->id;
                $training_credit_purchase->invoice_number = $final_invoice->number;
                $training_credit_purchase->paid = $final_invoice->status == 'paid' ? 1 : 0;
                $training_credit_purchase->invoice_url = $final_invoice->invoice_url ?? $final_invoice->invoice_pdf;
                $training_credit_purchase->payment_url = $final_invoice->hosted_invoice_url;
                $training_credit_purchase->save();

                $payment_url = $training_credit_purchase->payment_url ?? false;
                if ($payment_url)
                {
                    return redirect()->back()->with('success', __('message.successfully_registered'))->with('payment_url', $payment_url);
                }

                return redirect()->back()->with('success', __('message.successfully_registered'));
            }
        } catch (ApiConnectionException $e) {
            return redirect()->back()->with('error', __('app.api_connection_exception'));
        } catch (ApiErrorException $e) {
            // Optionnel : décommentez pour débugger en cas de nouvelle erreur
            // \Log::error('Stripe Error: ' . $e->getMessage());
            return redirect()->back()->with('error', __('app.api_error_exception'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', __('app.other_exception'));
        }

        return redirect()->back()->with('error', __('app.error_registered'));
    }

    /**
     * add_credits
     */
    public function add_credits(Request $request)
    {
        $amount_credit = $request->input('amount_credit') ?? 0;
        $invoice_number = $request->input('invoice_number') ?? 0;
        $company_id = $request->input('company_id') ?? $this->company->id;
        $amount_dollar = $this->data['rate'] ? $amount_credit * $this->data['rate'] : 0;
        $file_path = null;
        if ($request->hasFile('invoice_file')) {
            $file_paths = $this->store_files($request->file('invoice_file'), 'documents');
            $file_path = reset($file_paths);
        }

        $user_id = $this->user->id;
        $amount = $amount_dollar;
        $credit = $amount_credit;
        $date = date("Y-m-d");
        $invoice_id = null;
        $invoice_number = $invoice_number;
        $paid = 1;
        $invoice_url = Storage::url($file_path);
        $payment_url = null;

        $training_credit_purchase = new TrainingCreditPurchase();
        $training_credit_purchase->company_id = $company_id;
        $training_credit_purchase->user_id = $user_id;
        $training_credit_purchase->amount = $amount;
        $training_credit_purchase->credit = $credit;
        $training_credit_purchase->date = $date;
        $training_credit_purchase->invoice_id = $invoice_id;
        $training_credit_purchase->invoice_number = $invoice_number;
        $training_credit_purchase->paid = $paid;
        $training_credit_purchase->invoice_url = $invoice_url;
        $training_credit_purchase->payment_url = $payment_url;
        $training_credit_purchase->save();

        return redirect()->back()->with('success', __('message.successfully_registered'));
    }

    /**
     * confirm_payment
     */
    public function confirm_payment(Request $request)
    {
        $id = $request->input('id');
        $training_credit_purchase = TrainingCreditPurchase::find($id);
        if ($training_credit_purchase) {
            if (!$this->company->is_admin_paid_training) {
                $this->check_company($training_credit_purchase);
            }

            $training_credit_purchase->paid = 1;
            $training_credit_purchase->save();

            return redirect()->back()->with('success', __('message.successfully_registered'));
        } else {
            $this->not_found();
        }
    }

    /**
     * destroy_payment
     */
    public function destroy_payment(Request $request)
    {
        $id = $request->input('id');
        $training_credit_purchase = TrainingCreditPurchase::find($id);
        if ($training_credit_purchase) {
            if (!$this->company->is_admin_paid_training) {
                $this->check_company($training_credit_purchase);
            }
            if ($training_credit_purchase->invoice_url && !$training_credit_purchase->invoice_id) {
                $this->delete_paths($training_credit_purchase->invoice_url);
            }
            $training_credit_purchase->delete();

            return redirect()->back()->with('success', __('message.successfully_deleted'));
        } else {
            $this->not_found();
        }
    }

    /**
     * select_trainees
     */
    public function select_trainees(Request $request)
    {
        $data = $this->data;

        $training_id = $request->training_id;
        $training = Training::find($training_id);

        if ($training) {
            $request_data = $request->all();
            $parameters = $request_data;
            $parameters['role_id'] = $parameters['role_id'] ?? false;
            $parameters['department_id'] = $parameters['department_id'] ?? false;
            $parameters['subdepartment_id'] = $parameters['subdepartment_id'] ?? false;
            $parameters['employer_id'] = $parameters['employer_id'] ?? false;
            $parameters['location_id'] = $parameters['location_id'] ?? false;
            $parameters['team_id'] = $parameters['team_id'] ?? false;
            $parameters['employe_category_id'] = $parameters['employe_category_id'] ?? false;
            $parameters['job_status'] = $parameters['job_status'] ?? false;
            $parameters['user_status'] = $parameters['user_status'] ?? false;
            $parameters['section_id'] = $parameters['section_id'] ?? false;
            $parameters['subjob_id'] = $parameters['subjob_id'] ?? false;
            $parameters['work_id'] = $parameters['work_id'] ?? false;
            $data['parameters'] = $parameters;
            foreach ($parameters as $key => $val) {
                $data[$key] = $val;
            }
            $this->set_request_data($request_data);

            $users_in_group_id = session()->get("users_in_group_$training_id", []);
            $users_in_group = User::select('id', 'lname', 'fname', 'ref', 'nas', 'uid')->whereIn('id', $users_in_group_id)->get();
            $used_credit = $training->cost * count($users_in_group);
            $available_credit = $data['available_credit'];

            $qb_available_users = User::select('users.id', 'users.lname', 'users.fname', 'users.ref', 'users.nas', 'users.uid');
            $qb_available_users = $qb_available_users->leftJoin('users_roles', 'users_roles.user_id', '=', 'users.id');
            $qb_available_users = $qb_available_users->where('users.company_id', $this->company->id);
            $qb_available_users = $qb_available_users->whereIn('users.status', User::STATUSES_ACTIVE)->where('users.is_deleted', 0);
            $qb_available_users = $qb_available_users->whereNotIn('users.id', $users_in_group_id);
            $this->set_qb('role_id', 'users_roles.role_id', '=', $qb_available_users);
            $this->set_qb('department_id', 'users.department_id', '=', $qb_available_users);
            $this->set_qb('subdepartment_id', 'users.subdepartment_id', '=', $qb_available_users);
            $this->set_qb('employer_id', 'users.employer_id', '=', $qb_available_users);
            $this->set_qb('location_id', 'users.location_id', '=', $qb_available_users);
            $this->set_qb('team_id', 'users.team_id', '=', $qb_available_users);
            $this->set_qb('employe_category_id', 'users.employe_category_id', '=', $qb_available_users);
            $this->set_qb('job_status', 'users.job_status', '=', $qb_available_users);
            $this->set_qb('user_status', 'users.status', '=', $qb_available_users);
            $this->set_qb('section_id', 'users.section_id', '=', $qb_available_users);
            $this->set_qb('subjob_id', 'users.subjob_id', '=', $qb_available_users);
            $this->set_qb('work_id', 'users.work_id', '=', $qb_available_users);
            $available_users = $qb_available_users->get();

            $departments = Department::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
            $subdepartments = Subdepartment::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
            $locations = Location::where('company_id', $this->company->id)->orWhereNull('company_id')->get();
            $groups = Group::where('company_id', $this->company->id)->orWhereNull('company_id')->get();

            $employers = Employer::where('company_id', $this->company->id)->get();
            $roles = Role::where('status', 1)->get();
            $teams = Team::where('company_id', $this->company->id)->get();
            $employe_categories = EmployeCategory::where('company_id', $this->company->id)->get();
            $place_of_births = PlaceOfBirth::where('company_id', $this->company->id)->get();
            $minorities = [0 => __('app.no'), 1 => __('app.yes')];
            $sexes = [0 => __('users.male'), 1 => __('users.female'), -1 => __('app.other')];
            $company_work_statuses = WorkStatus::where('company_id', $this->company->id)->get();
            $jobs_status = $company_work_statuses->count() > 0 ? $company_work_statuses : WorkStatus::where('company_id', 1)->get();
            $procedures = [0 => __('app.no'), 1 => __('app.yes')];
            $lockouts = [0 => __('app.no'), 1 => __('app.yes')];
            $langs = Langs::all();
            $user_status = [0 => __('users.inactive'), 1 => __('users.active')];
            $training_valid = [0 => __('app.no'), 1 => __('app.yes')];
            $sections = Section::where('company_id', $this->company->id)->get();
            $subjobs = Subjob::where('company_id', $this->company->id)->get();
            $works = Work::where('company_id', $this->company->id)->get();

            $data['purchase_is_valid'] = $available_credit >= $used_credit;
            $data['used_credit'] = $used_credit;
            $data['users_in_group'] = $users_in_group;
            $data['available_users'] = $available_users;
            $data['departments'] = $departments;
            $data['subdepartments'] = $subdepartments;
            $data['locations'] = $locations;
            $data['groups'] = $groups;
            $data['training'] = $training;

            $data['employers'] = $employers;
            $data['roles'] = $roles;
            $data['teams'] = $teams;
            $data['employe_categories'] = $employe_categories;
            $data['place_of_births'] = $place_of_births;
            $data['minorities'] = $minorities;
            $data['sexes'] = $sexes;
            $data['jobs_status'] = $jobs_status;
            $data['procedures'] = $procedures;
            $data['lockouts'] = $lockouts;
            $data['langs'] = $langs;
            $data['user_status'] = $user_status;
            $data['training_valid'] = $training_valid;
            $data['sections'] = $sections;
            $data['subjobs'] = $subjobs;
            $data['works'] = $works;

            return view('training.purchase.select-trainees', $data);
        } else {
            $this->not_found();
        }
    }

    /**
     * store_trainees
     */
    public function store_trainees(Request $request, $locale)
    {
        $request_data = $request->all();
        $training_id = $request_data['training_id'];
        $action = $request_data['action'] ?? [];
        $available_users = $request_data['available_users'] ?? [];
        $users_in_group = $request_data['users_in_group'] ?? [];
        $start_training_purchase = $request_data['start_training_purchase'] ?? false;

        if ($training_id) {
            $users_in_group_existing = session()->get("users_in_group_$training_id", []);
            if ($start_training_purchase) {
                $training = Training::find($training_id);
                if (!$training) {
                    $this->not_found();
                }

                $users_in_group_existing = array_unique($users_in_group_existing);
                $count_user_in_group = count($users_in_group_existing);
                $used_credit = $training->cost * $count_user_in_group;
                $available_credit = $this->data['available_credit'];
                $purchase_is_valid = $available_credit >= $used_credit;
                if (!$purchase_is_valid) {
                    return redirect()->back()->with('warning', __('message.error_registered') . '. ' . __('app.no_enough_credit'));
                }

                $training_credit_usage = new TrainingCreditUsage();
                $training_credit_usage->company_id = $this->company->id;
                $training_credit_usage->training_id = $training_id;
                $training_credit_usage->date = date('Y-m-d');
                $training_credit_usage->trainees = serialize($users_in_group_existing);
                $training_credit_usage->user_id = $this->user->id;
                $training_credit_usage->credit = $training->cost * $count_user_in_group;
                $training_credit_usage->queue = $count_user_in_group;
                $training_credit_usage->save();

                if ($training_credit_usage) {
                    session()->forget("users_in_group_$training_id");
                }
                return redirect()->route('training-purchase.index', [$locale])->with('success_stay', __('message.live_reading_training_queued_assignment'));
            } else if ($action == 'remove') {
                $users_in_group_existing = array_diff($users_in_group_existing, $users_in_group);
            } else if ($action == 'add') {
                $users_in_group_existing = array_merge($users_in_group_existing, $available_users);
            }
            session()->put("users_in_group_$training_id", $users_in_group_existing);

            return redirect()->route('training-purchase.select-trainees', ['locale' => $locale, 'training_id' => $training_id])->with('success', __('message.successfully_registered'));
        } else {
            $this->not_found();
        }
    }

    /**
     * stripe_webhook
     */
    public function stripe_webhook(Request $request)
    {
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');

        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $event = null;

        try {
            $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) {
            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                $training_credit_purchase = TrainingCreditPurchase::where('invoice_id', $invoice->id)->first();
                $training_credit_purchase->paid = 1;
                $training_credit_purchase->save();
                break;
            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                $training_credit_purchase = TrainingCreditPurchase::where('invoice_id', $invoice->id)->first();
                $training_credit_purchase->paid = 0;
                $training_credit_purchase->save();
                break;
            default:
                break;
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * retrieve_invoice
     */
    public function retrieve_invoice()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $training_credit_purchases = TrainingCreditPurchase::where('paid', 0)
            ->whereNotNull('invoice_id')
            ->where('invoice_id', '!=', '')
            ->orderBy('id', 'desc')
            ->get();
        foreach ($training_credit_purchases as $training_credit_purchase)
        {
            try 
            {
                $invoice = Invoice::retrieve($training_credit_purchase->invoice_id);
                print_r($invoice->id . PHP_EOL);
            } 
            catch (\Exception $e) 
            {
                $invoice = false;
                print_r($e->getMessage());
            }

            if ($invoice)
            {
                $paid = isset($invoice->status) && $invoice->status == 'paid' ? true : false;
                $training_credit_purchase->paid = $paid;
                $training_credit_purchase->save();
            }
        }
    }
}
