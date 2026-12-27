@php
    $status = isset($exception) && method_exists($exception, 'getStatusCode')
        ? $exception->getStatusCode()
        : 404;
@endphp

@include('errors.page', ['status' => $status])
