{{-- SUCCESS NOTIFICATION --}}
@if(session('success'))
  <div class="alert alert-success" role="alert">
    <div class="alert-icon">
      <i data-lucide="check-circle-2"></i>
    </div>

    <div class="alert-content">
      <strong>{{ __('ui.notification_success') }}</strong>
      <p>{{ session('success') }}</p>
    </div>
  </div>
@endif


{{-- ERROR NOTIFICATION --}}
@if(session('error'))
  <div class="alert alert-error" role="alert">
    <div class="alert-icon">
      <i data-lucide="alert-circle"></i>
    </div>

    <div class="alert-content">
      <strong>{{ __('ui.notification_error') }}</strong>
      <p>{{ session('error') }}</p>
    </div>
  </div>
@endif


{{-- VALIDATION NOTIFICATION --}}
@if($errors->any())
  <div class="alert alert-error" role="alert">
    <div class="alert-icon">
      <i data-lucide="alert-triangle"></i>
    </div>

    <div class="alert-content">
      <strong>{{ __('ui.notification_validation_title') }}</strong>

      <p>{{ __('ui.notification_validation_description') }}</p>

      <ul>
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif