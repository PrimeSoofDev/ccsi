<?php

namespace App\Traits;

trait SoftDeletes
{
    /**
     * Delete the model (softly)
     */
    public function delete(): bool
    {
        $this->deleted_at = date('Y-m-d H:i:s');
        return $this->save();
    }
}
