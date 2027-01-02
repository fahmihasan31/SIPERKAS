@php
    $toastQueue = [];
    if (session('success')) {
        $toastQueue[] = ['message' => session('success'), 'type' => 'success'];
    }
    if (session('error')) {
        $toastQueue[] = ['message' => session('error'), 'type' => 'error'];
    }
    if (session('info')) {
        $toastQueue[] = ['message' => session('info'), 'type' => 'info'];
    }
    if (session('status')) {
        $toastQueue[] = ['message' => session('status'), 'type' => 'success'];
    }
    if (isset($errors) && $errors->any()) {
        $toastQueue[] = ['message' => $errors->first(), 'type' => 'error'];
    }
@endphp

@if (!empty($toastQueue))
    <div id="flash-toast-data" data-toasts="{{ json_encode($toastQueue, JSON_UNESCAPED_UNICODE) }}" class="hidden"></div>
@endif
