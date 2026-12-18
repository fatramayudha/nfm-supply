@extends('layouts.app')

@section('title', __('ui.add_customer'))
@section('page-title', __('ui.add_customer'))

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
  / {{ __('ui.master_data') }}
  / <a href="{{ route('customers.index') }}">{{ __('ui.customers') }}</a>
  / {{ __('ui.add') }}
@endsection

@section('content')

  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">{{ __('ui.customer_overview') }}</span>
      <h1>{{ __('ui.add_customer') }}</h1>
      <p>{{ __('ui.create_customer_description') }}</p>
    </div>

    <a href="{{ route('customers.index') }}" class="btn btn-light">
      <i data-lucide="arrow-left"></i>
      {{ __('ui.back') }}
    </a>
  </div>

  <section class="content-card category-form-card">

    <div class="card-heading">
      <div>
        <h3>{{ __('ui.customer_information') }}</h3>
        <p>{{ __('ui.customer_form_description') }}</p>
      </div>

      <span class="card-tag">
        <i data-lucide="user-plus"></i>
        {{ __('ui.new_customer') }}
      </span>
    </div>

    <form action="{{ route('customers.store') }}" method="POST">
      @csrf

      <div class="category-form-body">

        {{-- CUSTOMER NAME --}}
        <div class="form-group">
          <label for="nama_pelanggan">
            {{ __('ui.customer_name') }}
            <span class="required-mark">*</span>
          </label>

          <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
            placeholder="{{ __('ui.customer_name_placeholder') }}" maxlength="255" autocomplete="name" required
            class="@error('nama_pelanggan') is-invalid @enderror">

          @error('nama_pelanggan')
            <small class="form-error">{{ $message }}</small>
          @enderror
        </div>

        {{-- EMAIL --}}
        <div class="form-group">
          <label for="email">
            {{ __('ui.email_address') }}
          </label>

          <input type="email" id="email" name="email" value="{{ old('email') }}"
            placeholder="{{ __('ui.email_placeholder') }}" maxlength="255" autocomplete="email"
            class="@error('email') is-invalid @enderror">

          @error('email')
            <small class="form-error">{{ $message }}</small>
          @enderror

          <small class="form-helper">
            {{ __('ui.optional_field') }}
          </small>
        </div>

        {{-- PHONE NUMBER --}}
        <div class="form-group">
          <label for="no_hp">
            {{ __('ui.phone_number') }}
            <span class="required-mark">*</span>
          </label>

          <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
            placeholder="{{ __('ui.phone_placeholder') }}" maxlength="20" autocomplete="tel" required
            class="@error('no_hp') is-invalid @enderror">

          @error('no_hp')
            <small class="form-error">{{ $message }}</small>
          @enderror
        </div>

        {{-- WHATSAPP --}}
        <div class="form-group">
          <label for="whatsapp">
            {{ __('ui.whatsapp_number') }}
          </label>

          <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
            placeholder="{{ __('ui.whatsapp_placeholder') }}" maxlength="20" autocomplete="tel"
            class="@error('whatsapp') is-invalid @enderror">

          @error('whatsapp')
            <small class="form-error">{{ $message }}</small>
          @enderror

          <small class="form-helper">
            {{ __('ui.optional_field') }}
          </small>
        </div>

      </div>

      <div class="category-form-footer">
        <a href="{{ route('customers.index') }}" class="btn btn-light">
          {{ __('ui.cancel') }}
        </a>

        <button type="submit" class="btn btn-primary">
          <i data-lucide="save"></i>
          {{ __('ui.save_customer') }}
        </button>
      </div>

    </form>

  </section>

@endsection