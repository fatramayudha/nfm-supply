@extends('layouts.app')

@section('title', __('ui.category_details'))
@section('page-title', __('ui.category_details'))

@section('breadcrumb')
  <a href="{{ route('dashboard') }}">{{ __('ui.dashboard') }}</a>
  / {{ __('ui.master_data') }}
  / <a href="{{ route('categories.index') }}">{{ __('ui.categories') }}</a>
  / {{ __('ui.detail') }}
@endsection

@section('content')

  <div class="page-heading">
    <div>
      <span class="dashboard-eyebrow">{{ __('ui.master_data_management') }}</span>
      <h1>{{ __('ui.category_details') }}</h1>
      <p>{{ __('ui.category_detail_description') }}</p>
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-light">
      <i data-lucide="arrow-left"></i>
      {{ __('ui.back_to_categories') }}
    </a>
  </div>

  <section class="content-card category-detail-card">

    <div class="category-detail-header">

      <div class="category-detail-identity">
        <div class="category-detail-icon">
          <i data-lucide="folder-open"></i>
        </div>

        <div>
          <span class="dashboard-eyebrow">{{ __('ui.category_label') }}</span>
          <h2>{{ $category->nama_kategori }}</h2>
          <span class="category-detail-id">
            ID: #{{ str_pad($category->id, 4, '0', STR_PAD_LEFT) }}
          </span>
        </div>
      </div>

      @if ($category->status)
        <span class="product-status status-active">
          <i data-lucide="check-circle-2"></i>
          {{ __('ui.active') }}
        </span>
      @else
        <span class="product-status status-inactive">
          <i data-lucide="circle-x"></i>
          {{ __('ui.inactive') }}
        </span>
      @endif

    </div>

    <div class="category-detail-body">

      <div class="category-detail-section-title">
        <i data-lucide="info"></i>
        <h3>{{ __('ui.category_information') }}</h3>
      </div>

      <div class="category-detail-grid">

        <div class="category-detail-item">
          <span>{{ __('ui.category_id') }}</span>
          <strong>#{{ $category->id }}</strong>
        </div>

        <div class="category-detail-item">
          <span>{{ __('ui.category_name') }}</span>
          <strong>{{ $category->nama_kategori }}</strong>
        </div>

        <div class="category-detail-item category-detail-full">
          <span>{{ __('ui.description') }}</span>
          <p>
            {{ $category->deskripsi ?: __('ui.no_description') }}
          </p>
        </div>

        <div class="category-detail-item">
          <span>{{ __('ui.status') }}</span>
          <strong>
            {{ $category->status ? __('ui.active') : __('ui.inactive') }}
          </strong>
        </div>

        <div class="category-detail-item">
          <span>{{ __('ui.created_at') }}</span>
          <strong>
            {{ $category->created_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') ?? '-' }}
          </strong>
        </div>

        <div class="category-detail-item">
          <span>{{ __('ui.last_updated') }}</span>
          <strong>
            {{ $category->updated_at?->locale(app()->getLocale())->translatedFormat('d F Y, H:i') ?? '-' }}
          </strong>
        </div>

      </div>

    </div>

    <div class="category-detail-footer">

      <a href="{{ route('categories.index') }}" class="btn btn-light">
        {{ __('ui.back') }}
      </a>

      <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary">
        <i data-lucide="pencil"></i>
        {{ __('ui.edit_category') }}
      </a>

    </div>

  </section>

@endsection