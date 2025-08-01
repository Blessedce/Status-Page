@component('mail::message')
# Welcome to Our Application, {{ $name }}!

A new account has been created for you.

Here are your login details:

* **Email:** {{ $email }}
* **Password:** {{ $password }}

Please log in and change your password immediately for security reasons.

@component('mail::button', ['url' => $loginUrl])
Login Now
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
