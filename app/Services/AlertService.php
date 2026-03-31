<?php

namespace App\Services;

class AlertService
{
    //example
    // public static function updated($message = null)
    // {
    //     notyf()->success($message ? $message : 'Updated successfully.');
    // }

    // public static function updated($entity = null, $message = null)
    // {
    //     $text = $message ?? ($entity ? "$entity updated successfully." : 'Updated successfully.');
    //     notyf()->success($text);
    // }

    public static function updated($entity = null, $message = null): void
    {
        $text = $message
            ?? ($entity ? "Your {$entity} has been updated." : 'Updated Successfully.');
        notyf()->success($text);
    }

    public static function created($entity = null, $message = null): void
    {
        $text = $message
            ?? ($entity ? "Your {$entity} has been created." : 'Created Successfully.');
        notyf()->success($text);
    }

    public static function deleted($entity = null, $message = null): void
    {
        $text = $message
            ?? ($entity ? "Your {$entity} has been deleted." : 'Deleted Successfully.');
        notyf()->success($text);
    }

    public static function error($message): void
    {
        notyf()->error($message ? $message : 'Something Went Wrong.');
    }
}
