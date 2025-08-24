<?php

namespace App\Livewire;

use App\Models\Doctor;
use App\Models\Prescription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Rappasoft\LaravelLivewireTables\Views\Column;

class OpdPrescriptionTable extends LivewireTableComponent
{
    protected $model = Prescription::class;

    public $showButtonOnHeader = true;
    public $showFilterOnHeader = true;
    public $buttonComponent = 'prescriptions.add-button';
    public $FilterComponent = ['prescriptions.filter-button', Prescription::STATUS_ARR];
    public $statusFilter;
    public $patientID; 

    protected $listeners = ['refresh' => '$refresh', 'changeFilter', 'resetPage'];

    public function mount($patientID)
    {
        $this->patientID = $patientID;
    }

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('prescriptions.created_at', 'desc');
        $this->setQueryStringStatus(false);

        $this->setTdAttributes(function (Column $column, $row, $columnIndex, $rowIndex) {
            if ($column->isField('status')) {
                return [
                    'class' => 'p-5',
                ];
            }

            return [];
        });
    }

    public function placeholder()
    {
        return view('livewire.skeleton_files.common_skeleton_af');
    }

    public function changeFilter($statusFilter)
    {
        $this->resetPage($this->getComputedPageName());
        $this->statusFilter = $statusFilter;
        $this->setBuilder($this->builder());
    }

    public function columns(): array
    {
        return [
            Column::make(__('messages.patients'), 'patient.patientUser.first_name')
                ->view('prescriptions.templates.columns.patient_name')
                ->sortable()
                ->searchable(),
            Column::make(__('messages.patients'), 'patient_id')->hideIf(1),
            Column::make(__('messages.doctors'), 'doctor.doctorUser.first_name')
                ->view('prescriptions.templates.columns.doctor_name')
                ->sortable()
                ->searchable(),
            Column::make(__('messages.doctors'), 'doctor_id')->hideIf(1),
            Column::make(__('messages.prescription.medical_history'), 'medical_history')
                ->view('prescriptions.templates.columns.medical_history')
                ->sortable(),
            Column::make(__('messages.user.status'), 'status')
                ->view('prescriptions.templates.columns.status'),
            Column::make(__('messages.common.action'), 'id')->view('prescriptions.action'),
            Column::make('last_name', 'patient.patientUser.last_name')->searchable()->hideIf(1),
            Column::make('email', 'patient.patientUser.email')->searchable()->hideIf(1),
            Column::make('last_name', 'doctor.doctorUser.last_name')->searchable()->hideIf(1),
            Column::make('email', 'doctor.doctorUser.email')->searchable()->hideIf(1),
        ];
    }

    public function builder(): Builder
    {
        $query = Prescription::query()->select('prescriptions.*')->with('patient', 'doctor');

        // Apply patientID filter if provided
        if ($this->patientID) {
            $query->where('patient_id', $this->patientID);
        }

        // Apply doctor filter if logged in as a doctor
        if (!getLoggedinDoctor()) {
            $query->with('patient', 'doctor');
        } else {
            $doctorId = Doctor::where('user_id', getLoggedInUserId())->first();
            $query->where('doctor_id', $doctorId->id);
        }

        // Apply status filter
        $query->when(isset($this->statusFilter), function (Builder $q) {
            if ($this->statusFilter != 2) {
                $q->where('prescriptions.status', $this->statusFilter);
            }
        });

        return $query;
    }
}
