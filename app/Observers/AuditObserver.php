<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    /**
     * Handle the model "created" event.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function created($model)
    {
        $this->logAction('created', $model, null, $model->getAttributes());
    }

    /**
     * Handle the model "updated" event.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function updated($model)
    {
        $this->logAction('updated', $model, $model->getOriginal(), $model->getChanges());
    }

    /**
     * Handle the model "deleted" event.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function deleted($model)
    {
        $this->logAction('deleted', $model, $model->getOriginal(), null);
    }

    /**
     * Log an action to the audit trail.
     *
     * @param  string  $action
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  array|null  $oldValues
     * @param  array|null  $newValues
     * @return void
     */
    protected function logAction($action, $model, $oldValues = null, $newValues = null)
    {
        $user = Auth::user();
        
        // Only log if there's an authenticated user
        if (!$user) {
            return;
        }

        // Filter sensitive data
        $oldValues = $this->filterSensitiveData($oldValues);
        $newValues = $this->filterSensitiveData($newValues);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Filter sensitive data from audit logs.
     *
     * @param  array|null  $data
     * @return array|null
     */
    protected function filterSensitiveData($data)
    {
        if (!$data) {
            return null;
        }

        $sensitiveFields = [
            'password',
            'password_confirmation',
            'token',
            'remember_token',
            'api_token',
            'secret',
            'key',
        ];

        foreach ($data as $key => $value) {
            if (in_array($key, $sensitiveFields)) {
                $data[$key] = '[HIDDEN]';
            }
        }

        return $data;
    }
}
