<?php

namespace App\Helpers;

class AlertHelper
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public static function alertConfirm($content, $message = 'Are you sure?', $text = 'If deleted, you will not be able to recover this imaginary file!')
    {
        $content->dispatchBrowserEvent('swal:confirm', [
                'type'    => 'warning',
                'message' => $message,
                'text'    => $text
            ]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public static function alertWarning($content, $message = 'Are you sure?', $text = 'If deleted, you will not be able to recover this imaginary file!')
    {
        $content->dispatchBrowserEvent('swal:confirmwarning', [
                'type'    => 'warning',
                'message' => $message,
                'text'    => $text
            ]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public static function remove($content, $message = 'Delete Successfully!', $text = 'It will not list on users table soon.')
    {
        /* Write Delete Logic */
        $content->dispatchBrowserEvent('swal:success', [
                'type'    => 'success',
                'message' => $message,
                'text'    => $text,
        ]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public static function alertSuccess($content, $message = 'Updated Successfully!', $text = 'It will list on table soon.')
    {
        $content->dispatchBrowserEvent('swal:success', [
            'type'    => 'success',
            'message' => $message,
            'text'    => $text,
        ]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public static function alertFailed($content, $message = 'Updated Failed!', $text = 'Failed to changed.')
    {
        $content->dispatchBrowserEvent('swal:failed', [
            'type'    => 'error',
            'message' => $message,
            'text'    => $text,
        ]);
    }


    /**
     * Write code on Method
     *
     * @return response()
     */
    public static function alertInfo($content, $message = 'Updated Successfully!', $text = 'Password has been changed ("default")')
    {
        $content->dispatchBrowserEvent('swal:info', [
            'type'    => 'info',
            'message' => $message,
            'text'    => $text,
        ]);
    }
}