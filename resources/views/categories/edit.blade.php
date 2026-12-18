@extends('layouts.app')

@section('title', __('ui.edit_category'))
@section('page-title', __('ui.edit_category'))

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
  / {{ __('ui.master_data') }}
  / <a href="{{ route('categories.index') }}">{{ __('ui.categories') }}</a>
  / {{ __('ui.edit') }}
@endsection

@section('content')

  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">{{ __('ui.master_data_management') }}</span>
      <h1>{{ __('ui.edit_category') }}</h1>
      <p>{{ __('ui.edit_category_description') }}</p>
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-light">
      <i data-lucide="arrow-left"></i>
      {{ __('ui.back') }}
    </a>
  </div>

  <section class="content-card category-form-card">

    <div class="card-heading">
      <div>
        <h3>{{ __('ui.category_information') }}</h3>
        <p>{{ __('ui.update_category_information') }}</p>
      </div>

      <span class="card-tag">
        <i data-lucide="folder-pen"></i>
        {{ __('ui.edit') }}
      </span>
    </div>

    @if ($errors->any())
      <div class="category-form-alert">
        <i data-lucide="alert-circle"></i>

        <div>
          <strong>{{ __('ui.validation_error') }}</strong>
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="category-form-body">

        <div class="form-group">
          <label for="nama_kategori">
            {{ __('ui.category_name') }}
            <span class="required-mark">*</span>
          </label>

          <input type="text" id="nama_kategori" name="nama_kategori"
            value="{{ old('nama_kategori', $category->nama_kategori) }}"
            placeholder="{{ __('ui.category_name_placeholder') }}" maxlength="255" required
            class="@error('nama_kategori') is-invalid @enderror">

          @error('nama_kategori')
            <small class="form-error">{{ $message }}</small>
          @enderror
        </div>

        <div class="form-group">
          <label for="deskripsi">{{ __('ui.description') }}</label>

          <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="{{ __('ui.category_description_placeholder') }}"
            class="@error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $category->deskripsi) }}</textarea>

          @error('deskripsi')
            <small class="form-error">{{ $message }}</small>
          @enderror

          <small class="form-helper">
            {{ __('ui.category_description_helper') }}
          </small>
        </div>

        <div class="form-group">
          <label for="status">{{ __('ui.status') }}</label>

          <select name="status" id="status" required class="@error('status') is-invalid @enderror">
            <option value="1" {{ old('status', $category->status) == '1' ? 'selected' : '' }}>
              {{ __('ui.active') }}
            </option>

            <option value="0" {{ old('status', $category->status) == '0' ? 'selected' : '' }}>
              {{ __('ui.inactive') }}
            </option>
          </select>

          @error('status')
            <small class="form-error">{{ $message }}</small>
          @enderror
        </div>

      </div>

      <div class="category-form-footer">
        <a href="{{ route('categories.index') }}" class="btn btn-light">
          {{ __('ui.cancel') }}
        </a>

        <button type="submit" class="btn btn-primary">
          <i data-lucide="save"></i>
          {{ __('ui.update_category') }}
        </button>
      </div>

    </form>

  </section>

@endsection